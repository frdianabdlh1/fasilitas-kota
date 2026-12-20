<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;

// ===== Halaman publik =====

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/profil', [HomeController::class, 'profil'])
    ->name('profil');

// ===== Hanya untuk tamu (belum login) =====

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ===== Semua user yang sudah login =====

Route::middleware('auth')->group(function () {
    // Bab 12: dashboard dari database lewat DashboardController
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ===== Admin dan User: CRUD laporan + upload foto =====

Route::middleware(['auth', 'role:admin,user'])->group(function () {
    Route::resource('reports', ReportController::class);
});

// ===== Khusus Admin: kelola kategori =====

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('kategori', CategoryController::class);
    });