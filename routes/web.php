<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeachingMaterialController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/repositori', [TeachingMaterialController::class, 'index'])->name('materials.index');
Route::get('/repositori/{slug}', [TeachingMaterialController::class, 'show'])->name('materials.show');
Route::get('/repositori/{slug}/unduh', [TeachingMaterialController::class, 'download'])->name('materials.download');
