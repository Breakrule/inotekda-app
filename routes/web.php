<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InovasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupportingDocumentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\RevisionNoteController;
use App\Http\Controllers\Admin\OpdController;
use App\Http\Controllers\Admin\DocumentTypeController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\PortalController;

/*
|--------------------------------------------------------------------------
| Rute Publik (Bisa Diakses Siapa Saja)
|--------------------------------------------------------------------------
*/
Route::get('/', [PortalController::class, 'index'])->name('portal.index');

// (DIUBAH) Rute spesifik 'create' harus ada SEBELUM rute dinamis '{slug}'
Route::get('/inovasi/create', [InovasiController::class, 'create'])->middleware('auth')->name('inovasi.create');
Route::get('/inovasi/{inovasi:slug}', [PortalController::class, 'show'])->name('portal.show');


/*
|--------------------------------------------------------------------------
| Rute Internal (Memerlukan Login)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Panel Admin
    Route::prefix('admin')->middleware('can:viewAny,App\Models\User')->name('admin.')->group(function () {
        Route::resource('opds', OpdController::class);
        Route::resource('document-types', DocumentTypeController::class)->only(['index', 'edit', 'update']);
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });

    // Manajemen Akun
    Route::resource('users', UserController::class)->except(['show']);

    // Rute Inovasi (Aksi)
    Route::post('/inovasi', [InovasiController::class, 'store'])->name('inovasi.store');
    Route::get('/inovasi/{inovasi}/edit', [InovasiController::class, 'edit'])->name('inovasi.edit');
    Route::patch('/inovasi/{inovasi}', [InovasiController::class, 'update'])->name('inovasi.update');
    Route::delete('/inovasi/{inovasi}', [InovasiController::class, 'destroy'])->name('inovasi.destroy');
    Route::patch('/inovasi/{inovasi}/approve', [InovasiController::class, 'approve'])->name('inovasi.approve');

    // Data Dukung & Catatan Revisi
    Route::get('/inovasi/{inovasi}/data-dukung', [SupportingDocumentController::class, 'index'])->name('data-dukung.index');
    Route::post('/inovasi/{inovasi}/data-dukung', [SupportingDocumentController::class, 'store'])->name('data-dukung.store');
    Route::delete('/data-dukung/{document}', [SupportingDocumentController::class, 'destroy'])->name('data-dukung.destroy');
    Route::post('/inovasi/{inovasi}/notes', [RevisionNoteController::class, 'store'])->name('notes.store');
    Route::delete('/notes/{note}', [RevisionNoteController::class, 'destroy'])->name('notes.destroy');

    // Laporan
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
});

require __DIR__ . '/auth.php';