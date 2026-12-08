<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BrandProductController;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Trang chu
Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');

// Trang chu theo duong dan trang-chu
Route::get(
    '/trang-chu',
    [HomeController::class, 'index']
)->name('trang-chu');

Route::get(
    '/danh-muc-san-pham/{slug}',
    [CategoryProductController::class, 'showBySlug']
)->name('category-product.show');

// Trang san pham
Route::view(
    '/product',
    'pages.product'
)->name('product');

// Trang tin tuc
Route::view(
    '/news',
    'pages.news'
)->name('news');

// Trang lien he
Route::view(
    '/contact',
    'pages.contact'
)->name('contact');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.login');
Route::post('/admin-dashboard', [AdminController::class, 'authenticate'])
    ->name('admin.authenticate');

Route::middleware('admin.auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'showDashboard'])
        ->name('admin.dashboard');
    Route::get('/add-category-product', [CategoryProductController::class, 'create'])
        ->name('category-product.create');
    Route::post('/save-category-product', [CategoryProductController::class, 'store'])
        ->name('category-product.store');
    Route::get('/all-category-product', [CategoryProductController::class, 'index'])
        ->name('category-product.index');
    Route::get('/edit-category-product/{categoryProduct}', [CategoryProductController::class, 'edit'])
        ->name('category-product.edit');
    Route::put('/update-category-product/{categoryProduct}', [CategoryProductController::class, 'update'])
        ->name('category-product.update');
    Route::patch('/toggle-category-product/{categoryProduct}', [CategoryProductController::class, 'toggleStatus'])
        ->name('category-product.toggle-status');
    Route::delete('/delete-category-product/{categoryProduct}', [CategoryProductController::class, 'destroy'])
        ->name('category-product.destroy');
    Route::get('/add-brand-product', [BrandProductController::class, 'create'])
        ->name('brand-product.create');
    Route::post('/save-brand-product', [BrandProductController::class, 'store'])
        ->name('brand-product.store');
    Route::get('/all-brand-product', [BrandProductController::class, 'index'])
        ->name('brand-product.index');
    Route::get('/edit-brand-product/{brand}', [BrandProductController::class, 'edit'])
        ->name('brand-product.edit');
    Route::put('/update-brand-product/{brand}', [BrandProductController::class, 'update'])
        ->name('brand-product.update');
    Route::patch('/toggle-brand-product/{brand}', [BrandProductController::class, 'toggleStatus'])
        ->name('brand-product.toggle-status');
    Route::delete('/delete-brand-product/{brand}', [BrandProductController::class, 'destroy'])
        ->name('brand-product.destroy');
    Route::post('/logout', [AdminController::class, 'logout'])
        ->name('admin.logout');
});
