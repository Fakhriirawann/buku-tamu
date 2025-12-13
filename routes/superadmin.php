<?php

use App\Http\Controllers\Superadmin\DashboardController;
use App\Http\Controllers\Superadmin\GaleriController;
use App\Http\Controllers\Superadmin\KategoriController;
use App\Http\Controllers\Superadmin\OrderController;
use App\Http\Controllers\Superadmin\PenggunaController;
use App\Http\Controllers\Superadmin\ProdukController;
use App\Http\Controllers\Superadmin\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin', [DashboardController::class, 'index'])->name('superadmin');

    Route::resource('/superadmin/kategori', KategoriController::class)->names('superadmin.kategori');
    Route::resource('/superadmin/order', OrderController::class)->names('superadmin.order');
    Route::resource('/superadmin/produk', ProdukController::class)->names('superadmin.produk');
    Route::resource('/superadmin/galeri', GaleriController::class)->names('superadmin.galeri');
    Route::resource('/superadmin/pengguna', PenggunaController::class)->names('superadmin.pengguna');

    Route::get('/superadmin/website', [WebsiteController::class, 'index'])->name('superadmin.website');
    Route::put('/superadmin/website/update', [WebsiteController::class, 'update'])->name('superadmin.website.update');
});
