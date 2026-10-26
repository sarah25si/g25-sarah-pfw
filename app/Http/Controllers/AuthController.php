<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Proses form login (logika sederhana)
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Jika username dan password sama -> Dashboard Admin
        if ($request->username === $request->password) {
            return redirect()->route('dashboard');
        }

        // Jika salah -> kembali ke halaman Login dengan Alert
        return redirect()->route('login')
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah!');
    }
}
