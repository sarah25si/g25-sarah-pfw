<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Notifications\PesananSelesai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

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
        $pesanan = Pesanan::findOrFail($id);
        $statusLama = $pesanan->status;

        $pesanan->update($this->validated($request));
        $pesanan->load('pelanggan'); // muat ulang (pelanggan bisa saja diganti)

        $pesan = 'Data pesanan berhasil diperbarui!';

        // Kondisi custom: status BERUBAH menjadi "Selesai" -> kirim email ke pelanggan
        if ($statusLama !== 'Selesai' && $pesanan->status === 'Selesai') {
            $email = $pesanan->pelanggan?->email;

            if ($email) {
                try {
                    Notification::route('mail', $email)->notify(new PesananSelesai($pesanan));
                    $pesan .= ' Email pemberitahuan sudah dikirim ke pelanggan.';
                } catch (\Throwable $e) {
                    report($e);
                    $pesan .= ' Namun email pemberitahuan gagal terkirim.';
                }
            } else {
                $pesan .= ' Pelanggan tidak memiliki email, sehingga email tidak dikirim.';
            }
        }

        return redirect()->route('pesanan.index')->with('success', $pesan);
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
