<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DapodikModuleController;
use App\Http\Controllers\PenelusuranLulusanController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\RiwayatUploadController;
use App\Http\Controllers\GuruMagangIndustriController;
use App\Http\Controllers\GuruTamuController;
use App\Http\Controllers\DataIndustriController;
use App\Http\Controllers\DataIndustriImportController;
use App\Http\Controllers\PesertaDidikPklController;
use App\Http\Controllers\PesertaDidikPklImportController;
use App\Http\Controllers\PesertaDidikPklDapodikImportController;
use App\Http\Controllers\DataIndustriDapodikImportController;
use App\Http\Controllers\PesertaDidikAktifController;
use App\Http\Controllers\PesertaDidikAktifImportController;
use App\Http\Controllers\PesertaDidikAktifExcelImportController;
use App\Http\Controllers\PesertaDidikMengulangController;
use App\Http\Controllers\PesertaDidikMengulangImportController;
use App\Http\Controllers\PesertaDidikBerhentiController;
use App\Http\Controllers\PesertaDidikBerhentiImportController;
use App\Http\Controllers\PesertaDidikMutasiController;
use App\Http\Controllers\PrestasiSiswaController;
use App\Http\Controllers\UnitProduksiTefaController;
use App\Http\Controllers\PesertaDidikKeseluruhanController;
use App\Http\Controllers\PesertaDidikKeseluruhanImportController;
use App\Http\Controllers\AlumniBekerjaController;
use App\Http\Controllers\AlumniBekerjaImportController;
use App\Http\Controllers\AlumniBekerjaExcelImportController;
use App\Http\Controllers\SuperAdmin\AuthController as SuperAdminAuthController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\StatistikController as SuperAdminStatistikController;
use App\Http\Controllers\SuperAdmin\WidgetController as SuperAdminWidgetController;

// Super Admin Routes
Route::prefix('super-admin')->name('super-admin.')->group(function () {
    Route::middleware('guest:super_admin')->group(function () {
        Route::get('/login', [SuperAdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [SuperAdminAuthController::class, 'login'])->middleware('throttle:login')->name('login.submit');
    });

    Route::middleware(['super_admin', 'role:super_admin,super_admin'])->group(function () {
        Route::post('/logout', [SuperAdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/statistik/alumni/{npsn}', [SuperAdminStatistikController::class, 'alumni'])->name('statistik.alumni');
        Route::get('/widget/{widget}', [SuperAdminWidgetController::class, 'index'])->name('widget.index');
        Route::get('/widget/{widget}/export', [SuperAdminWidgetController::class, 'export'])->name('widget.export');
        Route::get('/widget/{widget}/{npsn}', [SuperAdminWidgetController::class, 'sekolah'])->name('widget.sekolah');
        Route::get('/widget/{widget}/{npsn}/export', [SuperAdminWidgetController::class, 'exportSekolah'])->name('widget.sekolah.export');
    });
});

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login');
});

Route::middleware(['auth', 'active', 'permission:akses-operator'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/upload', [UploadController::class, 'index'])->name('upload.index');
    Route::get('/riwayat-upload', [RiwayatUploadController::class, 'index'])->name('riwayat-upload.index');
    Route::post('/riwayat-upload/{id}/toggle', [RiwayatUploadController::class, 'toggle'])->whereNumber('id')->name('riwayat-upload.toggle');
    Route::view('/panduan', 'panduan.index')->name('panduan.index');

    // Unggah dokumen MoU (disimpan terpisah dari data impor dapodik)
    Route::post('/mou-kerjasama/{id}/dokumen', [DapodikModuleController::class, 'unggahDokumenMou'])
        ->whereNumber('id')->name('mou.dokumen.upload');

    // Rekap penelusuran lulusan (format pendataan provinsi)
    Route::get('/penelusuran', [PenelusuranLulusanController::class, 'index'])->name('penelusuran.index');
    Route::post('/penelusuran/hitung', [PenelusuranLulusanController::class, 'hitungDariResponden'])->name('penelusuran.hitung');

    // Impor file dapodik: satu file berisi banyak sheet
    Route::get('/import/{kind}', [DapodikModuleController::class, 'importForm'])->name('dapodik.import.form');
    Route::post('/import/{kind}', [DapodikModuleController::class, 'importPreview'])->name('dapodik.import.preview');
    Route::post('/import/{kind}/store', [DapodikModuleController::class, 'importStore'])->name('dapodik.import.store');

    Route::resource('guru-magang', GuruMagangIndustriController::class)->except(['show']);
    Route::resource('guru-tamu', GuruTamuController::class)->except(['show']);
    Route::get('data-industri/import', [DataIndustriImportController::class, 'showForm'])->name('data-industri.import.form');

    Route::get('data-industri/import-dapodik', [DataIndustriDapodikImportController::class, 'showForm'])->name('data-industri.import-dapodik.form');
    Route::post('data-industri/import-dapodik/preview', [DataIndustriDapodikImportController::class, 'preview'])->name('data-industri.import-dapodik.preview');
    Route::post('data-industri/import-dapodik/store', [DataIndustriDapodikImportController::class, 'store'])->name('data-industri.import-dapodik.store');
    Route::post('data-industri/import/preview', [DataIndustriImportController::class, 'preview'])->name('data-industri.import.preview');
    Route::post('data-industri/import/store', [DataIndustriImportController::class, 'store'])->name('data-industri.import.store');
    Route::resource('data-industri', DataIndustriController::class)->except(['show']);
    Route::get('peserta-pkl/import', [PesertaDidikPklImportController::class, 'showForm'])->name('peserta-pkl.import.form');
    Route::post('peserta-pkl/import/preview', [PesertaDidikPklImportController::class, 'preview'])->name('peserta-pkl.import.preview');
    Route::post('peserta-pkl/import/store', [PesertaDidikPklImportController::class, 'store'])->name('peserta-pkl.import.store');

    Route::get('peserta-pkl/import-dapodik', [PesertaDidikPklDapodikImportController::class, 'showForm'])->name('peserta-pkl.import-dapodik.form');
    Route::post('peserta-pkl/import-dapodik/preview', [PesertaDidikPklDapodikImportController::class, 'preview'])->name('peserta-pkl.import-dapodik.preview');
    Route::post('peserta-pkl/import-dapodik/store', [PesertaDidikPklDapodikImportController::class, 'store'])->name('peserta-pkl.import-dapodik.store');
    Route::post('peserta-pkl/bulk-update', [PesertaDidikPklController::class, 'bulkUpdate'])->name('peserta-pkl.bulk-update');
    Route::resource('peserta-pkl', PesertaDidikPklController::class)->except(['show']);

    Route::get('peserta-aktif/import', [PesertaDidikAktifImportController::class, 'showForm'])->name('peserta-aktif.import.form');
    Route::post('peserta-aktif/import/preview', [PesertaDidikAktifImportController::class, 'preview'])->name('peserta-aktif.import.preview');
    Route::post('peserta-aktif/import/store', [PesertaDidikAktifImportController::class, 'store'])->name('peserta-aktif.import.store');

    Route::get('peserta-aktif/import-excel', [PesertaDidikAktifExcelImportController::class, 'showForm'])->name('peserta-aktif.import-excel.form');
    Route::post('peserta-aktif/import-excel/preview', [PesertaDidikAktifExcelImportController::class, 'preview'])->name('peserta-aktif.import-excel.preview');
    Route::post('peserta-aktif/import-excel/store', [PesertaDidikAktifExcelImportController::class, 'store'])->name('peserta-aktif.import-excel.store');
    Route::resource('peserta-aktif', PesertaDidikAktifController::class)->only(['index', 'show', 'destroy']);

    Route::resource('peserta-mengulang', PesertaDidikMengulangController::class)->except(['show']);

    Route::get('peserta-mengulang/import', [PesertaDidikMengulangImportController::class, 'showForm'])->name('peserta-mengulang.import.form');
    Route::post('peserta-mengulang/import/preview', [PesertaDidikMengulangImportController::class, 'preview'])->name('peserta-mengulang.import.preview');
    Route::post('peserta-mengulang/import/store', [PesertaDidikMengulangImportController::class, 'store'])->name('peserta-mengulang.import.store');

    Route::post('peserta-berhenti/import/preview', [PesertaDidikBerhentiImportController::class, 'preview'])->name('peserta-berhenti.import.preview');
    Route::post('peserta-berhenti/import/store', [PesertaDidikBerhentiImportController::class, 'store'])->name('peserta-berhenti.import.store');
    Route::get('peserta-berhenti/import', [PesertaDidikBerhentiImportController::class, 'showForm'])->name('peserta-berhenti.import.form');

    Route::resource('peserta-berhenti', PesertaDidikBerhentiController::class)->except(['show']);

    Route::resource('peserta-mutasi', PesertaDidikMutasiController::class)->except(['show']);
    Route::resource('unit-produksi', UnitProduksiTefaController::class)->except(['show']);

    Route::resource('prestasi', PrestasiSiswaController::class)->except(['show']);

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

    // Halaman generik sheet dapodik (daftar + detail). Ditaruh paling akhir agar
    // tidak menyerobot route lain yang lebih spesifik.
    Route::get('/{modul}', [DapodikModuleController::class, 'index'])
        ->whereIn('modul', DapodikModuleController::MODULES)
        ->name('dapodik.index');
    Route::get('/{modul}/{id}', [DapodikModuleController::class, 'show'])
        ->whereIn('modul', DapodikModuleController::MODULES)
        ->whereNumber('id')
        ->name('dapodik.show');
});
