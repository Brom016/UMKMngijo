<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// ---------- Public ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/umkm', [UmkmController::class, 'index'])->name('umkm.index');
Route::get('/umkm/{umkm:slug}', [UmkmController::class, 'show'])->name('umkm.show');
Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('produk.show');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('kontak');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('umkm', Admin\UmkmController::class)->except(['show'])->parameters(['umkm' => 'umkm']);
    Route::patch('umkm/{id}/pulihkan', [Admin\UmkmController::class, 'restore'])->name('umkm.restore');
    Route::delete('umkm/{id}/hapus-permanen', [Admin\UmkmController::class, 'forceDelete'])->name('umkm.forceDelete');

    Route::resource('produk', Admin\ProductController::class)->except(['show'])
        ->parameters(['produk' => 'product']);
    Route::patch('produk/{id}/pulihkan', [Admin\ProductController::class, 'restore'])->name('produk.restore');
    Route::delete('produk/{id}/hapus-permanen', [Admin\ProductController::class, 'forceDelete'])->name('produk.forceDelete');

    Route::resource('kategori', Admin\CategoryController::class)->except(['show'])
        ->parameters(['kategori' => 'category']);
    Route::patch('kategori/{id}/pulihkan', [Admin\CategoryController::class, 'restore'])->name('kategori.restore');
    Route::resource('pengelola', Admin\UserController::class)->except(['show'])
        ->parameters(['pengelola' => 'user'])->middleware('admin');

    Route::middleware('admin')->group(function () {
        Route::get('pengaturan', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
    });

    Route::get('logs', [Admin\ActivityLogController::class, 'index'])->name('logs.index');
});
