<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DetailPesananController;
use App\Http\Controllers\DonatController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest (menggunakan Partial View)
|--------------------------------------------------------------------------
*/
Route::get('/', [GuestController::class, 'index'])->name('home');
Route::get('/auth', [GuestController::class, 'login'])->name('login');
Route::get('/register', [GuestController::class, 'register'])->name('register');
Route::post('/auth', [AuthController::class, 'login'])->name('login.process');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

// Form pertanyaan (validasi form)
Route::post('/question', [QuestionController::class, 'store'])->name('question.store');

// Alias lama: /guest diarahkan ke Home
Route::redirect('/guest', '/');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::get('/admin', [AdminController::class, 'index'])->name('dashboard');

Route::prefix('admin')->group(function () {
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