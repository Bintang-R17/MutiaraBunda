<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\Administrasi\ObatController;
use App\Http\Controllers\Administrasi\PasienController;
use App\Http\Controllers\Administrasi\PemeriksaanController;
use App\Http\Controllers\Administrasi\ImmunizationController;
use App\Http\Controllers\Administrasi\BabyController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\Management\DashboardController;
use App\Http\Controllers\Management\AnalyticsController;
use App\Http\Controllers\Admin\Marketing\AboutSectionController;
use App\Http\Controllers\Admin\Marketing\FacilityController;
use App\Http\Controllers\Admin\Marketing\ContactSectionController;
use App\Http\Controllers\Admin\Marketing\HeroSectionController;
use App\Http\Controllers\Admin\Marketing\ServiceController;
use App\Http\Controllers\Admin\Marketing\SiteSettingController;

/*
|--------------------------------------------------------------------------
| Web Routes - Mutiara Bunda Clinic
|--------------------------------------------------------------------------
| Route Structure:
| - /                  → Landing Page (Public)
| - /administrasi      → Receptionist Area (Staff)
| - /management        → Admin/Management Area (Owner)
|--------------------------------------------------------------------------
*/

// ============================================
// PUBLIC ROUTES - LANDING PAGE
// ============================================
Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::get('/about', [LandingPageController::class, 'about'])->name('about');
Route::get('/services', [LandingPageController::class, 'services'])->name('services');
Route::get('/contact', [LandingPageController::class, 'contact'])->name('contact');

// ============================================
// RECEPTIONIST AREA - /administrasi
// ============================================
Route::prefix('administrasi')->name('administrasi.')->group(function () {
    
    // Dashboard Receptionist
    Route::get('/', function () {
        return redirect()->route('administrasi.pemeriksaan.index');
    })->name('index');

    // Pasien Management
    Route::resource('pasien', PasienController::class);
    Route::post('pasien/{pasien}/print-history', [PasienController::class, 'printHistory'])
        ->name('pasien.printHistory');

    // Obat Management
    Route::resource('obat', ObatController::class);

    // Bayi Management
    Route::resource('bayi', BabyController::class);

    // Pemeriksaan Management
    Route::resource('pemeriksaan', PemeriksaanController::class);
    Route::get('pemeriksaan/{pemeriksaan}/print', [PemeriksaanController::class, 'print'])
        ->name('pemeriksaan.print');

    // Imunisasi Management
    Route::resource('imunisasi', ImmunizationController::class);
    Route::get('imunisasi/{imunisasi}/proses', [ImmunizationController::class, 'proses'])
        ->name('imunisasi.proses');
    Route::put('imunisasi/{imunisasi}/proses', [ImmunizationController::class, 'updateProses'])
        ->name('imunisasi.updateProses');

    // AJAX Routes
    Route::get('ajax/pasien-search', [PasienController::class, 'searchAjax'])
        ->name('ajax.pasien-search');
    Route::get('ajax/bayi-search', [BabyController::class, 'searchAjax'])
        ->name('ajax.bayi-search');
});

// ============================================
// ADMIN/MANAGEMENT AREA - /management
// ============================================
Route::prefix('management')->name('management.')->group(function () {
    
    // Dashboard Management
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    // Marketing - About Section Management
    Route::prefix('marketing')->group(function () {
        // About Section
        Route::prefix('about')->name('about.')->group(function () {
            Route::get('/', [AboutSectionController::class, 'index'])->name('index');
            Route::get('/create', [AboutSectionController::class, 'create'])->name('create');
            Route::post('/', [AboutSectionController::class, 'store'])->name('store');
            Route::get('/{about}', [AboutSectionController::class, 'show'])->name('show');
            Route::get('/{about}/edit', [AboutSectionController::class, 'edit'])->name('edit');
            Route::put('/{about}', [AboutSectionController::class, 'update'])->name('update');
            Route::delete('/{about}', [AboutSectionController::class, 'destroy'])->name('destroy');
            Route::patch('/{about}/toggle-active', [AboutSectionController::class, 'toggleActive'])->name('toggle-active');
        });

        // Facilities
        Route::prefix('facilities')->name('facilities.')->group(function () {
            Route::get('/', [FacilityController::class, 'index'])->name('index');
            Route::get('/create', [FacilityController::class, 'create'])->name('create');
            Route::post('/', [FacilityController::class, 'store'])->name('store');
            Route::get('/{facility}', [FacilityController::class, 'show'])->name('show');
            Route::get('/{facility}/edit', [FacilityController::class, 'edit'])->name('edit');
            Route::put('/{facility}', [FacilityController::class, 'update'])->name('update');
            Route::delete('/{facility}', [FacilityController::class, 'destroy'])->name('destroy');
            Route::patch('/{facility}/toggle-active', [FacilityController::class, 'toggleActive'])->name('toggle-active');
        });

        // Contact Section
        Route::prefix('contact')->name('contact.')->group(function () {
            Route::get('/', [ContactSectionController::class, 'index'])->name('index');
            Route::get('/create', [ContactSectionController::class, 'create'])->name('create');
            Route::post('/', [ContactSectionController::class, 'store'])->name('store');
            Route::get('/{contact}', [ContactSectionController::class, 'show'])->name('show');
            Route::get('/{contact}/edit', [ContactSectionController::class, 'edit'])->name('edit');
            Route::put('/{contact}', [ContactSectionController::class, 'update'])->name('update');
            Route::delete('/{contact}', [ContactSectionController::class, 'destroy'])->name('destroy');
            Route::patch('/{contact}/toggle-active', [ContactSectionController::class, 'toggleActive'])->name('toggle-active');
        });

        // Hero Section
        Route::prefix('hero')->name('hero.')->group(function () {
            Route::get('/', [HeroSectionController::class, 'index'])->name('index');
            Route::get('/create', [HeroSectionController::class, 'create'])->name('create');
            Route::post('/', [HeroSectionController::class, 'store'])->name('store');
            Route::get('/{hero}', [HeroSectionController::class, 'show'])->name('show');
            Route::get('/{hero}/edit', [HeroSectionController::class, 'edit'])->name('edit');
            Route::put('/{hero}', [HeroSectionController::class, 'update'])->name('update');
            Route::delete('/{hero}', [HeroSectionController::class, 'destroy'])->name('destroy');
            Route::patch('/{hero}/toggle-active', [HeroSectionController::class, 'toggleActive'])->name('toggle-active');
        });

        // Services
        Route::prefix('services')->name('services.')->group(function () {
            Route::get('/', [ServiceController::class, 'index'])->name('index');
            Route::get('/create', [ServiceController::class, 'create'])->name('create');
            Route::post('/', [ServiceController::class, 'store'])->name('store');
            Route::get('/{service}', [ServiceController::class, 'show'])->name('show');
            Route::get('/{service}/edit', [ServiceController::class, 'edit'])->name('edit');
            Route::put('/{service}', [ServiceController::class, 'update'])->name('update');
            Route::delete('/{service}', [ServiceController::class, 'destroy'])->name('destroy');
            Route::patch('/{service}/toggle-active', [ServiceController::class, 'toggleActive'])->name('toggle-active');
        });

        // Site Settings
        Route::prefix('site-settings')->name('site-settings.')->group(function () {
            Route::get('/', [SiteSettingController::class, 'index'])->name('index');
            Route::get('/create', [SiteSettingController::class, 'create'])->name('create');
            Route::post('/', [SiteSettingController::class, 'store'])->name('store');
            Route::get('/{siteSetting}', [SiteSettingController::class, 'show'])->name('show');
            Route::get('/{siteSetting}/edit', [SiteSettingController::class, 'edit'])->name('edit');
            Route::put('/{siteSetting}', [SiteSettingController::class, 'update'])->name('update');
            Route::delete('/{siteSetting}', [SiteSettingController::class, 'destroy'])->name('destroy');
            Route::patch('/{siteSetting}/toggle-active', [SiteSettingController::class, 'toggleActive'])->name('toggle-active');
        });
    });

    // Reports (future feature)
    // Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    
    // Settings (future feature)
    // Route::get('/settings', [SettingController::class, 'index'])->name('settings');
});

// ============================================
// BACKWARD COMPATIBILITY (Temporary)
// ============================================
// Redirect old routes to new structure
Route::get('/dashboard', function () {
    return redirect()->route('management.dashboard');
});

Route::get('/analytics', function () {
    return redirect()->route('management.analytics');
});

