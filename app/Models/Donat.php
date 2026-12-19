<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donat extends Model
{
    use HasFactory;

    protected $table = 'donat';
    protected $primaryKey = 'donat_id';

    protected $fillable = [
        'nama_donat',
        'harga',
        'stok',
        'foto',
    ];

    /**
     * Relasi: satu donat memiliki banyak gambar (upload multiple file).
     */
    public function gambar(): HasMany
    {
        return $this->hasMany(DonatGambar::class, 'donat_id', 'donat_id');
    }

    /**
     * Gambar utama = gambar pertama yang diupload.
     * Jika belum ada upload, pakai kolom lama 'foto' (URL/nama file), atau null.
     */
    public function gambarUtamaUrl(): ?string
    {
        $pertama = $this->gambar->first();

        return $pertama ? $pertama->url() : ($this->foto ?: null);
    }
}
