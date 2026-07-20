<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\InovasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\RevisionNoteController;
use App\Http\Controllers\Admin\OpdController;
use App\Http\Controllers\Admin\DocumentTypeController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Livewire\Admin\ManageDocumentTypes;
use App\Livewire\Admin\ManageUsers;
use App\Http\Controllers\PortalController;
use App\Livewire\ManageSupportingDocuments;
// use App\Http\Controllers\SupportingDocumentController; // (Dihapus karena tidak lagi digunakan)


/*
|--------------------------------------------------------------------------
| Rute Publik (Bisa Diakses Siapa Saja)
|--------------------------------------------------------------------------
*/

Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/inovasi/{inovasi:slug}', [PortalController::class, 'show'])->name('portal.show');
Route::get('/galeri-inovasi', [PortalController::class, 'galery'])->name('portal.galery');
Route::get('/api/map-locations', [PortalController::class, 'mapLocations'])->name('portal.map-locations');

Route::get('/kebijakan-privasi', function () {
    return view('pages.privacy');
})->name('pages.privacy');

Route::get('/syarat-ketentuan', function () {
    return view('pages.terms');
})->name('pages.terms');


/*
|--------------------------------------------------------------------------
| Rute SSO (Tidak Memerlukan Login)
|--------------------------------------------------------------------------
*/
Route::match(['get', 'post'], '/sso/callback', [App\Http\Controllers\SsoController::class, 'callback'])->name('sso.callback');

/*
|--------------------------------------------------------------------------
| Rute Internal (Memerlukan Login)
|--------------------------------------------------------------------------
*/

// (DIUBAH) Grup middleware utama sekarang mencakup SEMUA rute yang memerlukan login
Route::middleware(['auth', 'verified'])->group(function () {

    // SSO Logout — logs out and redirects to Master Web
    Route::match(['get', 'post'], '/sso/logout', [App\Http\Controllers\SsoController::class, 'logout'])->name('sso.logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('can:viewDashboard');

    Route::get('/dashboard/inovasi/create', [InovasiController::class, 'create'])->name('inovasi.create');
    Route::get('/inovasi-saya', [InovasiController::class, 'myInnovations'])->name('inovasi.saya');

    // --- Rute Profil Pengguna ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Rute 2FA (Super Admin Only) ---
    Route::get('/two-factor-setup', [TwoFactorController::class, 'show'])->name('two-factor.setup');
    Route::post('/two-factor-setup/enable', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::post('/two-factor-setup/confirm', [TwoFactorController::class, 'confirmEnable'])->name('two-factor.confirm');
    Route::post('/two-factor-setup/disable', [TwoFactorController::class, 'disable'])->name('two-factor.disable');

    // --- Rute Panel Admin ---
    Route::prefix('admin')->middleware('can:viewAny,App\Models\User')->name('admin.')->group(function () {
        Route::resource('opds', OpdController::class);
        Route::get('document-types', ManageDocumentTypes::class)->name('document-types.index');
        Route::resource('document-types', DocumentTypeController::class)->except(['show', 'index']);
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::delete('activity-logs', [ActivityLogController::class, 'clear'])->name('activity-logs.clear');
    });

    // --- Rute Manajemen Akun ---
    Route::get('users', ManageUsers::class)->name('users.index');
    Route::resource('users', UserController::class)->except(['show', 'index']);

    // --- Rute Aksi Inovasi ---
    Route::post('/inovasi', [InovasiController::class, 'store'])->name('inovasi.store');

    Route::prefix('inovasi/{inovasi}')->group(function () {
        Route::get('edit', [InovasiController::class, 'edit'])->name('inovasi.edit');
        Route::patch('/', [InovasiController::class, 'update'])->name('inovasi.update');
        Route::delete('/', [InovasiController::class, 'destroy'])->name('inovasi.destroy');
        Route::patch('approve', [InovasiController::class, 'approve'])->name('inovasi.approve');
        Route::get('data-dukung', ManageSupportingDocuments::class)->name('data-dukung.index');
        Route::get('data-dukung/zip', [InovasiController::class, 'downloadZip'])->name('inovasi.download-zip');
        Route::post('notes', [RevisionNoteController::class, 'store'])->name('notes.store');
    });

    Route::delete('/notes/{note}', [RevisionNoteController::class, 'destroy'])->name('notes.destroy');

    Route::get('/supporting-documents/{supportingDocument}/download', function (\App\Models\SupportingDocument $supportingDocument) {
        return Illuminate\Support\Facades\Storage::disk('public')->download($supportingDocument->file_path, $supportingDocument->document_name);
    })->name('supporting-documents.download');

    // --- Rute Laporan (Rate limited) ---
    Route::middleware('throttle:5,1')->group(function () {
        Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    });
});

require __DIR__ . '/auth.php';
