<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

/**
 * CRUD Pesanan — menggunakan ELOQUENT ORM.
 */
class PesananController extends Controller
{
    private const STATUS = ['Diproses', 'Selesai', 'Dibatalkan'];

    public function index()
    {
        $data['dataPesanan'] = Pesanan::with('pelanggan')
            ->latest('tanggal_pesan')
            ->latest('pesanan_id')
            ->get();

        return view('admin.pesanan.index', $data);
    }

    public function create()
    {
        return view('admin.pesanan.create', [
            'dataPelanggan' => Pelanggan::orderBy('first_name')->get(),
            'daftarStatus' => self::STATUS,
        ]);
    }

    public function store(Request $request)
    {
        Pesanan::create($this->validated($request));

        return redirect()->route('pesanan.index')
            ->with('success', 'Data pesanan berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        return view('admin.pesanan.edit', [
            'pesanan' => Pesanan::findOrFail($id),
            'dataPelanggan' => Pelanggan::orderBy('first_name')->get(),
            'daftarStatus' => self::STATUS,
        ]);
    }

    public function update(Request $request, string $id)
    {
        Pesanan::findOrFail($id)->update($this->validated($request));

        return redirect()->route('pesanan.index')
            ->with('success', 'Data pesanan berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        Pesanan::findOrFail($id)->delete();

        return redirect()->route('pesanan.index')
            ->with('success', 'Data pesanan berhasil dihapus!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,pelanggan_id',
            'tanggal_pesan' => 'required|date',
            'status' => 'required|in:' . implode(',', self::STATUS),
            'catatan' => 'nullable|string|max:255',
        ], [
            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',
            'pelanggan_id.exists' => 'Pelanggan tidak ditemukan.',
            'tanggal_pesan.required' => 'Tanggal pesan wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
        ]);
    }
}
