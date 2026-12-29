<?php

use App\Http\Controllers\Admin\AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminFacilityController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminSiteSettingController;
use App\Http\Controllers\Admin\AdminStudyProgramController;
use App\Http\Controllers\Admin\AdminTeachingMaterialController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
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
Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('media.show');

Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.attempt');
Route::post('/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminTeachingMaterialController::class, 'dashboard'])->name('dashboard');

    Route::get('/perangkat-ajar', [AdminTeachingMaterialController::class, 'index'])->name('materials.index');
    Route::get('/perangkat-ajar/tambah', [AdminTeachingMaterialController::class, 'create'])->name('materials.create');
    Route::post('/perangkat-ajar', [AdminTeachingMaterialController::class, 'store'])->name('materials.store');
    Route::get('/perangkat-ajar/{material}/ubah', [AdminTeachingMaterialController::class, 'edit'])->name('materials.edit');
    Route::put('/perangkat-ajar/{material}', [AdminTeachingMaterialController::class, 'update'])->name('materials.update');
    Route::delete('/perangkat-ajar/{material}', [AdminTeachingMaterialController::class, 'destroy'])->name('materials.destroy');

    Route::get('/berita', [AdminNewsController::class, 'index'])->name('news.index');
    Route::get('/berita/tambah', [AdminNewsController::class, 'create'])->name('news.create');
    Route::post('/berita', [AdminNewsController::class, 'store'])->name('news.store');
    Route::get('/berita/{news}/ubah', [AdminNewsController::class, 'edit'])->name('news.edit');
    Route::put('/berita/{news}', [AdminNewsController::class, 'update'])->name('news.update');
    Route::delete('/berita/{news}', [AdminNewsController::class, 'destroy'])->name('news.destroy');

    Route::get('/pengumuman', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/pengumuman/tambah', [AdminAnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/pengumuman', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/pengumuman/{announcement}/ubah', [AdminAnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/program-studi', [AdminStudyProgramController::class, 'index'])->name('study-programs.index');
    Route::get('/program-studi/tambah', [AdminStudyProgramController::class, 'create'])->name('study-programs.create');
    Route::post('/program-studi', [AdminStudyProgramController::class, 'store'])->name('study-programs.store');
    Route::get('/program-studi/{study_program}/ubah', [AdminStudyProgramController::class, 'edit'])->name('study-programs.edit');
    Route::put('/program-studi/{study_program}', [AdminStudyProgramController::class, 'update'])->name('study-programs.update');
    Route::delete('/program-studi/{study_program}', [AdminStudyProgramController::class, 'destroy'])->name('study-programs.destroy');

    Route::get('/fasilitas', [AdminFacilityController::class, 'index'])->name('facilities.index');
    Route::get('/fasilitas/tambah', [AdminFacilityController::class, 'create'])->name('facilities.create');
    Route::post('/fasilitas', [AdminFacilityController::class, 'store'])->name('facilities.store');
    Route::get('/fasilitas/{facility}/ubah', [AdminFacilityController::class, 'edit'])->name('facilities.edit');
    Route::put('/fasilitas/{facility}', [AdminFacilityController::class, 'update'])->name('facilities.update');
    Route::delete('/fasilitas/{facility}', [AdminFacilityController::class, 'destroy'])->name('facilities.destroy');

    Route::get('/pengaturan', [AdminSiteSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [AdminSiteSettingController::class, 'update'])->name('settings.update');
});
