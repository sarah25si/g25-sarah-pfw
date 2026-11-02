<?php

namespace Database\Seeders;

use App\Models\Donat;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh untuk Pesanan & Detail Pesanan.
 * Memakai data pelanggan/donat yang sudah ada; jika kosong, dibuatkan contoh.
 * Aman dijalankan ulang (tidak menimpa data pesanan yang sudah ada).
 *
 *   php artisan db:seed --class=PesananSeeder
 */
class PesananSeeder extends Seeder
{
    public function run(): void
    {
        if (Pesanan::exists()) {
            return;
        }

        $pelanggan = Pelanggan::take(3)->get();
        if ($pelanggan->count() < 3) {
            $contoh = [
                ['Budi', 'Santoso', 'budi@example.com'],
                ['Siti', 'Aminah', 'siti@example.com'],
                ['Andi', 'Pratama', 'andi@example.com'],
            ];
            foreach ($contoh as [$depan, $belakang, $email]) {
                Pelanggan::firstOrCreate(['email' => $email], [
                    'first_name' => $depan,
                    'last_name' => $belakang,
                    'gender' => 'Other',
                ]);
            }
            $pelanggan = Pelanggan::take(3)->get();
        }

        $donat = Donat::take(4)->get();
        if ($donat->count() < 3) {
            $contoh = [
                ['Donat Cokelat', 8000, 50],
                ['Donat Vanilla', 7000, 40],
                ['Donat Stroberi', 9000, 30],
            ];
            foreach ($contoh as [$nama, $harga, $stok]) {
                Donat::firstOrCreate(['nama_donat' => $nama], ['harga' => $harga, 'stok' => $stok]);
            }
            $donat = Donat::take(4)->get();
        }

        $statusList = ['Selesai', 'Diproses', 'Dibatalkan'];

        foreach ($pelanggan as $i => $p) {
            $pesanan = Pesanan::create([
                'pelanggan_id' => $p->pelanggan_id,
                'tanggal_pesan' => now()->subDays($i)->toDateString(),
                'status' => $statusList[$i % 3],
                'catatan' => $i === 0 ? 'Tanpa topping' : null,
            ]);

            // Dua item donat berbeda untuk setiap pesanan
            foreach ($donat->slice($i % 2, 2) as $d) {
                $jumlah = rand(1, 5);

                DB::table('detail_pesanan')->insert([
                    'pesanan_id' => $pesanan->pesanan_id,
                    'donat_id' => $d->donat_id,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $d->harga,
                    'subtotal' => $d->harga * $jumlah,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
