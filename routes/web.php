<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TanamanController;
use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\DashboardController;

Route::get('/', [TanamanController::class, 'frontend'])->name('frontend');
Route::get('/detail/{id}', [TanamanController::class, 'detail'])
    ->name('tanaman.detail');
// Dashboard
Route::get('/dashboard',[DashboardController::class,'index'])
    ->middleware(['auth','verified'])
    ->name('dashboard');
Route::get('/detail/{id}', [TanamanController::class, 'detail'])
    ->name('tanaman.detail');
// Semua halaman CRUD Tanaman hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {

    Route::get('/tanaman/pdf', [TanamanController::class, 'pdf'])
        ->name('tanaman.pdf');

    Route::resource('tanaman', TanamanController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';