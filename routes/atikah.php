<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTE MILIK ATIKAH
|--------------------------------------------------------------------------
| File ini di-require oleh routes/web.php (dikelola Nadhira), jadi Atikah dan
| Nadhira tidak pernah mengedit file route yang sama (tidak ada konflik Git).
|
| Cara pakai: saat mengerjakan sebuah kartu, hapus tanda // pada blok kartu itu.
| Jangan mengaktifkan blok sebelum controller-nya ada.
*/

// ======================= PUBLIK (tanpa login) =======================

// --- BL-07: Form peminjaman ---
// Route::get('/peminjaman', [LoanController::class, 'create'])->name('loans.create');
// Route::post('/peminjaman', [LoanController::class, 'store'])->name('loans.store');
// Route::get('/peminjaman/selesai/{loan_number}', [LoanController::class, 'done'])->name('loans.done');


// ================= ADMIN SAJA (data master) =================
Route::middleware(['auth', 'role:admin'])->group(function () {

    // --- BL-02: CRUD Kategori ---
    // Route::resource('categories', CategoryController::class)->except('show');

    // --- BL-04: CRUD Inventaris ---
    // Route::resource('inventories', InventoryController::class);
});


// ================= ADMIN DAN ASLAB (proses operasional) =================
Route::middleware(['auth', 'role:admin|aslab'])->group(function () {

    // --- BL-09: Pengembalian ---
    // Route::get('/pengembalian', [ReturnController::class, 'index'])->name('returns.index');
    // Route::get('/pengembalian/{loan}', [ReturnController::class, 'show'])->name('returns.show');
    // Route::get('/pengembalian/{loan}/catat', [ReturnController::class, 'create'])->name('returns.create');
    // Route::post('/pengembalian/{loan}', [ReturnController::class, 'store'])->name('returns.store');

    // --- BL-10: Laporan ---
    // Route::get('/laporan/peminjaman', [ReportController::class, 'loans'])->name('reports.loans');
    // Route::get('/laporan/inventaris', [ReportController::class, 'inventories'])->name('reports.inventories');
});
