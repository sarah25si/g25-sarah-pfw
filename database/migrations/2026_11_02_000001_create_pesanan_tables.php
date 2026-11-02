<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Pesanan: milik satu pelanggan
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('pesanan_id');
            $table->unsignedInteger('pelanggan_id');
            $table->date('tanggal_pesan');
            $table->enum('status', ['Diproses', 'Selesai', 'Dibatalkan'])->default('Diproses');
            $table->string('catatan')->nullable();
            $table->timestamps();

            $table->foreign('pelanggan_id')
                ->references('pelanggan_id')->on('pelanggan')
                ->cascadeOnDelete();
        });

        // Tabel Detail Pesanan: item donat di dalam satu pesanan
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->increments('detail_id');
            $table->unsignedInteger('pesanan_id');
            $table->unsignedInteger('donat_id');
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('harga_satuan');
            $table->unsignedInteger('subtotal');
            $table->timestamps();

            $table->foreign('pesanan_id')
                ->references('pesanan_id')->on('pesanan')
                ->cascadeOnDelete();

            $table->foreign('donat_id')
                ->references('donat_id')->on('donat')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
    }
};
