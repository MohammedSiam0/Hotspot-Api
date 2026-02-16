<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\PrintSettingController;
use App\Http\Controllers\ApiKeyController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUsersController;
use App\Http\Controllers\Admin\AdminServicesController;
use App\Http\Controllers\Auth\LoginController;
// Middleware
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsUser;

// ===================================
// Default
// ===================================
// عرض صفحة تسجيل الدخول
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');

// معالجة تسجيل الدخول
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

// تسجيل الخروج
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Authentication
require __DIR__.'/auth.php';

// ===================================
// Admin Routes
// ===================================
Route::prefix('admin')
    ->middleware(['auth', IsAdmin::class])
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Users Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [AdminUsersController::class, 'index'])->name('index');
            Route::get('/create', [AdminUsersController::class, 'create'])->name('create');
            Route::post('/', [AdminUsersController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AdminUsersController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AdminUsersController::class, 'update'])->name('update');
            Route::put('/{id}/toggle', [AdminUsersController::class, 'toggleStatus'])->name('toggle');
            Route::delete('/{id}', [AdminUsersController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/assign-service', [AdminUsersController::class, 'assignService'])->name('assign-service');
        });

        // Services Management
        Route::prefix('services')->name('services.')->group(function () {
            Route::get('/', [AdminServicesController::class, 'index'])->name('index');
            Route::get('/create', [AdminServicesController::class, 'create'])->name('create');
            Route::post('/', [AdminServicesController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AdminServicesController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AdminServicesController::class, 'update'])->name('update');
            Route::put('/{id}/toggle', [AdminServicesController::class, 'toggleStatus'])->name('toggle');
            Route::delete('/{id}', [AdminServicesController::class, 'destroy'])->name('destroy');
        });
});

// ===================================
// User Routes
// ===================================
Route::middleware(['auth', IsUser::class])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Batches
        Route::prefix('batches')->name('batches.')->group(function () {
            Route::get('/', [BatchController::class, 'index'])->name('index');
            Route::get('/create', [BatchController::class, 'create'])->name('create');
            Route::post('/', [BatchController::class, 'store'])->name('store');
            Route::get('/{id}', [BatchController::class, 'show'])->name('show');
            Route::get('/{id}/print', [BatchController::class, 'print'])->name('print');
            Route::delete('/{id}', [BatchController::class, 'destroy'])->name('destroy');
        });

        // Print Settings
        Route::prefix('settings/print')->name('settings.print.')->group(function () {
            Route::get('/', [PrintSettingController::class, 'index'])->name('index');
            Route::post('/front-background', [PrintSettingController::class, 'uploadFrontBackground'])->name('upload-front-background');
            Route::post('/back-background', [PrintSettingController::class, 'uploadBackBackground'])->name('upload-back-background');
            Route::put('/', [PrintSettingController::class, 'update'])->name('update');
            Route::post('/grid', [PrintSettingController::class, 'selectGrid'])->name('select-grid');
        });

        // API Keys
        Route::prefix('api-keys')->name('api-keys.')->group(function () {
            Route::get('/', [ApiKeyController::class, 'index'])->name('index');
            Route::post('/', [ApiKeyController::class, 'store'])->name('store');
            Route::put('/{id}/toggle', [ApiKeyController::class, 'toggle'])->name('toggle');
            Route::delete('/{id}', [ApiKeyController::class, 'destroy'])->name('destroy');
        });
});
