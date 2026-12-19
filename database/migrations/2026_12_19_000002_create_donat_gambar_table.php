<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu donat bisa punya banyak gambar (one-to-many)
        Schema::create('donat_gambar', function (Blueprint $table) {
            $table->increments('gambar_id');
            $table->unsignedInteger('donat_id');
            $table->string('path'); // contoh: donat/abc123.jpg (disk 'public')
            $table->timestamps();

            $table->foreign('donat_id')
                ->references('donat_id')->on('donat')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donat_gambar');
    }
};
