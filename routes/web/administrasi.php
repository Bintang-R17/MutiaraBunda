<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Administrasi\ObatController;
use App\Http\Controllers\Administrasi\PasienController;
use App\Http\Controllers\Administrasi\PemeriksaanController;
use App\Http\Controllers\Administrasi\ImmunizationController;
use App\Http\Controllers\Administrasi\BabyController;
use App\Http\Controllers\Administrasi\LaporanController;

Route::prefix('administrasi')->name('administrasi.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('administrasi.pemeriksaan.index');
    })->name('index');

    Route::resource('pasien', PasienController::class)->except(['show', 'edit', 'update']);

    Route::middleware(['check.nik.access', 'throttle:nik.access'])->group(function () {
        Route::get('pasien/{pasien}', [PasienController::class, 'show'])->name('pasien.show');
        Route::get('pasien/{pasien}/riwayat', [PasienController::class, 'riwayat'])->name('pasien.riwayat');
        Route::get('pasien/{pasien}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
        Route::put('pasien/{pasien}', [PasienController::class, 'update'])->name('pasien.update');
        Route::post('pasien/{pasien}/print-history', [PasienController::class, 'printHistory'])
            ->name('pasien.printHistory');
    });

    Route::resource('obat', ObatController::class);
    Route::resource('bayi', BabyController::class)
        ->only(['index', 'show'])
        ->middleware('check.nik.access');

    Route::resource('pemeriksaan', PemeriksaanController::class);
    Route::get('pemeriksaan/{pemeriksaan}/print', [PemeriksaanController::class, 'print'])
        ->name('pemeriksaan.print');
    Route::get('pemeriksaan/{pemeriksaan}/pdf', [PemeriksaanController::class, 'printPdf'])
        ->name('pemeriksaan.pdf');
    Route::get('pemeriksaan/{pemeriksaan}/complete', [PemeriksaanController::class, 'completeForm'])
        ->name('pemeriksaan.complete');
    Route::put('pemeriksaan/{pemeriksaan}/complete', [PemeriksaanController::class, 'updateComplete'])
        ->name('pemeriksaan.updateComplete');

    Route::resource('imunisasi', ImmunizationController::class)->only(['index', 'show']);

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/pemeriksaan', [LaporanController::class, 'pemeriksaan'])
            ->name('pemeriksaan')
            ->middleware(['check.nik.access', 'throttle:nik.access']);
        Route::get('/pemeriksaan/export', [LaporanController::class, 'exportPemeriksaan'])
            ->name('pemeriksaan.export')
            ->middleware(['check.nik.access', 'throttle:nik.access']);
        Route::get('/keuangan', [LaporanController::class, 'keuangan'])->name('keuangan');
        Route::get('/keuangan/export', [LaporanController::class, 'exportKeuangan'])->name('keuangan.export');
        Route::get('/statistik', [LaporanController::class, 'statistik'])->name('statistik');
        Route::get('/obat', [LaporanController::class, 'obat'])->name('obat');
        Route::get('/pasien-aktif', [LaporanController::class, 'pasienAktif'])
            ->name('pasien-aktif')
            ->middleware(['check.nik.access', 'throttle:nik.access']);

        Route::get('/advanced', [LaporanController::class, 'advanced'])->name('advanced');
        Route::get('/advanced/export', [LaporanController::class, 'exportAdvanced'])->name('advanced.export');

        Route::get('/comprehensive', [LaporanController::class, 'comprehensive'])
            ->name('comprehensive')
            ->middleware(['check.nik.access', 'throttle:nik.access']);
        Route::get('/comprehensive/export', [LaporanController::class, 'exportComprehensive'])
            ->name('comprehensive.export')
            ->middleware(['check.nik.access', 'throttle:nik.access']);
    });

    Route::get('ajax/pasien-search', [PasienController::class, 'searchAjax'])
        ->name('ajax.pasien-search');
    Route::get('ajax/bayi-search', [BabyController::class, 'searchAjax'])
        ->name('ajax.bayi-search');
});
