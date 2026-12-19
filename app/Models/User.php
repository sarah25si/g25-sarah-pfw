<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPasswordLink;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable; // Instruksi langkah 3: import Notifiable

#[Fillable(['name', 'email', 'password', 'role', 'profile_picture'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable; // Instruksi langkah 3: trait Notifiable dipakai di sini

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PELANGGAN = 'pelanggan';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Nama role untuk ditampilkan di header / sidebar.
     */
    public function roleLabel(): string
    {
        return $this->isAdmin() ? 'Admin' : 'Pelanggan';
    }

    /**
     * URL foto profil. Jika belum upload, dipakai foto bawaan.
     */
    public function fotoUrl(): string
    {
        return $this->profile_picture
            ? asset('storage/' . $this->profile_picture)
            : asset('assets-admin/images/profil-admin.jpeg');
    }

    /**
     * Email reset password (Lupa Password) memakai notifikasi buatan sendiri
     * supaya berbahasa Indonesia. Dipanggil otomatis oleh Password::sendResetLink().
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordLink($token));
    }
}
