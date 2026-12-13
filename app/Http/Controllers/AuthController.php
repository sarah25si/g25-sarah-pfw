<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\ResetPasswordLink;
use GuzzleHttp\Client;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * LOGIN
     * Username boleh diisi NAMA atau EMAIL. Setelah berhasil, role dibaca otomatis:
     *  - admin     -> Dashboard Admin
     *  - pelanggan -> Halaman Home Guest
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('email', $request->username)
            ->orWhere('name', $request->username)
            ->get()
            ->first(fn (User $u) => Hash::check($request->password, $u->password));

        if (! $user) {
            return redirect()->route('login')
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password salah!');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    /**
     * REGISTER
     * Role otomatis 'pelanggan'. Akun admin TIDAK bisa dibuat dari sini.
     * Setelah mendaftar, dikirim EMAIL berisi LINK RESET PASSWORD.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_PELANGGAN, // role ditetapkan server, bukan dari input form
        ]);

        // Kirim email berisi link reset password
        // (try/catch: kalau email gagal, akun tetap tersimpan dan halaman tidak error)
        try {
            $token = Password::createToken($user);
            $user->notify(new ResetPasswordLink($token, true));

            $pesan = 'Registrasi berhasil! Link reset password sudah dikirim ke email Anda. Silakan login.';
        } catch (\Throwable $e) {
            report($e);

            $pesan = 'Registrasi berhasil! Silakan login. (Email link reset password gagal terkirim.)';
        }

        return redirect()->route('login')->with('success', $pesan);
    }

    /**
     * LUPA PASSWORD - langkah 1: kirim link reset ke email.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);

            // Saat APP_DEBUG=true (lokal), tampilkan alasan gagalnya agar mudah dicari penyebabnya
            $detail = config('app.debug') ? ' [' . Str::limit($e->getMessage(), 300) . ']' : '';

            return back()->withInput()->with('error', 'Email gagal dikirim. Coba lagi nanti.' . $detail);
        }

        return match ($status) {
            Password::RESET_LINK_SENT => back()->with('success', 'Link reset password sudah dikirim ke email Anda.'),
            Password::RESET_THROTTLED => back()->withInput()->with('error', 'Terlalu sering meminta. Tunggu sebentar lalu coba lagi.'),
            default => back()->withInput()->with('error', 'Email tidak terdaftar.'),
        };
    }

    /**
     * LUPA PASSWORD - langkah 2: halaman form password baru (dibuka dari link di email).
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('guest.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * LUPA PASSWORD - langkah 3: simpan password baru (hanya jika token dari link valid).
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password)])
                    ->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
        }

        return back()->withInput($request->only('email'))
            ->with('error', 'Link reset tidak valid atau sudah kedaluwarsa. Silakan minta link baru.');
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }

    /**
     * LOGIN GOOGLE - langkah 1: arahkan pengguna ke halaman Google.
     * 'select_account' membuat Google selalu menampilkan pilihan akun.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->redirectUrl(config('services.google.redirect'))
            ->stateless()
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    /**
     * LOGIN GOOGLE - langkah 2: Google mengembalikan pengguna ke sini.
     * Email belum terdaftar -> akun baru dibuat otomatis dengan role 'pelanggan'.
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $driver = Socialite::driver('google')
                ->redirectUrl(config('services.google.redirect'))
                ->stateless();

            // Hanya untuk lokal (Laragon): lewati verifikasi SSL jika sertifikat belum diatur
            if (app()->environment('local')) {
                $driver->setHttpClient(new Client(['verify' => false]));
            }

            $googleUser = $driver->user();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }

        $user = User::where('email', $googleUser->getEmail())->first();

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->getName() ?: Str::before($googleUser->getEmail(), '@'),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(32)), // password acak; masuknya lewat Google
                'role' => User::ROLE_PELANGGAN,
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    /**
     * Arahkan sesuai role: admin -> dashboard, pelanggan -> home.
     */
    private function redirectByRole(User $user)
    {
        return $user->isAdmin()
            ? redirect()->route('dashboard')
            : redirect()->route('home');
    }
}