<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;

// Web Routes
Route::get('/', function () {
    return view('web.pages.home');
});


// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Public admin routes (not authenticated)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
    });

    // Protected admin routes (require authentication)
    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.pages.dashboard');
        })->name('dashboard');

        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');

        // Admin Resource Routes (will be added later)
        // Route::resource('products', ProductController::class);
        // Route::resource('categories', CategoryController::class);
        // Route::resource('orders', OrderController::class);
        // Route::resource('users', UserController::class);
        // Route::resource('settings', SettingController::class);
    });
});
