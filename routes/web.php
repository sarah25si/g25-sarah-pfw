<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DetailPesananController;
use App\Http\Controllers\DonatController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publik (siapa saja boleh membuka)
|--------------------------------------------------------------------------
*/
Route::get('/', [GuestController::class, 'index'])->name('home');

// Form pertanyaan (validasi form)
Route::post('/question', [QuestionController::class, 'store'])->name('question.store');

// Alias lama: /guest diarahkan ke Home
Route::redirect('/guest', '/');

/*
|--------------------------------------------------------------------------
| Authentication — hanya untuk yang BELUM login (middleware: guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/auth', [GuestController::class, 'login'])->name('login');
    Route::post('/auth', [AuthController::class, 'login'])->name('login.process');

    // Login dengan Google
    Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
    Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

    Route::get('/register', [GuestController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    // Lupa password via link di email
    Route::get('/forgot-password', [GuestController::class, 'forgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Khusus yang SUDAH login: logout & Profil Saya (ubah foto profil sendiri)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin — Authentication (auth) + Authorization (role:admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Master data
    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('user', UserController::class)->except('show');
    Route::resource('donat', DonatController::class)->except('show');
    Route::resource('kategori', KategoriController::class)->except('show');

    // Transaksi
    // Pesanan        -> Eloquent
    // Detail Pesanan -> Query Builder
    Route::resource('pesanan', PesananController::class)->except('show');
    Route::resource('detail-pesanan', DetailPesananController::class)
        ->except('show')
        ->parameters(['detail-pesanan' => 'id'])
        ->names('detail_pesanan');
});
