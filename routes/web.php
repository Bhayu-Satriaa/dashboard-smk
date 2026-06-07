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
});
