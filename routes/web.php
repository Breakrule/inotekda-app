<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InovasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupportingDocumentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\RevisionNoteController; // Tambahkan di atas
use App\Http\Controllers\Admin\OpdController; // Tambahkan di atas
use App\Http\Controllers\Admin\DocumentTypeController; // Tambahkan di atas
use App\Http\Controllers\Admin\ActivityLogController; // Tambahkan di atas
use App\Http\Controllers\PortalController; // Tambahkan di atas


Route::get('/tes-layout', function () {
    return view('layouts.public');
});

Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/inovasi/{inovasi:slug}', [PortalController::class, 'show'])->name('portal.show');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Grup rute yang memerlukan login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::prefix('admin')->middleware('can:viewAny,App\Models\User')->name('admin.')->group(function () {
        Route::resource('opds', OpdController::class);
        Route::resource('document-types', DocumentTypeController::class)->only(['index', 'edit', 'update']);
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        //nanti disini hehe
    });

    Route::resource('users', UserController::class)->except(['show']);

    // Rute untuk Supporting Documents
    Route::get('/inovasi/{inovasi}/data-dukung', [SupportingDocumentController::class, 'index'])->name('data-dukung.index');
    Route::post('/inovasi/{inovasi}/data-dukung', [SupportingDocumentController::class, 'store'])->name('data-dukung.store');
    Route::delete('/data-dukung/{document}', [SupportingDocumentController::class, 'destroy'])->name('data-dukung.destroy');

    // --- Rute Untuk Inovasi ---
    Route::get('/inovasi/create', [InovasiController::class, 'create'])->name('inovasi.create');
    Route::post('/inovasi', [InovasiController::class, 'store'])->name('inovasi.store');

    // RUTE BARU UNTUK AKSI EDIT, DELETE, & APPROVE
    Route::get('/inovasi/{inovasi}/edit', [InovasiController::class, 'edit'])->name('inovasi.edit');
    Route::patch('/inovasi/{inovasi}', [InovasiController::class, 'update'])->name('inovasi.update');
    Route::delete('/inovasi/{inovasi}', [InovasiController::class, 'destroy'])->name('inovasi.destroy');
    Route::patch('/inovasi/{inovasi}/approve', [InovasiController::class, 'approve'])->name('inovasi.approve');

    // Rute untuk Laporan
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

    // ...
    Route::post('/inovasi/{inovasi}/notes', [RevisionNoteController::class, 'store'])->name('notes.store');
    Route::delete('/notes/{note}', [RevisionNoteController::class, 'destroy'])->name('notes.destroy');

});


require __DIR__ . '/auth.php';
