<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin dan aslab: proses operasional
Route::middleware(['auth', 'role:admin|aslab'])->group(function () {
    // persetujuan (BL-08), pengembalian (BL-09), laporan (BL-10), surat (BL-11)
});

// Admin saja: data master
Route::middleware(['auth', 'role:admin'])->group(function () {
    // kategori (BL-02), lokasi (BL-03), inventaris (BL-04)
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('locations', LocationController::class)->except('show');
});