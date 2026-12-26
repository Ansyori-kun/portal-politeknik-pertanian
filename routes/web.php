<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/

Route::controller(PortalController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/program-studi', 'studyPrograms')->name('study-programs');
    Route::get('/fasilitas', 'facilities')->name('facilities');

    Route::get('/berita', 'newsIndex')->name('news.index');
    Route::get('/berita/{slug}', 'newsShow')->name('news.show');

    Route::get('/pengumuman', 'announcementsIndex')->name('announcements.index');
    Route::get('/pengumuman/{slug}', 'announcementsShow')->name('announcements.show');

    Route::get('/produk', 'productsIndex')->name('products.index');
    Route::get('/produk/{slug}', 'productsShow')->name('products.show');
});

/*
|--------------------------------------------------------------------------
| Autentikasi (tanpa registrasi publik)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area Admin (auth + role)
|--------------------------------------------------------------------------
| Admin: seluruh modul. Editor: hanya berita dan pengumuman.
| Policy di controller menjadi lapisan otorisasi kedua.
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
    Route::get('/produk/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/produk', [ProductController::class, 'store'])->name('products.store');
    Route::get('/produk/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/produk/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
});
