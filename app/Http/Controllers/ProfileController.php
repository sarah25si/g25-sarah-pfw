<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Profil Saya: setiap user (pelanggan maupun admin) hanya bisa
 * mengubah foto profil MILIKNYA SENDIRI (akun yang sedang login).
 * Upload SINGLE FILE.
 */
class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('guest.profile', ['user' => $request->user()]);
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'profile_picture.required' => 'Pilih foto terlebih dahulu.',
            'profile_picture.image' => 'File harus berupa gambar.',
            'profile_picture.mimes' => 'Foto harus berformat jpeg, png, jpg, gif, atau webp.',
            'profile_picture.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();

        // Hapus foto lama agar tidak menumpuk di storage
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->update([
            'profile_picture' => $request->file('profile_picture')->store('profile_pictures', 'public'),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil diperbarui!');
    }

    public function destroyPhoto(Request $request)
    {
        $user = $request->user();

        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
            $user->update(['profile_picture' => null]);
        }

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil dihapus!');
    }
}
