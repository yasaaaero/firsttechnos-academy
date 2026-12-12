<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ReportController;

// Halaman Home
Route::get('/', function () {
    $products = Product::where('is_active', true)
        ->latest()
        ->take(3)
        ->get();

    $articles = Article::where('is_published', true)
        ->latest('published_at')
        ->take(3)
        ->get();

    $profile = CompanyProfile::first();

    return view('home', compact('products', 'articles', 'profile'));
});

// Halaman About
Route::get('/about', function () {
    $profile = CompanyProfile::first();

    return view('about', compact('profile'));
});

// Halaman Product
Route::get('/product', [ProductController::class, 'index'])
    ->name('product.index');

Route::get('/product/{product}', [ProductController::class, 'show'])
    ->name('product.show');

// Halaman Gallery
Route::get('/gallery', function () {
    $galleries = Gallery::latest()->paginate(12);

    return view('gallery.index', compact('galleries'));
})->name('gallery.index');

// Halaman Instructor
Route::get('/instructor', function () {
    return view('instructor');
});

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.submit');

// Admin Dashboard dan Management
Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        // Management Articles
        Route::resource('articles', AdminArticleController::class)
            ->except('show');

        // Management Products
        Route::resource('products', AdminProductController::class)
            ->except('show');

        // Management Galleries
        Route::resource('galleries', GalleryController::class)
            ->except('show');

        // Company Profile
        Route::get('/company-profile', [CompanyProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/company-profile', [CompanyProfileController::class, 'update'])
            ->name('profile.update');

        // Reports
        Route::get('/reports/products', [ReportController::class, 'products'])
            ->name('reports.products');
    });
