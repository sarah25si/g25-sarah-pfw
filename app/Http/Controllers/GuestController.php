<?php

namespace App\Http\Controllers;

use App\Models\Donat;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class GuestController extends Controller
{
    // Halaman Home (/)
    public function index()
    {
        // Eloquent: produk donat beserta semua gambarnya (hasil upload admin)
        $dataDonat = Donat::with('gambar')
            ->orderByDesc('donat_id')
            ->take(10)
            ->get();

        // Eloquent: pesanan beserta pelanggannya
        $dataPesanan = Pesanan::with('pelanggan')
            ->latest('tanggal_pesan')
            ->latest('pesanan_id')
            ->take(6)
            ->get();

        // Query Builder: detail pesanan + nama donat + pelanggan
        $dataDetail = DB::table('detail_pesanan as d')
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
                'c.first_name',
                'c.last_name'
            )
            ->orderByDesc('d.detail_id')
            ->limit(10)
            ->get();

        return view('guest.home', compact('dataDonat', 'dataPesanan', 'dataDetail'));
    }

    // Halaman Login (/auth)
    public function login()
    {
        return view('guest.auth');
    }

    // Halaman Lupa Password (/forgot-password)
    public function forgotPassword()
    {
        return view('guest.forgot-password');
    }

    // Halaman Register (/register)
    public function register()
    {
        return view('guest.register');
    }
}
