<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// SEMUA YANG BUTUH LOGIN MASUK KE SINI
Route::middleware('auth')->group(function () {

    // 1. Route Profile (Bawaan Breeze diletakkan di sini agar aman)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 2. KHUSUS ROLE ADMIN (Gunakan Middleware 'role:admin')
    Route::middleware('role:admin')->group(function () {
        Route::resource('customer', CustomerController::class);
        Route::resource('service', ServiceController::class);

        // Fitur hapus, edit, dan laporan PDF hanya untuk Admin
        Route::get('/transaction/report', [TransactionController::class, 'report'])->name('transaction.report');
        Route::get('/transaction/{transaction}/edit', [TransactionController::class, 'edit'])->name('transaction.edit');
        Route::put('/transaction/{transaction}', [TransactionController::class, 'update'])->name('transaction.update');
        Route::delete('/transaction/{transaction}', [TransactionController::class, 'destroy'])->name('transaction.destroy');
    });

    // 3. AKSES BERSAMA (Admin & User bisa akses ini)
    Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction.index');
    Route::get('/transaction/create', [TransactionController::class, 'create'])->name('transaction.create');
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');
    Route::get('/transaction/{transaction}/struk', [TransactionController::class, 'struk'])->name('transaction.struk');

});

require __DIR__.'/auth.php';
