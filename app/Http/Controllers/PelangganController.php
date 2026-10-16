<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Tampilkan semua data pelanggan
     */
    public function index()
    {
        $pelanggan = Pelanggan::latest()->get();
        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    /**
     * Tampilkan form untuk tambah pelanggan
     */
    public function create()
    {
        return view('admin.pelanggan.create');
    }

    /**
     * Simpan data pelanggan baru ke database
     */
    public function store(Request $request)
    {
        dd($request->all());
        // 1. Validation & Repopulate Form
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'birthday'   => 'nullable|date',
            'gender'     => 'nullable|in:Male,Female,Other',
            'email'      => 'required|email|unique:pelanggan,email',
            'phone'      => 'nullable|string|max:20',
        ]);

        // 2. Simpan Data
        Pelanggan::create($validated);

        // 3. Redirect dengan Success Flash Data
        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail data pelanggan
     */
    public function show(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('admin.pelanggan.show', compact('pelanggan'));
    }

    /**
     * Tampilkan form edit pelanggan
     */
    public function edit(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update data pelanggan yang ada
     */
    public function update(Request $request, string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        // Validation (Abaikan pengecekan email unik untuk ID pelanggan ini sendiri)
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'birthday'   => 'nullable|date',
            'gender'     => 'nullable|in:Male,Female,Other',
            'email'      => 'required|email|unique:pelanggan,email,' . $id . ',pelanggan_id',
            'phone'      => 'nullable|string|max:20',
        ]);

        // Update Data
        $pelanggan->update($validated);

        // Redirect dengan Success Flash Data
        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Hapus data pelanggan dari database
     */
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus!');
    }
}