<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return redirect()->route('management.dashboard');
});

Route::get('/analytics', function () {
    return redirect()->route('management.analytics');
});
