
<?php

use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use App\Http\Controllers\PhotoboxController;

/* NOTE: Do Not Remove */
Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix') . '/livewire/update', $handle);
});
Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle);
});
/* END */

// ── Flow Pixfin Photobox (Tanpa Pose Guide) ──

// 1. Halaman Cover (Gambar Full + Tombol Mulai)
// 1. Halaman Cover Depan (MULAI)
Route::get('/', [PhotoboxController::class, 'mulai'])->name('pixfin.mulai');

// 2. Halaman Pilih Grid (Langsung masuk sini)
Route::get('/grid', [PhotoboxController::class, 'home'])->name('pixfin.home');

// 3. Halaman Sesi Kamera
Route::get('/capture', [PhotoboxController::class, 'capture'])->name('pixfin.capture');

// 4. Halaman Edit & Unduh
Route::get('/edit', [PhotoboxController::class, 'edit'])->name('pixfin.edit');

// Fallback
Route::get('/home', [PhotoboxController::class, 'home'])->name('home');