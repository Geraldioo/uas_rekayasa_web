<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\Peserta;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'peserta.dashboard');
    })->name('dashboard');

    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'download'])->name('pembayaran.download');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori-event', Admin\KategoriEventController::class)
        ->parameters(['kategori-event' => 'kategori']);

    Route::resource('events', Admin\EventController::class);

    Route::get('/pendaftaran', [Admin\PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::patch('/pendaftaran/{pendaftaran}/konfirmasi', [Admin\PendaftaranController::class, 'konfirmasi'])->name('pendaftaran.konfirmasi');
    Route::patch('/pendaftaran/{pendaftaran}/batal', [Admin\PendaftaranController::class, 'batal'])->name('pendaftaran.batal');
});

Route::middleware(['auth', 'role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/dashboard', [Peserta\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/events', [Peserta\EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [Peserta\EventController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/daftar', [Peserta\PendaftaranController::class, 'store'])->name('events.daftar');

    Route::get('/pendaftaran', [Peserta\PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::delete('/pendaftaran/{pendaftaran}', [Peserta\PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
    Route::post('/pendaftaran/{pendaftaran}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
});
