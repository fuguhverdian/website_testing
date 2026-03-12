<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', [OrderController::class, 'index'])->name('home');

Route::prefix('pesanan')->group(function () {
    Route::get('/add', [OrderController::class, 'add'])->name('pesanan.add');
    Route::get('/{id}/edit', [OrderController::class, 'edit'])->name('pesanan.edit');
    Route::get('/product', [OrderController::class, 'cari'])->name('pesanan.cari');
    Route::post('/save', [OrderController::class, 'save'])->name('pesanan.save');
    Route::post('/update/{id}', [OrderController::class, 'update'])->name('pesanan.update');
    Route::delete('/delete/{id}', [OrderController::class, 'delete'])->name('pesanan.delete');
});


