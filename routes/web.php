<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\LegalArticleController;
use App\Http\Controllers\Admin\LegalServiceController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
| Sebelas halaman publik sesuai PRD. Data dibaca dari database melalui
| App\Support\PublicShowcaseData; hanya konten terbit/aktif yang tampil.
*/

Route::controller(PublicPageController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profil');

    Route::get('/berita', 'newsIndex')->name('berita.index');
    Route::get('/berita/{slug}', 'newsShow')->name('berita.show');

    Route::get('/program-studi', 'programIndex')->name('program-studi.index');
    Route::get('/program-studi/{slug}', 'programShow')->name('program-studi.show');

    Route::get('/fasilitas', 'facilities')->name('fasilitas');

    Route::get('/layanan-bantuan-hukum', 'legalServiceIndex')->name('layanan-bantuan-hukum.index');
    Route::get('/layanan-bantuan-hukum/{slug}', 'legalServiceShow')->name('layanan-bantuan-hukum.show');

    Route::get('/artikel-hukum', 'articleIndex')->name('artikel-hukum.index');
    Route::get('/artikel-hukum/{slug}', 'articleShow')->name('artikel-hukum.show');
});

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
| Tidak ada registrasi publik. Tamu yang mengakses admin diarahkan ke login.
*/

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->middleware('throttle:20,1')->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Modul konten yang dapat dikelola Admin dan Editor.
        Route::middleware('role:admin,editor')->group(function (): void {
            Route::resource('news', NewsController::class)->except(['show']);
            Route::resource('announcements', AnnouncementController::class)->except(['show']);
            Route::resource('legal-articles', LegalArticleController::class)
                ->parameters(['legal-articles' => 'legalArticle'])
                ->except(['show']);
        });

        // Modul khusus Admin; Editor mendapat HTTP 403 dari middleware role.
        Route::middleware('role:admin')->group(function (): void {
            Route::resource('study-programs', StudyProgramController::class)
                ->parameters(['study-programs' => 'program'])
                ->except(['show']);
            Route::resource('facilities', FacilityController::class)->except(['show']);
            Route::resource('legal-services', LegalServiceController::class)
                ->parameters(['legal-services' => 'legalService'])
                ->except(['show']);
            Route::resource('users', UserController::class)->except(['show']);
            Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        });
    });
});
