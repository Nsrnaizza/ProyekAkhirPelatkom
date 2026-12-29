<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Web — Salon Melati
|--------------------------------------------------------------------------
| Mengatur seluruh alamat halaman publik, autentikasi, pelanggan, dan admin.
*/

// Halaman publik (bisa diakses tanpa login)
Route::get('/', [ServiceController::class, 'home'])->name('home');
Route::get('/layanan', [ServiceController::class, 'catalog'])->name('catalog');

// Autentikasi (hanya untuk pengunjung yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');

    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

// Fitur pelanggan yang sudah login (CREATE, READ & BATALKAN reservasi + profil + unduh PDF)
Route::middleware('auth')->group(function () {
    Route::get('/profil', [AuthController::class, 'profile'])->name('profile');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/reservasi', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/reservasi/baru', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/reservasi/konfirmasi', [BookingController::class, 'confirm'])->name('booking.confirm');
    Route::post('/reservasi', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/reservasi/{booking}/berhasil', [BookingController::class, 'success'])->name('booking.success');
    Route::patch('/reservasi/{booking}/batal', [BookingController::class, 'cancel'])->name('booking.cancel');

    // PLUGIN DomPDF: route untuk membuat dan mengunduh bukti reservasi PDF
    Route::get('/reservasi/{booking}/pdf', [BookingController::class, 'pdf'])->name('booking.pdf');
});

// Panel admin (wajib login + role admin melalui middleware AdminOnly)
Route::middleware(['auth', AdminOnly::class])->prefix('admin')->group(function () {
    // Dashboard & update status reservasi (READ & UPDATE reservasi)
    Route::get('/', [BookingController::class, 'dashboard'])->name('admin.dashboard');
    Route::patch('/reservasi/{booking}', [BookingController::class, 'updateStatus'])->name('admin.status');

    // CRUD layanan lengkap: index, create, store, edit, update, destroy
    Route::resource('services', ServiceController::class)->except('show');
});
