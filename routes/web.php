<?php

use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
| Sebelas halaman publik sesuai PRD. Pada tahap frontend, seluruh data
| berasal dari App\Support\PublicShowcaseData (konten dummy statis).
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
