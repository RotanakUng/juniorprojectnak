<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DeployController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

// Web Deployment Route (Password Protected)
Route::get('/deploy', [DeployController::class, 'show'])->name('deploy.show');
Route::post('/deploy', [DeployController::class, 'run'])->name('deploy.run')->middleware('throttle:5,1,deploy');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:5,1');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/orders');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/orders/export/csv', [OrderController::class, 'exportCsv'])->name('orders.export');
    Route::get('/orders/print-bulk', [OrderController::class, 'printBulk'])->name('orders.print-bulk');
    Route::get('/api/orders/latest', [OrderController::class, 'apiLatest'])->name('orders.api.latest');
    Route::get('/orders/{order}/pdf', [OrderController::class, 'downloadPdf'])->name('orders.pdf');
    Route::get('/orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/api/products', [ProductController::class, 'apiList'])->name('products.api.list');

    // Admin routes
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/activity', [AdminController::class, 'activity'])->name('admin.activity');
        Route::get('/settings', [SettingsController::class, 'edit'])->name('admin.settings');
        Route::put('/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
        Route::get('/settings/label-preview', [SettingsController::class, 'labelPreview'])->name('admin.settings.label-preview');
        Route::get('/users', [AdminController::class, 'index'])->name('admin.users');
        Route::post('/users', [AdminController::class, 'store'])->name('admin.users.store');
        Route::put('/users/{user}', [AdminController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
    });
});
