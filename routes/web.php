<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/event/{id}', [HomeController::class, 'event']);
Route::post('/eventdaftar/{id}', [HomeController::class, 'eventdaftar']);
Route::get('/event/{id}/registrasi-success', [HomeController::class, 'registrasiSuccess'])->name('event.registrasi.success');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/midtrans/callback', [OrderController::class, 'callback']);
Route::post('/midtrans/callback', [OrderController::class, 'callback']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/hapusCache', function () {
    Artisan::call('optimize:clear');
    return 'Cache cleared!';
});

Route::get('symlink', function () {
    $storage = '/home/jokifigm/bukutamu.jokifigm.cloud/storage/app/public';
    $public = '/home/jokifigm/bukutamu.jokifigm.cloud/public/storage';

    if (!file_exists($public)) {
        symlink($storage, $public);
        return 'Symlink created!';
    }

    return 'Symlink already exists!';
});


require __DIR__ . '/auth.php';

require __DIR__ . '/admin.php';

require __DIR__ . '/superadmin.php';
