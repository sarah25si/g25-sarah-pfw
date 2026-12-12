<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
            ->first(fn(User $u) => Hash::check($request->password, $u->password));

        if (!$user) {
            return redirect()->route('login')
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password salah!');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $user->isAdmin()
            ? redirect()->route('dashboard')
            : redirect()->route('home');
    }

    /**
     * REGISTER
     * Hanya untuk pelanggan: role otomatis 'pelanggan'.
     * Akun admin TIDAK bisa dibuat dari sini (admin pertama dibuat lewat Seeder).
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

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_PELANGGAN, // role ditetapkan server, bukan dari input form
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    /**
     * LUPA PASSWORD
     * Reset password dengan password baru (berlaku untuk semua role).
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|confirmed|min:6',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak terdaftar.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::where('email', $validated['email'])
            ->firstOrFail()
            ->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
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

   public function redirectToGoogle()
{
    return Socialite::driver('google')
        ->stateless()
        ->with(['prompt' => 'select_account'])
        ->redirect();
}

public function handleGoogleCallback(Request $request)
{
    $googleUser = Socialite::driver('google')
        ->setHttpClient(new Client(['verify' => false])) // hanya untuk lokal
        ->stateless()
        ->user();

    $user = User::where('email', $googleUser->email)->first();

    if (! $user) {
        return redirect()->route('login')
            ->with('error', 'Email ' . $googleUser->email . ' tidak terdaftar');
    }

    Auth::login($user);
    $request->session()->regenerate();

    return $user->isAdmin()
        ? redirect()->route('dashboard')
        : redirect()->route('home');
}
}