<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminTeachingMaterialController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TeachingMaterialController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/repositori', [TeachingMaterialController::class, 'index'])->name('materials.index');
Route::get('/repositori/{slug}', [TeachingMaterialController::class, 'show'])->name('materials.show');
Route::get('/repositori/{slug}/unduh', [TeachingMaterialController::class, 'download'])->name('materials.download');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/pengumuman/{slug}', [NewsController::class, 'showAnnouncement'])->name('announcements.show');

Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.attempt');
Route::post('/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminTeachingMaterialController::class, 'index'])->name('dashboard');
    Route::get('/perangkat-ajar/tambah', [AdminTeachingMaterialController::class, 'create'])->name('materials.create');
    Route::post('/perangkat-ajar', [AdminTeachingMaterialController::class, 'store'])->name('materials.store');
    Route::get('/perangkat-ajar/{material}/ubah', [AdminTeachingMaterialController::class, 'edit'])->name('materials.edit');
    Route::put('/perangkat-ajar/{material}', [AdminTeachingMaterialController::class, 'update'])->name('materials.update');
    Route::delete('/perangkat-ajar/{material}', [AdminTeachingMaterialController::class, 'destroy'])->name('materials.destroy');
});
