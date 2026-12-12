<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\LaporanKehilanganController;
use Illuminate\Support\Facades\Route;


// Halaman utama
Route::get('/', [PengunjungController::class, 'index'])
    ->name('pengunjung.index');

// Halaman khusus Admin (sementara untuk tes)
Route::middleware('auth')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [BarangController::class, 'index'])
        ->name('dashboard');

    // CRUD Barang
    Route::resource('barang', BarangController::class)->except(['show']);

    // Menu Admin: Barang Hilang
    Route::get('/admin/barang-hilang', [LaporanKehilanganController::class, 'adminIndex'])
        ->name('admin.barang-hilang.index');

    // BARU: Ubah status laporan kehilangan
    Route::patch('/admin/barang-hilang/{laporan}/status', [LaporanKehilanganController::class, 'updateStatus'])
        ->name('admin.barang-hilang.status');

    // Menu Admin: Barang Ditemukan (BARU)
    Route::get('/admin/barang-ditemukan', [BarangController::class, 'ditemukan'])
        ->name('admin.barang-ditemukan.index');

});



// Halaman khusus User
Route::middleware('auth')->group(function () {

    Route::get('/user/dashboard', function () {
        if (auth()->user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        return view('user.dashboard');
    })->name('user.dashboard');

    // Form laporan kehilangan
    Route::get('/user/laporan/create', [LaporanKehilanganController::class, 'create'])
        ->name('user.laporan.create');

    // Menyimpan laporan kehilangan
    Route::post('/user/laporan', [LaporanKehilanganController::class, 'store'])
        ->name('user.laporan.store');

    // Riwayat laporan User
    Route::get('/user/laporan', [LaporanKehilanganController::class, 'index'])
        ->name('user.laporan.index');
});



// Routes profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';