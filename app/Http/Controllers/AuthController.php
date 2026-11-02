<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Proses form login
    // Username boleh diisi dengan NAMA atau EMAIL yang dipakai saat registrasi.
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // 1. Cek ke tabel users (cocokkan nama/email, lalu verifikasi password)
        $user = User::where('email', $request->username)
            ->orWhere('name', $request->username)
            ->get()
            ->first(fn (User $u) => Hash::check($request->password, $u->password));

        if ($user) {
            Auth::login($user);
            $request->session()->regenerate();

            // User terdaftar -> Halaman Home Guest
            return redirect()->route('home');
        }

        // 2. Aturan lama (tugas awal): username dan password sama -> Dashboard Admin
        if ($request->username === $request->password) {
            return redirect()->route('dashboard');
        }

        // Jika salah -> kembali ke halaman Login dengan Alert
        return redirect()->route('login')
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah!');
    }

    // Proses form register: simpan user baru, lalu kembali ke halaman Login
    // (admin dapat melihat user baru di menu Data User)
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
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }
}