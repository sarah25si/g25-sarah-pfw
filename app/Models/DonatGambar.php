<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonatGambar extends Model
{
    protected $table = 'donat_gambar';
    protected $primaryKey = 'gambar_id';

    protected $fillable = [
        'donat_id',
        'path',
    ];

    public function donat(): BelongsTo
    {
        return $this->belongsTo(Donat::class, 'donat_id', 'donat_id');
    }

    /**
     * URL gambar. asset() mengikuti alamat yang sedang dipakai membuka aplikasi
     * (localhost:8000 atau 127.0.0.1:8000), jadi tidak bergantung pada APP_URL.
     */
    public function url(): string
    {
        return asset('storage/' . $this->path);
    }
}
