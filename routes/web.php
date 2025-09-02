<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PemeriksaanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function() {
    return view('dashboard');
});

Route::resource('pasien', PasienController::class);

Route::resource('obat', ObatController::class);

Route::resource('pemeriksaan', PemeriksaanController::class);
