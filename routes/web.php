<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\LaporanKehilanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PengunjungController::class, 'index'])
    ->name('pengunjung.index');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [BarangController::class, 'index'])
        ->name('dashboard');

    Route::resource('barang', BarangController::class)->except(['show']);

    Route::get('/admin/barang-hilang', [LaporanKehilanganController::class, 'adminIndex'])
        ->name('admin.barang-hilang.index');

    Route::patch('/admin/barang-hilang/{laporan}/status', [LaporanKehilanganController::class, 'updateStatus'])
        ->name('admin.barang-hilang.status');

    Route::get('/admin/barang-ditemukan', [BarangController::class, 'ditemukan'])
        ->name('admin.barang-ditemukan.index');

});

Route::middleware('auth')->group(function () {

    Route::get('/user/dashboard', function () {
        if (auth()->user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        return view('user.dashboard');
    })->name('user.dashboard');

    Route::get('/user/laporan/create', [LaporanKehilanganController::class, 'create'])
        ->name('user.laporan.create');

    Route::post('/user/laporan', [LaporanKehilanganController::class, 'store'])
        ->name('user.laporan.store');

    Route::get('/user/laporan', [LaporanKehilanganController::class, 'index'])
        ->name('user.laporan.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
