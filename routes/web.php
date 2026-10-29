<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;

// --- IMPORT CONTROLLER GUEST & ADMIN (PENTING) ---
use App\Http\Controllers\GuestEventController;
use App\Http\Controllers\Admin\PengajuanController;

// --- Public Routes ---
Route::get('/', [HomeController::class, 'index']);
Route::get('/event/{id}', [HomeController::class, 'event'])->name('event');
Route::post('/eventdaftar/{id}', [HomeController::class, 'eventdaftar']);
Route::get('/event/{id}/registrasi-success', [HomeController::class, 'registrasiSuccess'])->name('event.registrasi.success');

// --- ROUTE GUEST PENGAJUAN
Route::get('/ajukan-event', [GuestEventController::class, 'create'])->name('ajukan.create');
Route::post('/ajukan-event', [GuestEventController::class, 'store'])->name('ajukan.store');
Route::get('/ajukan-event/sukses', function () {
    return view('guest_event_success');
})->name('ajukan.success');

// --- Order & Midtrans ---
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/midtrans/callback', [OrderController::class, 'callback']);
Route::post('/midtrans/callback', [OrderController::class, 'callback']);

// --- CHATBOT ---
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
Route::post('/chatbot/send', [ChatbotController::class, 'handleChat'])->name('chatbot.send');

// --- Auth Routes ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- Utilities ---
Route::get('/hapusCache', function () {
    Artisan::call('optimize:clear');
    return 'Cache cleared!';
});

Route::get('symlink', function () {
    $storage = storage_path('app/public');
    $public = public_path('storage');
    if (!file_exists($public)) {
        if(is_link($public)) unlink($public);
        symlink($storage, $public);
        return 'Symlink created!';
    }
    return 'Symlink already exists!';
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php'; // Pastikan file admin.php tidak ada error syntax
require __DIR__ . '/superadmin.php';