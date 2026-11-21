<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\ClearanceLetterController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTE UTAMA (dikelola Nadhira)
|--------------------------------------------------------------------------
| Route milik Atikah ada di routes/atikah.php (di-require di bagian bawah).
| Saat mengerjakan kartu milikmu, hapus tanda // pada blok kartu tersebut.
*/

// Halaman awal: arahkan ke formulir peminjaman publik jika sudah ada (BL-07)
Route::get('/', function () {
    return Route::has('loans.create')
        ? redirect()->route('loans.create')
        : view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ================= ADMIN SAJA (data master) =================
Route::middleware(['auth', 'role:admin'])->group(function () {

    // --- BL-03: CRUD Lokasi ---
    
Route::resource('locations', LocationController::class)->except('show');
});

// ================= ADMIN DAN ASLAB (proses operasional) =================
Route::middleware(['auth', 'role:admin|aslab'])->group(function () {

    // --- BL-08: Persetujuan ---
    // Route::get('/persetujuan', [ApprovalController::class, 'index'])->name('approvals.index');
    // Route::get('/persetujuan/{loan}', [ApprovalController::class, 'show'])->name('approvals.show');
    // Route::post('/persetujuan/{loan}/setujui', [ApprovalController::class, 'approve'])->name('approvals.approve');
    // Route::post('/persetujuan/{loan}/tolak', [ApprovalController::class, 'reject'])->name('approvals.reject');

    // --- BL-11: Surat Bebas Lab ---
    // Route::get('/surat-bebas-lab', [ClearanceLetterController::class, 'index'])->name('clearance.index');
    // Route::post('/surat-bebas-lab/periksa', [ClearanceLetterController::class, 'check'])->name('clearance.check');
    // Route::post('/surat-bebas-lab/terbitkan', [ClearanceLetterController::class, 'store'])->name('clearance.store');
});

// Route milik Atikah (BL-02, BL-04, BL-07, BL-09, BL-10)
require __DIR__.'/atikah.php';

// Route autentikasi bawaan Breeze
require __DIR__.'/auth.php';
