<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\WelcomeUser; // Notifikasi email selamat datang
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Penting untuk enkripsi password
use Illuminate\Support\Facades\Storage; // Untuk simpan & hapus file upload

class UserController extends Controller
{

    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6', // confirmed akan mencocokkan dengan password_confirmation
            'role'     => 'required|in:' . User::ROLE_ADMIN . ',' . User::ROLE_PELANGGAN,
            // Upload SINGLE FILE: foto profil (opsional)
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'role.required' => 'Role wajib dipilih.',
            'role.in'       => 'Role tidak valid.',
            'profile_picture.image' => 'Foto profil harus berupa gambar.',
            'profile_picture.mimes' => 'Foto profil harus berformat jpeg, png, jpg, gif, atau webp.',
            'profile_picture.max'   => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        // Tampung data input
        $data = $request->only(['name', 'email', 'role']);

        // Enkripsi password menggunakan Hash::make()
        $data['password'] = Hash::make($request->password);

        // Simpan foto profil ke storage/app/public/profile_pictures
        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')
                ->store('profile_pictures', 'public');
        }

        // Simpan ke database
        $user = User::create($data);

        // Kirim notifikasi ke user baru
        // (dibungkus try/catch: kalau email gagal terkirim, user tetap tersimpan dan halaman tidak error)
        try {
            $user->notify(new WelcomeUser());
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('user.index')
                ->with('success', 'User berhasil ditambahkan, tetapi email selamat datang gagal terkirim.');
        }

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Tampilkan form edit user
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update data user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            // 'sometimes': akun yang sedang login tidak mengirim role (select dikunci)
            'role'  => 'sometimes|required|in:' . User::ROLE_ADMIN . ',' . User::ROLE_PELANGGAN,
            // Upload SINGLE FILE: foto profil (opsional)
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'profile_picture.image' => 'Foto profil harus berupa gambar.',
            'profile_picture.mimes' => 'Foto profil harus berformat jpeg, png, jpg, gif, atau webp.',
            'profile_picture.max'   => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $data = $request->only(['name', 'email']);

        // Role hanya boleh diubah untuk akun lain (mencegah admin menurunkan role dirinya sendiri)
        if ($user->id !== $request->user()->id && $request->filled('role')) {
            $data['role'] = $request->role;
        }

        // Foto profil: ganti dengan yang baru, atau hapus jika dicentang
        if ($request->hasFile('profile_picture')) {
            // Hapus foto lama agar tidak menumpuk di storage
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $data['profile_picture'] = $request->file('profile_picture')
                ->store('profile_pictures', 'public');
        } elseif ($request->boolean('hapus_foto') && $user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
            $data['profile_picture'] = null;
        }

        // Jika password diisi, enkripsi dan update password
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'confirmed|min:6',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui');
    }

    /**
     * Hapus data user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Hapus juga file foto profilnya
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
    }
}
