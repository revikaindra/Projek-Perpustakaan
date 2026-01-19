<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AnggotaDashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RatingController;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

// Public Area

Route::get('/', [PublicController::class, 'index'])->name('home');

Route::get('/event', function () {
    $events = Event::where('status', 'active')
        ->orderBy('tanggal_mulai', 'asc')
        ->get();

    return view('public.event', compact('events'));
})->name('public.event');

Route::get('/event/{id}', [EventController::class, 'showPublic'])->name('public.event.detail');
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');
Route::get('/buku/detail/{id}', [BukuController::class, 'showPublicDetail'])->name('public.buku.detail');

// Anggota Area
Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->group(function () {
    Route::get('/dashboard', [AnggotaDashboardController::class, 'index'])->name('anggota.dashboard');
    Route::get('/buku-saya', [AnggotaDashboardController::class, 'bukuSaya'])->name('anggota.buku');
    Route::get('/katalog', [AnggotaDashboardController::class, 'katalog'])->name('anggota.katalog');
    Route::get('/riwayat', [AnggotaDashboardController::class, 'riwayatPinjam'])->name('anggota.riwayat');
    Route::get('/profil', [AnggotaDashboardController::class, 'profil'])->name('anggota.profil');
    Route::put('/profil/update', [AnggotaDashboardController::class, 'updateProfil'])->name('anggota.profil.update');
    Route::post('/rating/store', [RatingController::class, 'store'])->name('rating.store');
    Route::put('/rating/{id}', [RatingController::class, 'update'])->name('rating.update');
    Route::delete('/rating/{id}', [RatingController::class, 'destroy'])->name('rating.destroy');
});

// Admin Area
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Group Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
    Route::get('/laporan/peminjaman', [LaporanController::class, 'peminjaman'])
        ->name('laporan.peminjaman');
    Route::get('/laporan/pengembalian', [LaporanController::class, 'pengembalian'])
        ->name('laporan.pengembalian');
    Route::get('/laporan/rekap', [LaporanController::class, 'rekap'])
        ->name('laporan.rekap');

    // Resource Controllers
    Route::resource('event', EventController::class);
    Route::resource('buku', BukuController::class)->except(['show']);
    Route::resource('kategori', KategoriController::class);
    Route::resource('anggota', AnggotaController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::get('/buku-selection', [BukuController::class, 'selectSearch'])->name('admin.buku.select');

    // Pengembalian
    Route::get('/pengembalian', [PengembalianController::class, 'index'])
        ->name('pengembalian.index');
    Route::post('/pengembalian', [PengembalianController::class, 'store'])
        ->name('pengembalian.store');
});
