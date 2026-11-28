<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Pelanggan\PemesananController as PelangganPemesananController;
use App\Http\Controllers\Pelanggan\PembayaranController as PelangganPembayaranController;
use App\Http\Controllers\Fotografer\DashboardController as FotograferDashboardController;
use App\Http\Controllers\Fotografer\ProfilController as FotograferProfilController;
use App\Http\Controllers\Fotografer\PaketController as FotograferPaketController;
use App\Http\Controllers\Fotografer\PemesananController as FotograferPemesananController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\RekapController as AdminRekapController;
use Illuminate\Support\Facades\Route;

// ============================================================
// MODUL PUBLIK — Halaman Utama & Katalog Fotografer (tanpa auth)
// ============================================================
Route::get('/', [KatalogController::class, 'index'])->name('home');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.show');

// Pengarah Dashboard Otomatis Sesuai Role
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'fotografer' => redirect()->route('fotografer.dashboard'),
        default => redirect()->route('pelanggan.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

// Grup Rute Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::patch('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggleStatus');

    Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::patch('/pembayaran/{id}/verifikasi', [AdminPembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    Route::patch('/pemesanan/{id}/cek-hasil', [AdminPembayaranController::class, 'cekHasil'])->name('pemesanan.cek-hasil');
    Route::patch('/pemesanan/{id}/kirim-hasil', [AdminPembayaranController::class, 'kirimHasil'])->name('pemesanan.kirim-hasil');

    Route::get('/rekap', [AdminRekapController::class, 'index'])->name('rekap.index');
    Route::patch('/pemesanan/{id}/reschedule', [AdminRekapController::class, 'reschedule'])->name('pemesanan.reschedule');
});

// Grup Rute Fotografer
Route::middleware(['auth', 'role:fotografer'])->prefix('fotografer')->name('fotografer.')->group(function () {
    Route::get('/dashboard', [FotograferDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil/edit', [FotograferProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [FotograferProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/portofolio', [FotograferProfilController::class, 'uploadPortofolio'])->name('profil.uploadPortofolio');
    Route::delete('/profil/portofolio', [FotograferProfilController::class, 'deletePortofolio'])->name('profil.deletePortofolio');

    Route::resource('paket', FotograferPaketController::class)->except(['show']);

    Route::get('/pemesanan', [FotograferPemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{id}', [FotograferPemesananController::class, 'show'])->name('pemesanan.show');
    Route::patch('/pemesanan/{id}/konfirmasi', [FotograferPemesananController::class, 'konfirmasi'])->name('pemesanan.konfirmasi');
    Route::patch('/pemesanan/{id}/hasil', [FotograferPemesananController::class, 'uploadHasil'])->name('pemesanan.uploadHasil');
    Route::patch('/pemesanan/{id}/reschedule', [FotograferPemesananController::class, 'reschedule'])->name('pemesanan.reschedule');
});

// Grup Rute Pelanggan
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pemesanan/buat/{paket_id}', [PelangganPemesananController::class, 'create'])->name('pemesanan.create');
    Route::post('/pemesanan', [PelangganPemesananController::class, 'store'])->name('pemesanan.store');
    Route::get('/pemesanan/{id}', [PelangganPemesananController::class, 'show'])->name('pemesanan.show');
    Route::post('/pembayaran/{pemesanan_id}', [PelangganPembayaranController::class, 'store'])->name('pembayaran.store');
});

// Rute Profil Bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';