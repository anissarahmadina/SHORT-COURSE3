<?php

use App\Http\Controllers\Frontend\MaterialAccessController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// Frontend
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/materi', [MaterialAccessController::class, 'index'])->name('materials.index');
Route::get('/materi/{material}/password', [MaterialAccessController::class, 'password'])->name('materials.password');
Route::post('/materi/{material}/password', [MaterialAccessController::class, 'verify'])->middleware('throttle:10,1')->name('materials.verify');
Route::get('/materi/{material}/file', [MaterialAccessController::class, 'file'])->name('materials.file');
Route::get('/materi/{material}', [MaterialAccessController::class, 'show'])->name('materials.show');

// Auth (login/logout admin)
require __DIR__.'/auth.php';

// Admin (harus login sebagai admin)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except('show');

    Route::get('materials/{material}/preview', [MaterialController::class, 'preview'])->name('materials.preview');
    Route::get('materials/{material}/file', [MaterialController::class, 'file'])->name('materials.file');
    Route::resource('materials', MaterialController::class)->except('show');
});