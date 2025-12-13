<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PesertaController;
use App\Http\Controllers\Admin\WebsiteController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin');

    Route::resource('/admin/galeri', GaleriController::class)->names('admin.galeri');

    // event
    Route::get('/admin/printkartuevent/{id}', [EventController::class, 'printKartu'])->name('admin.printkartu');
    Route::get('admin/event/download-qrcode/{id}', [EventController::class, 'showQrPage']);
    Route::resource('/admin/event', EventController::class)->names('admin.event');
    Route::post('admin/event/download-qrcode', [EventController::class, 'downloadQRCodes']);
    Route::get('/admin/eventlabel/{idevent}', [EventController::class, 'eventlabel'])->name('admin.eventlabel');
    Route::post('/admin/eventlabelsimpan', [EventController::class, 'eventlabelsimpan'])->name('admin.eventlabelsimpan');
    Route::put('/admin/eventlabelupdate/{id}', [EventController::class, 'eventlabelupdate'])->name('admin.eventlabelsimpan');
    Route::put('/admin/eventlabelupdate/{id}', [EventController::class, 'eventlabelupdate'])->name('admin.eventlabelupdate');
    Route::delete('/admin/eventlabelhapus/{id}', [EventController::class, 'eventlabelhapus'])->name('admin.eventlabelhapus');
    Route::get('/admin/eventhadir/{kode}', [EventController::class, 'eventhadir'])->name('admin.eventhadir');
    Route::get('/admin/eventhadir-confirm/{kode}', [EventController::class, 'eventhadirConfirm'])->name('admin.eventhadir.confirm');
    Route::post('/admin/eventhadir-save/{kode}', [EventController::class, 'eventhadirSave'])->name('admin.eventhadir.save');

    // peserta
    Route::get('/admin/peserta', [PesertaController::class, 'index'])->name('admin.peserta.index');
    Route::get('/admin/peserta/print-struk/{id}', [PesertaController::class, 'printStruk'])->name('admin.peserta.print-struk');
    Route::get('admin/event-stats/{id}', [PesertaController::class, 'eventStats']);
    Route::get('/admin/pesertadetail/{id}', [PesertaController::class, 'detail'])->name('admin.peserta.detail');
    Route::delete('/admin/peserta/{id}', [PesertaController::class, 'destroy'])->name('admin.peserta.destroy');
    Route::get('/admin/peserta/search', [PesertaController::class, 'search'])->name('admin.peserta.search');
    Route::get('/admin/peserta/tambah', [PesertaController::class, 'tambah'])->name('admin.peserta.tambah');
    Route::post('/admin/peserta/tambah', [PesertaController::class, 'tambahSimpan'])->name('admin.peserta.tambah.simpan');
    Route::get('/admin/peserta/event-fields/{idevent}', [PesertaController::class, 'getEventFields'])->name('admin.peserta.event-fields');
    Route::get('/admin/peserta/export', [PesertaController::class, 'exportExcel'])->name('admin.peserta.export');

    Route::get('/admin/eventpeserta/{id}', [PesertaController::class, 'eventpeserta'])->name('admin.eventpeserta');
    Route::get('/admin/eventpesertatambah/{id}', [PesertaController::class, 'eventpesertatambah'])->name('admin.eventpesertatambah');
    Route::post('/admin/eventpesertasimpan/{id}', [PesertaController::class, 'eventpesertasimpan'])->name('admin.eventpesertasimpan');

    Route::get('/admin/website', [WebsiteController::class, 'index'])->name('admin.website');
    Route::put('/admin/website/update', [WebsiteController::class, 'update'])->name('admin.website.update');
    // Route Edit & Update Peserta
Route::get('admin/peserta/{id}/edit', [App\Http\Controllers\admin\PesertaController::class, 'edit'])->name('admin.peserta.edit');
Route::put('admin/peserta/{id}', [App\Http\Controllers\admin\PesertaController::class, 'update'])->name('admin.peserta.update');
Route::post('admin/checkin-ajax', [App\Http\Controllers\admin\PesertaController::class, 'checkInAjax'])->name('admin.peserta.checkin.ajax');
// Route Verifikasi Wajah (Selfie)
Route::post('admin/verifikasi-wajah', [App\Http\Controllers\admin\PesertaController::class, 'verifikasiWajah'])->name('admin.peserta.verifikasi');
});

Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin', [DashboardController::class, 'index'])->name('superadmin');

    Route::resource('/superadmin/galeri', GaleriController::class)->names('superadmin.galeri');

    Route::get('/superadmin/website', [WebsiteController::class, 'index'])->name('superadmin.website');
    Route::put('/superadmin/website/update', [WebsiteController::class, 'update'])->name('superadmin.website.update');
});
