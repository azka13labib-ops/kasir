<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    Route::resource('/kategori', KategoriController::class);
    Route::resource('/barang', BarangController::class);
    Route::resource('/supplier', SupplierController::class);
    
    // Penjualan routes (make sure export PDF is defined before resource to avoid parameter collision)
    Route::get('/penjualan/export/pdf', [PenjualanController::class, 'exportPdf'])->name('penjualan.export.pdf');
    Route::resource('/penjualan', PenjualanController::class);

    // Pembelian routes
    Route::resource('/pembelian', PembelianController::class);
    Route::put('/pembelian/{id}/selesai', [PembelianController::class, 'updateStatus'])->name('pembelian.selesai');
});



require __DIR__.'/auth.php';
