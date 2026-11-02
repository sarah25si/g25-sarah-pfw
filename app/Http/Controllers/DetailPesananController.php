<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * CRUD Detail Pesanan — menggunakan QUERY BUILDER (DB::table).
 *
 * Relasi:
 *  - detail_pesanan.pesanan_id -> pesanan.pesanan_id
 *  - detail_pesanan.donat_id   -> donat.donat_id
 */
class DetailPesananController extends Controller
{
    public function index()
    {
        $data['dataDetail'] = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.pesanan_id', '=', 'd.pesanan_id')
            ->join('pelanggan as c', 'c.pelanggan_id', '=', 'p.pelanggan_id')
            ->join('donat as o', 'o.donat_id', '=', 'd.donat_id')
            ->select(
                'd.detail_id',
                'd.pesanan_id',
                'd.jumlah',
                'd.harga_satuan',
                'd.subtotal',
                'o.nama_donat',
                'p.tanggal_pesan',
                'c.first_name',
                'c.last_name'
            )
            ->orderByDesc('d.detail_id')
            ->get();

        return view('admin.detail_pesanan.index', $data);
    }

    public function create()
    {
        return view('admin.detail_pesanan.create', $this->opsiForm());
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $harga = $this->hargaDonat($validated['donat_id']);

        DB::table('detail_pesanan')->insert([
            'pesanan_id' => $validated['pesanan_id'],
            'donat_id' => $validated['donat_id'],
            'jumlah' => $validated['jumlah'],
            'harga_satuan' => $harga,
            'subtotal' => $harga * $validated['jumlah'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('detail_pesanan.index')
            ->with('success', 'Detail pesanan berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $detail = DB::table('detail_pesanan')->where('detail_id', $id)->first();
        abort_if($detail === null, 404);

        return view('admin.detail_pesanan.edit', $this->opsiForm() + ['detail' => $detail]);
    }

    public function update(Request $request, string $id)
    {
        abort_unless(DB::table('detail_pesanan')->where('detail_id', $id)->exists(), 404);

        $validated = $this->validated($request);
        $harga = $this->hargaDonat($validated['donat_id']);

        DB::table('detail_pesanan')->where('detail_id', $id)->update([
            'pesanan_id' => $validated['pesanan_id'],
            'donat_id' => $validated['donat_id'],
            'jumlah' => $validated['jumlah'],
            'harga_satuan' => $harga,
            'subtotal' => $harga * $validated['jumlah'],
            'updated_at' => now(),
        ]);

        return redirect()->route('detail_pesanan.index')
            ->with('success', 'Detail pesanan berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $deleted = DB::table('detail_pesanan')->where('detail_id', $id)->delete();
        abort_if($deleted === 0, 404);

        return redirect()->route('detail_pesanan.index')
            ->with('success', 'Detail pesanan berhasil dihapus!');
    }

    /**
     * Data untuk dropdown pada form create & edit.
     */
    private function opsiForm(): array
    {
        $dataPesanan = DB::table('pesanan as p')
            ->join('pelanggan as c', 'c.pelanggan_id', '=', 'p.pelanggan_id')
            ->select(
                'p.pesanan_id',
                'p.tanggal_pesan',
                'c.first_name',
                'c.last_name'
            )
            ->orderByDesc('p.pesanan_id')
            ->get();

        $dataDonat = DB::table('donat')
            ->select('donat_id', 'nama_donat', 'harga')
            ->orderBy('nama_donat')
            ->get();

        return compact('dataPesanan', 'dataDonat');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'pesanan_id' => 'required|exists:pesanan,pesanan_id',
            'donat_id' => 'required|exists:donat,donat_id',
            'jumlah' => 'required|integer|min:1|max:1000',
        ], [
            'pesanan_id.required' => 'Pesanan wajib dipilih.',
            'pesanan_id.exists' => 'Pesanan tidak ditemukan.',
            'donat_id.required' => 'Donat wajib dipilih.',
            'donat_id.exists' => 'Donat tidak ditemukan.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
        ]);
    }

    private function hargaDonat(int|string $donatId): int
    {
        return (int) DB::table('donat')->where('donat_id', $donatId)->value('harga');
    }
}
