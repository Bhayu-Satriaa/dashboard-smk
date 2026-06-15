<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruMagangIndustriController;
use App\Http\Controllers\GuruTamuController;
use App\Http\Controllers\DataIndustriController;
use App\Http\Controllers\DataIndustriImportController;
use App\Http\Controllers\PesertaDidikPklController;
use App\Http\Controllers\PesertaDidikPklImportController;
use App\Http\Controllers\PesertaDidikAktifController;
use App\Http\Controllers\PesertaDidikAktifExcelImportController;
use App\Http\Controllers\PesertaDidikMengulangController;
use App\Http\Controllers\PesertaDidikBerhentiController;
use App\Http\Controllers\PesertaDidikKeseluruhanController;
use App\Http\Controllers\PesertaDidikKeseluruhanImportController;
use App\Http\Controllers\AlumniBekerjaController;
use App\Http\Controllers\AlumniBekerjaImportController;
use App\Http\Controllers\AlumniBekerjaExcelImportController;
use App\Http\Controllers\SuperAdmin\AuthController as SuperAdminAuthController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\StatistikController as SuperAdminStatistikController;

// Super Admin Routes
Route::prefix('super-admin')->name('super-admin.')->group(function () {
    Route::middleware('guest:super_admin')->group(function () {
        Route::get('/login', [SuperAdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [SuperAdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['super_admin'])->group(function () {
        Route::post('/logout', [SuperAdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/statistik/alumni/{npsn}', [SuperAdminStatistikController::class, 'alumni'])->name('statistik.alumni');
    });
});

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm']);
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('guru-magang', GuruMagangIndustriController::class)->except(['show']);
    Route::resource('guru-tamu', GuruTamuController::class)->except(['show']);
    Route::get('data-industri/import', [DataIndustriImportController::class, 'showForm'])->name('data-industri.import.form');
    Route::post('data-industri/import/preview', [DataIndustriImportController::class, 'preview'])->name('data-industri.import.preview');
    Route::post('data-industri/import/store', [DataIndustriImportController::class, 'store'])->name('data-industri.import.store');
    Route::resource('data-industri', DataIndustriController::class)->except(['show']);
    Route::get('peserta-pkl/import', [PesertaDidikPklImportController::class, 'showForm'])->name('peserta-pkl.import.form');
    Route::post('peserta-pkl/import/preview', [PesertaDidikPklImportController::class, 'preview'])->name('peserta-pkl.import.preview');
    Route::post('peserta-pkl/import/store', [PesertaDidikPklImportController::class, 'store'])->name('peserta-pkl.import.store');
    Route::resource('peserta-pkl', PesertaDidikPklController::class)->except(['show']);

    Route::get('peserta-aktif/import-excel', [PesertaDidikAktifExcelImportController::class, 'showForm'])->name('peserta-aktif.import-excel.form');
    Route::post('peserta-aktif/import-excel/preview', [PesertaDidikAktifExcelImportController::class, 'preview'])->name('peserta-aktif.import-excel.preview');
    Route::post('peserta-aktif/import-excel/store', [PesertaDidikAktifExcelImportController::class, 'store'])->name('peserta-aktif.import-excel.store');
    Route::resource('peserta-aktif', PesertaDidikAktifController::class)->only(['index', 'destroy']);

    Route::resource('peserta-mengulang', PesertaDidikMengulangController::class)->except(['show']);

    Route::resource('peserta-berhenti', PesertaDidikBerhentiController::class)->except(['show']);

    Route::get('peserta-keseluruhan/import', [PesertaDidikKeseluruhanImportController::class, 'showForm'])->name('peserta-keseluruhan.import.form');
    Route::post('peserta-keseluruhan/import/preview', [PesertaDidikKeseluruhanImportController::class, 'preview'])->name('peserta-keseluruhan.import.preview');
    Route::post('peserta-keseluruhan/import/store', [PesertaDidikKeseluruhanImportController::class, 'store'])->name('peserta-keseluruhan.import.store');
    Route::resource('peserta-keseluruhan', PesertaDidikKeseluruhanController::class)->only(['index', 'destroy']);

    Route::get('alumni-bekerja/import', [AlumniBekerjaImportController::class, 'showForm'])->name('alumni-bekerja.import.form');
    Route::post('alumni-bekerja/import/preview', [AlumniBekerjaImportController::class, 'preview'])->name('alumni-bekerja.import.preview');
    Route::post('alumni-bekerja/import/store', [AlumniBekerjaImportController::class, 'store'])->name('alumni-bekerja.import.store');
    
    Route::get('alumni-bekerja/import-excel', [AlumniBekerjaExcelImportController::class, 'showForm'])->name('alumni-bekerja.import-excel.form');
    Route::post('alumni-bekerja/import-excel/preview', [AlumniBekerjaExcelImportController::class, 'preview'])->name('alumni-bekerja.import-excel.preview');
    Route::post('alumni-bekerja/import-excel/store', [AlumniBekerjaExcelImportController::class, 'store'])->name('alumni-bekerja.import-excel.store');
    
    Route::get('alumni-bekerja/export', [AlumniBekerjaController::class, 'export'])->name('alumni-bekerja.export');
    Route::get('alumni-bekerja/{alumni_bekerja}', [AlumniBekerjaController::class, 'show'])->name('alumni-bekerja.show');
    Route::get('alumni-bekerja/{alumni_bekerja}/edit', [AlumniBekerjaController::class, 'edit'])->name('alumni-bekerja.edit');
    Route::put('alumni-bekerja/{alumni_bekerja}', [AlumniBekerjaController::class, 'update'])->name('alumni-bekerja.update');
    Route::delete('alumni-bekerja/{alumni_bekerja}', [AlumniBekerjaController::class, 'destroy'])->name('alumni-bekerja.destroy');
    Route::get('alumni-bekerja', [AlumniBekerjaController::class, 'index'])->name('alumni-bekerja.index');
});
