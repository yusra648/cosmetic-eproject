<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;

// Home page ke liye
Route::get('/', [AuthController::class, 'index'])->name('home');

Route::get('/about', [AuthController::class, 'about'])->name('about');
Route::get('/contact', [AuthController::class, 'contact'])->name('contact');
Route::get('/service', [AuthController::class, 'service'])->name('service');
Route::get('/gallery', [AuthController::class, 'gallery'])->name('gallery');

Route::get('/project', [ProductController::class, 'showWebsiteProducts'])->name('website.products');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Orders
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::middleware('auth')->group(function () {
    Route::get('/orders/data', [OrderController::class, 'fetchOrders'])->name('orders.data');
});

Route::post('/orders/store', [OrderController::class, 'store'])->name('order.store');

Route::post('/ProductInserted', [ProductController::class, 'insertProduct'])
     ->name('product.insert');
Route::get('/dash', [DashboardController::class, 'index'])->name('dashboard');

Route::put('/products/update/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/delete/{id}', [ProductController::class, 'destroy'])
     ->name('products.destroy');

Route::get('/backup-csv', [BackupController::class, 'backupCSV'])->name('backup.csv');

