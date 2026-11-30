<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Publik (pengunjung tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'catalog'])->name('catalog');
Route::get('/gim/{game}', [HomeController::class, 'show'])->name('games.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Pengguna login: kirim laporan
Route::middleware('auth')->group(function () {
    Route::get('/laporan/kirim', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan/kirim', [ReportController::class, 'store'])->name('reports.store');
});

// Khusus Admin
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.games.index'))->name('dashboard');
    Route::resource('games', AdminGameController::class)->except('show');
    Route::delete('screenshots/{screenshot}', [AdminGameController::class, 'destroyScreenshot'])->name('screenshots.destroy');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::patch('reports/{report}', [ReportController::class, 'update'])->name('reports.update');
});
