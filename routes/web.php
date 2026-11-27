<?php

use App\Http\Controllers\LayananController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ProfileController;
use App\Models\Layanan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $layanans = collect();
    try {
        if (Schema::hasTable('layanans')) {
            $layanans = Layanan::orderBy('harga_per_kg')->get();
        }
    } catch (\Throwable $e) {
        $layanans = collect();
    }

    return view('welcome', compact('layanans'));
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [TransaksiController::class, 'dashboard'])->name('dashboard');
    Route::resource('layanan', LayananController::class)->except(['show']);
    Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::patch('/transaksi/{transaksi}/selesai', [TransaksiController::class, 'selesai'])->name('transaksi.selesai');
});

require __DIR__.'/auth.php';
