<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\KaderController;
use App\Http\Controllers\Admin\LetterController;
use App\Http\Controllers\Admin\LetterGeneratorController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StructureController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Guest)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');
Route::get('/struktur', [PublicController::class, 'struktur'])->name('struktur');
Route::get('/berita', [PublicController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow'])->name('berita.show');
Route::get('/agenda', [PublicController::class, 'agenda'])->name('agenda.index');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');

// Autentikasi Administrator
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Panel Administrator (Terproteksi)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('kaders', KaderController::class);
        Route::resource('structures', StructureController::class)->except(['show']);

        Route::get('letters/{letter}/download', [LetterController::class, 'download'])->name('letters.download');
        Route::resource('letters', LetterController::class)->except(['show']);

        Route::get('letter-generator/{letterGenerator}/pdf', [LetterGeneratorController::class, 'pdf'])->name('letter-generator.pdf');
        Route::resource('letter-generator', LetterGeneratorController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy'])
            ->parameters(['letter-generator' => 'letterGenerator']);

        Route::get('finances/report', [FinanceController::class, 'report'])->name('finances.report');
        Route::get('finances/report/pdf', [FinanceController::class, 'exportPdf'])->name('finances.pdf');
        Route::resource('finances', FinanceController::class)->except(['show']);

        Route::resource('news', NewsController::class)->except(['show']);
        Route::resource('events', EventController::class)->except(['show']);

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });
