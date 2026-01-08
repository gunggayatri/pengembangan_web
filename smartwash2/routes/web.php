<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProfileController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [WelcomeController::class, 'index']);

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // ======================
    // CATEGORIES (LENGKAP)
    // ======================
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('admin.categories.index');

    Route::get('/categories/create', [CategoryController::class, 'create'])
        ->name('admin.categories.create');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('admin.categories.store');

    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
        ->name('admin.categories.edit');

    Route::put('/categories/{id}', [CategoryController::class, 'update'])
        ->name('admin.categories.update');

    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
        ->name('admin.categories.destroy');

    // ======================
    // ORDERS (LENGKAP)
    // ======================
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('admin.orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])
        ->name('admin.orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('admin.orders.store');

    Route::get('/orders/{id}/status/{status}', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.status');

    // ======================
    // PROFILE WEBSITE
    // ======================
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('admin.profile');

    Route::post('/profile/update', [ProfileController::class, 'update'])
        ->name('admin.profile.update');

    Route::post('/profile/wa', [ProfileController::class, 'sendWa'])
        ->name('admin.profile.wa');
        
    Route::post('/profile/register', [ProfileController::class, 'register'])
        ->name('admin.profile.register');

});
