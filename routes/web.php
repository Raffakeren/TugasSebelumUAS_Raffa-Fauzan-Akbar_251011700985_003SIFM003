<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (website company profile)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');

Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

/*
|--------------------------------------------------------------------------
| Halaman admin (/admin/*)
|--------------------------------------------------------------------------
| Login & logout manual berbasis Session. Semua route di dalam grup
| `admin.auth` dilindungi AdminAuthMiddleware.
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));

    // Belum login
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    // Sudah login (dilindungi middleware)
    Route::middleware('admin.auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('dashboard', DashboardController::class)->name('dashboard');

        Route::get('profile', [CompanyProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [CompanyProfileController::class, 'update'])->name('profile.update');

        // Export PDF harus didaftarkan sebelum resource products.
        Route::get('products/export-pdf', [ReportController::class, 'products'])->name('products.pdf');

        Route::resource('articles', AdminArticleController::class)->except('show');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::resource('galleries', AdminGalleryController::class)->except('show');
    });
});

Route::get('/storage/{path}', function ($path) { $file = storage_path('app/public/' . $path); abort_unless(file_exists($file), 404); return response()->file($file); })->where('path', '.*');

Route::get('/media/{path}', function ($path) { $file = storage_path('app/public/' . $path); abort_unless(file_exists($file), 404); return response()->file($file); })->where('path', '.*');

Route::get('/keranjang', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{id}', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/hapus/{id}', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/kosongkan', [\App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
Route::post('/keranjang/checkout', [\App\Http\Controllers\CartController::class, 'checkout'])->name('cart.checkout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pesanan', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/pesanan/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('orders.destroy');
});
