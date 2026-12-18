<?php

use App\Http\Controllers\BerkasController;
use Illuminate\Support\Facades\Route;

// Halaman utama (Publik bisa melihat data & peta)
Route::get('/', [BerkasController::class, 'index'])->name('berkas.index');
Route::get('/berkas', [BerkasController::class, 'index'])->name('berkas.index');

// Rute yang HANYA bisa diakses jika sudah Login sebagai Admin
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/berkas', [BerkasController::class, 'store'])->name('berkas.store');
    Route::get('/berkas/{id}/edit', [BerkasController::class, 'edit'])->name('berkas.edit');
    Route::put('/berkas/{id}', [BerkasController::class, 'update'])->name('berkas.update');
    Route::delete('/berkas/{id}', [BerkasController::class, 'destroy'])->name('berkas.destroy');
    Route::get('/dashboard', function () {
    return redirect()->route('berkas.index');
})->middleware(['auth', 'verified'])->name('dashboard');
});

require __DIR__.'/auth.php';
