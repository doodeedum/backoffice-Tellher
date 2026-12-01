<?php

use App\Http\Controllers\AuthApiController;
use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeriodRecordController;
use App\Http\Controllers\ProductController as ApiProductController;
use App\Http\Controllers\AdminAuthController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;

// Halaman utama Laravel
Route::get('/', function () {
    return view('welcome');
});

// Catatan menstruasi
Route::get('/period-records', [PeriodRecordController::class, 'index'])
    ->name('period-records.index');

Route::post('/period-records', [PeriodRecordController::class, 'store'])
    ->name('period-records.store');

// API produk untuk Android TellHer
Route::post('/login', [AuthApiController::class, 'login']);
Route::get('/products', [ApiProductController::class, 'index']);

// Login admin
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');

// Semua halaman pengelolaan admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        // Pengguna
        Route::get('/users', [UserController::class, 'index'])
            ->name('admin.users.index');

        // Riwayat pembelian pengguna
        Route::get('/users/{id}/purchases', [UserController::class, 'purchases'])
            ->name('admin.users.purchases');

        // Artikel
        Route::get('/articles', [ArticleController::class, 'index'])
            ->name('admin.articles.index');

        Route::get('/articles/create', [ArticleController::class, 'create'])
            ->name('admin.articles.create');

        Route::post('/articles', [ArticleController::class, 'store'])
            ->name('admin.articles.store');

        Route::delete('/articles/{id}', [ArticleController::class, 'destroy'])
            ->name('admin.articles.destroy');
        Route::get('/admin/articles/{id}/edit', [ArticleController::class, 'edit'])->name('admin.articles.edit');
        Route::put('/admin/articles/{id}', [ArticleController::class, 'update'])->name('admin.articles.update');

        // CRUD Produk HerShop
        Route::get('/products', [ProductController::class, 'index'])
            ->name('admin.products.index');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('admin.products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('admin.products.store');

        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
            ->name('admin.products.edit');

        Route::put('/products/{id}', [ProductController::class, 'update'])
            ->name('admin.products.update');

        Route::delete('/products/{id}', [ProductController::class, 'destroy'])
            ->name('admin.products.destroy');

        // Pesanan
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('admin.orders.index');

        Route::get('/orders/create', [OrderController::class, 'create'])
            ->name('admin.orders.create');

        Route::post('/orders', [OrderController::class, 'store'])
            ->name('admin.orders.store');

        // Update status pesanan
        Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])
            ->name('admin.orders.updateStatus');

        // Logout admin
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('admin.logout');

        // Profil Admin
        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('admin.profile.index');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('admin.profile.update');
    });