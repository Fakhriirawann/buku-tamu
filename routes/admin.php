<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PesertaController;
use App\Http\Controllers\Admin\WebsiteController;
use App\Http\Controllers\Admin\PengajuanController; 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| GROUP 1: ADMIN DASHBOARD (Tanpa Prefix URL 'admin.', tapi cek role)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Route ini bernama 'admin', penting untuk redirect login
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin');
    
    Route::get('/dashboard', function () {
        return Auth::user()->role == 'superadmin' ? redirect()->route('superadmin') : redirect()->route('admin');
    })->name('dashboard');

    Route::resource('/admin/galeri', GaleriController::class)->names('admin.galeri');
});

/*
|--------------------------------------------------------------------------
| GROUP 2: ADMIN MENU UTAMA
|--------------------------------------------------------------------------
| Semua route di sini otomatis punya prefix URL '/admin/...' 
| dan prefix Nama Route 'admin....'
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // --- 1. PENGAJUAN EVENT (GUEST) ---
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{id}/approve', [PengajuanController::class, 'approve'])->name('pengajuan.approve');
    Route::get('/pengajuan/{id}/reject', [PengajuanController::class, 'reject'])->name('pengajuan.reject');
    Route::delete('/pengajuan/{id}', [PengajuanController::class, 'destroy'])->name('pengajuan.destroy');

    // --- 2. MANAJEMEN EVENT ---
    Route::resource('/event', EventController::class)->names('event'); 
    
    Route::get('/event/download-qrcode/{id}', [EventController::class, 'showQrPage']);
    Route::post('/event/download-qrcode', [EventController::class, 'downloadQRCodes']);
    Route::get('/printkartuevent/{id}', [EventController::class, 'printKartu'])->name('printkartu');
    
    // Event Label
    Route::get('/eventlabel/{idevent}', [EventController::class, 'eventlabel'])->name('eventlabel');
    Route::post('/eventlabelsimpan', [EventController::class, 'eventlabelsimpan'])->name('eventlabelsimpan');
    Route::put('/eventlabelupdate/{id}', [EventController::class, 'eventlabelupdate'])->name('eventlabelupdate');
    Route::delete('/eventlabelhapus/{id}', [EventController::class, 'eventlabelhapus'])->name('eventlabelhapus');
    
    // Kehadiran (Manual / Scan via URL)
    Route::get('/eventhadir/{kode}', [EventController::class, 'eventhadir'])->name('eventhadir');
    Route::get('/eventhadir-confirm/{kode}', [EventController::class, 'eventhadirConfirm'])->name('eventhadir.confirm');
    Route::post('/eventhadir-save/{kode}', [EventController::class, 'eventhadirSave'])->name('eventhadir.save');

    // --- 3. MANAJEMEN PESERTA ---
    Route::get('/peserta', [PesertaController::class, 'index'])->name('peserta.index');
    Route::get('/peserta/tambah', [PesertaController::class, 'tambah'])->name('peserta.tambah');
    Route::post('/peserta/tambah', [PesertaController::class, 'tambahSimpan'])->name('peserta.tambah.simpan');
    Route::get('/peserta/export', [PesertaController::class, 'exportExcel'])->name('peserta.export');
    Route::get('/peserta/search', [PesertaController::class, 'search'])->name('peserta.search');
    Route::get('/peserta/print-struk/{id}', [PesertaController::class, 'printStruk'])->name('peserta.print-struk');
    Route::get('/pesertadetail/{id}', [PesertaController::class, 'detail'])->name('peserta.detail');
    Route::get('/peserta/print-struk/{id}', [PesertaController::class, 'printStruk'])->name('peserta.print-struk');
    Route::get('peserta/{id}/edit', [PesertaController::class, 'edit'])->name('peserta.edit');
    Route::put('peserta/{id}', [PesertaController::class, 'update'])->name('peserta.update');
    Route::delete('/peserta/{id}', [PesertaController::class, 'destroy'])->name('peserta.destroy');
    
    Route::get('/eventpeserta/{id}', [PesertaController::class, 'eventpeserta'])->name('eventpeserta');
    Route::get('/eventpesertatambah/{id}', [PesertaController::class, 'eventpesertatambah'])->name('eventpesertatambah');
    Route::post('/eventpesertasimpan/{id}', [PesertaController::class, 'eventpesertasimpan'])->name('eventpesertasimpan');
    Route::get('/peserta/event-fields/{idevent}', [PesertaController::class, 'getEventFields'])->name('peserta.event-fields');
    Route::get('event-stats/{id}', [PesertaController::class, 'eventStats']);

    // --- 🔴 PERBAIKAN ROUTE AJAX (PENTING) 🔴 ---
    // Karena sudah ada group 'admin.', nama di bawah cukup 'checkin.ajax'
    // Hasil gabungan: 'admin.checkin.ajax' (Sesuai panggilan di Blade)
    Route::post('checkin-ajax', [PesertaController::class, 'checkInAjax'])->name('checkin.ajax');
    Route::post('verifikasi-wajah', [PesertaController::class, 'verifikasiWajah'])->name('verifikasi.wajah');

    // --- 4. WEBSITE SETTING ---
    Route::get('/website', [WebsiteController::class, 'index'])->name('website');
    Route::put('/website/update', [WebsiteController::class, 'update'])->name('website.update');
});

/*
|--------------------------------------------------------------------------
| GROUP 3: KHUSUS SUPERADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin', [DashboardController::class, 'index'])->name('superadmin');
    Route::resource('/superadmin/galeri', GaleriController::class)->names('superadmin.galeri');
    Route::get('/superadmin/website', [App\Http\Controllers\Superadmin\WebsiteController::class, 'index'])->name('superadmin.website');
    Route::put('/superadmin/website/update', [App\Http\Controllers\Superadmin\WebsiteController::class, 'update'])->name('superadmin.website.update');
});