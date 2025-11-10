<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\CustomerController;

// Halaman Customer (Katalog Barang)
Route::get('/', [CustomerController::class, 'index'])->name('customer.index');
Route::post('/pesan', [CustomerController::class, 'pesanBarang'])->name('customer.pesan');

// Halaman Pesanan Customer (CRUD Pesanan)
Route::get('/pesanan-saya', [CustomerController::class, 'pesananSaya'])->name('customer.pesanan');
Route::get('/pesanan/{id}/edit', [CustomerController::class, 'editPesanan'])->name('customer.pesanan.edit');
Route::put('/pesanan/{id}', [CustomerController::class, 'updatePesanan'])->name('customer.pesanan.update');
Route::delete('/pesanan/{id}', [CustomerController::class, 'hapusPesanan'])->name('customer.pesanan.destroy');

// Halaman Admin (CRUD Barang)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
});
