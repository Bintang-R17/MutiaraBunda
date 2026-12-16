<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Management\DashboardController;
use App\Http\Controllers\Admin\Marketing\AboutSectionController;
use App\Http\Controllers\Admin\Marketing\FacilityController;
use App\Http\Controllers\Admin\Marketing\ContactSectionController;
use App\Http\Controllers\Admin\Marketing\HeroSectionController;
use App\Http\Controllers\Admin\Marketing\ServiceController;
use App\Http\Controllers\Admin\Marketing\SiteSettingController;
use App\Http\Controllers\Admin\Marketing\TeamController;
use App\Http\Controllers\Admin\Marketing\DoctorVisitController;
use App\Http\Controllers\Admin\Marketing\TreatmentController;
use App\Http\Controllers\Admin\Marketing\FaqController;
use App\Http\Controllers\Admin\Marketing\GalleryPostController;

Route::prefix('management')->name('management.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('marketing')->group(function () {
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

        Route::prefix('doctor-visits')->name('doctor-visits.')->group(function () {
            Route::get('/', [DoctorVisitController::class, 'index'])->name('index');
            Route::get('/create', [DoctorVisitController::class, 'create'])->name('create');
            Route::post('/', [DoctorVisitController::class, 'store'])->name('store');
            Route::get('/{doctorVisit}/edit', [DoctorVisitController::class, 'edit'])->name('edit');
            Route::put('/{doctorVisit}', [DoctorVisitController::class, 'update'])->name('update');
            Route::delete('/{doctorVisit}', [DoctorVisitController::class, 'destroy'])->name('destroy');
            Route::patch('/{doctorVisit}/toggle-active', [DoctorVisitController::class, 'toggleActive'])->name('toggle-active');
        });

        Route::prefix('treatments')->name('treatments.')->group(function () {
            Route::get('/', [TreatmentController::class, 'index'])->name('index');
            Route::get('/create', [TreatmentController::class, 'create'])->name('create');
            Route::post('/', [TreatmentController::class, 'store'])->name('store');
            Route::get('/{treatment}/edit', [TreatmentController::class, 'edit'])->name('edit');
            Route::put('/{treatment}', [TreatmentController::class, 'update'])->name('update');
            Route::delete('/{treatment}', [TreatmentController::class, 'destroy'])->name('destroy');
            Route::patch('/{treatment}/toggle-active', [TreatmentController::class, 'toggleActive'])->name('toggle-active');
        });

        Route::prefix('faqs')->name('faqs.')->group(function () {
            Route::get('/', [FaqController::class, 'index'])->name('index');
            Route::get('/create', [FaqController::class, 'create'])->name('create');
            Route::post('/', [FaqController::class, 'store'])->name('store');
            Route::get('/{faq}/edit', [FaqController::class, 'edit'])->name('edit');
            Route::put('/{faq}', [FaqController::class, 'update'])->name('update');
            Route::delete('/{faq}', [FaqController::class, 'destroy'])->name('destroy');
            Route::patch('/{faq}/toggle-active', [FaqController::class, 'toggleActive'])->name('toggle-active');
        });

        Route::prefix('gallery')->name('gallery.')->group(function () {
            Route::get('/', [GalleryPostController::class, 'index'])->name('index');
            Route::get('/create', [GalleryPostController::class, 'create'])->name('create');
            Route::post('/', [GalleryPostController::class, 'store'])->name('store');
            Route::get('/{gallery}/edit', [GalleryPostController::class, 'edit'])->name('edit');
            Route::put('/{gallery}', [GalleryPostController::class, 'update'])->name('update');
            Route::delete('/{gallery}', [GalleryPostController::class, 'destroy'])->name('destroy');
            Route::patch('/{gallery}/toggle-active', [GalleryPostController::class, 'toggleActive'])->name('toggle-active');
        });

        Route::prefix('team')->name('marketing.team.')->group(function () {
            Route::get('/', [TeamController::class, 'index'])->name('index');
            Route::get('/create', [TeamController::class, 'create'])->name('create');
            Route::post('/', [TeamController::class, 'store'])->name('store');
            Route::get('/{team}', [TeamController::class, 'show'])->name('show');
            Route::get('/{team}/edit', [TeamController::class, 'edit'])->name('edit');
            Route::put('/{team}', [TeamController::class, 'update'])->name('update');
            Route::delete('/{team}', [TeamController::class, 'destroy'])->name('destroy');
        });
    });

    // Simple user management for admin: list and change roles
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Management\UserController::class, 'index'])->name('index');
        Route::get('/{user}/edit', [\App\Http\Controllers\Management\UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [\App\Http\Controllers\Management\UserController::class, 'update'])->name('update');
    });
});
