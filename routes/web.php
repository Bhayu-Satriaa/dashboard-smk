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
use App\Http\Controllers\PesertaDidikAktifImportController;
use App\Http\Controllers\PesertaDidikMengulangController;
use App\Http\Controllers\PesertaDidikMengulangImportController;
use App\Http\Controllers\PesertaDidikBerhentiController;
use App\Http\Controllers\PesertaDidikBerhentiImportController;
use App\Http\Controllers\PesertaDidikKeseluruhanController;
use App\Http\Controllers\PesertaDidikKeseluruhanImportController;
use App\Http\Controllers\AlumniBekerjaController;
use App\Http\Controllers\AlumniBekerjaImportController;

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

    Route::get('peserta-aktif/import', [PesertaDidikAktifImportController::class, 'showForm'])->name('peserta-aktif.import.form');
    Route::post('peserta-aktif/import/preview', [PesertaDidikAktifImportController::class, 'preview'])->name('peserta-aktif.import.preview');
    Route::post('peserta-aktif/import/store', [PesertaDidikAktifImportController::class, 'store'])->name('peserta-aktif.import.store');
    Route::resource('peserta-aktif', PesertaDidikAktifController::class)->only(['index', 'destroy']);

    Route::get('peserta-mengulang/import', [PesertaDidikMengulangImportController::class, 'showForm'])->name('peserta-mengulang.import.form');
    Route::post('peserta-mengulang/import/preview', [PesertaDidikMengulangImportController::class, 'preview'])->name('peserta-mengulang.import.preview');
    Route::post('peserta-mengulang/import/store', [PesertaDidikMengulangImportController::class, 'store'])->name('peserta-mengulang.import.store');
    Route::resource('peserta-mengulang', PesertaDidikMengulangController::class)->only(['index', 'destroy']);

    Route::get('peserta-berhenti/import', [PesertaDidikBerhentiImportController::class, 'showForm'])->name('peserta-berhenti.import.form');
    Route::post('peserta-berhenti/import/preview', [PesertaDidikBerhentiImportController::class, 'preview'])->name('peserta-berhenti.import.preview');
    Route::post('peserta-berhenti/import/store', [PesertaDidikBerhentiImportController::class, 'store'])->name('peserta-berhenti.import.store');
    Route::resource('peserta-berhenti', PesertaDidikBerhentiController::class)->only(['index', 'destroy']);

    Route::get('peserta-keseluruhan/import', [PesertaDidikKeseluruhanImportController::class, 'showForm'])->name('peserta-keseluruhan.import.form');
    Route::post('peserta-keseluruhan/import/preview', [PesertaDidikKeseluruhanImportController::class, 'preview'])->name('peserta-keseluruhan.import.preview');
    Route::post('peserta-keseluruhan/import/store', [PesertaDidikKeseluruhanImportController::class, 'store'])->name('peserta-keseluruhan.import.store');
    Route::resource('peserta-keseluruhan', PesertaDidikKeseluruhanController::class)->only(['index', 'destroy']);

    Route::get('alumni-bekerja/import', [AlumniBekerjaImportController::class, 'showForm'])->name('alumni-bekerja.import.form');
    Route::post('alumni-bekerja/import/preview', [AlumniBekerjaImportController::class, 'preview'])->name('alumni-bekerja.import.preview');
    Route::post('alumni-bekerja/import/store', [AlumniBekerjaImportController::class, 'store'])->name('alumni-bekerja.import.store');
    Route::resource('alumni-bekerja', AlumniBekerjaController::class)->only(['index', 'destroy']);
});
