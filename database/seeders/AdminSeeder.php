<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun ADMIN pertama (admin tidak bisa register lewat form).
 *
 *   php artisan db:seed --class=AdminSeeder
 *
 * Login:  admin@sadabi.com  /  admin123
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sadabi.com'],
            [
                'name' => 'Admin SaDaBi',
                'password' => 'admin123', // otomatis di-hash oleh cast 'hashed' pada model User
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}
