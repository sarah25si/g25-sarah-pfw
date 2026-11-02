<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\DonatController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;


// ===== Guest (PartialView) =====
Route::get('/', [GuestController::class, 'index'])->name('home');
Route::get('/auth', [GuestController::class, 'login'])->name('login');
Route::get('/register', [GuestController::class, 'register'])->name('register');

// Proses form login
Route::post('/auth', [AuthController::class, 'login'])->name('login.process');

// Rute Bawaan / Contoh
Route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);

Route::get('/about', function () {
    return view('halaman-about');
});

Route::get('/matakuliah/show/{param1?}', function ($param1 = '') {
    return 'Anda mengakses matakuliah ' . $param1;
});

Route::get('/matakuliah/{param1}', [MatakuliahController::class, 'show']);

Route::post('/question', [QuestionController::class, 'store'])->name('question.store');

// Alias lama: /guest diarahkan ke Home
Route::redirect('/guest', '/');

// Rute Dashboard Admin (Diakses via 127.0.0.1:8000/admin)
Route::get('/admin', [AdminController::class, 'index'])->name('dashboard');

// Rute Master Data Admin (Pelanggan, Donat, Kategori, User)
Route::prefix('admin')->group(function () {
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('user', UserController::class);
    Route::resource('donat', DonatController::class);
    Route::resource('kategori', KategoriController::class);
});