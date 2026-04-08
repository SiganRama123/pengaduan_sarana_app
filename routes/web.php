<?php

use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// Dashboard berdasarkan role
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.aspirasi.index');
        }
        return redirect()->route('aspirasi.create');
    })->name('dashboard');

    // Route Siswa
    Route::prefix('siswa')->name('aspirasi.')->group(function () {
        Route::get('/aspirasi/create', [AspirasiController::class, 'create'])->name('create');
        Route::post('/aspirasi', [AspirasiController::class, 'store'])->name('store');
        Route::get('/histori', [AspirasiController::class, 'histori'])->name('histori');
        Route::get('/aspirasi/{id}', [AspirasiController::class, 'show'])->name('show');
    });

    // Route Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/aspirasi', [AspirasiController::class, 'index'])->name('aspirasi.index');
        Route::get('/aspirasi/{id}/detail', [AspirasiController::class, 'detailAdmin'])->name('aspirasi.detail'); // Route baru
        Route::put('/aspirasi/{id}/status', [AspirasiController::class, 'updateStatus'])->name('aspirasi.update-status');

        // Route Kategori
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
    });
});

require __DIR__.'/auth.php';
