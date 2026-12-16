<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FashionController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman Frontend Publik (Tanpa Login)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Backend CRUD Data Koleksi Fashion (Wajib Login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/fashion/export-pdf', [FashionController::class, 'exportPdf'])->name('fashion.exportPdf');
    Route::resource('fashion', FashionController::class);
});
