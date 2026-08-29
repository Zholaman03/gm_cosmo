<?php
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\PurchaseRequestController as AdminPurchaseRequestController;
use Illuminate\Support\Facades\Route;
Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/catalog', [StorefrontController::class, 'catalog'])->name('catalog');
Route::get('/catalog/{category:slug}', [StorefrontController::class, 'category'])->name('catalog.category');
Route::get('/product/{product:slug}', [StorefrontController::class, 'product'])->name('product.show');
Route::get('/search', [StorefrontController::class, 'search'])->name('search');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contacts', 'pages.contacts')->name('contacts');
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function(){
 Route::get('/', DashboardController::class)->name('dashboard');
 Route::resource('products', AdminProductController::class)->except(['show']);
 Route::resource('categories', AdminCategoryController::class)->except(['show']);
 Route::resource('brands', AdminBrandController::class)->except(['show']);
 Route::resource('purchase-requests', AdminPurchaseRequestController::class)->only(['index','show','update']);
});
require __DIR__.'/auth.php';
