<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminOrderController;

// ----------------- PRODUCT ROUTES -----------------

// Admin: Add Product Form
Route::get('/products/create', [ProductController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('products.create');

// Admin: Store Product
Route::post('/products/store', [ProductController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('products.store');

// Admin: View All Products
Route::get('/admin/products', [ProductController::class, 'adminProducts'])
    ->middleware(['auth', 'verified'])
    ->name('admin.products');

// User: All Products / Homepage
Route::get('/', [ProductController::class, 'index'])->name('home');

// User: Category Wise Products
Route::get('/category/{category}', [ProductController::class, 'categoryWise'])
    ->name('category.products');

// ----------------- DASHBOARD ROUTES -----------------
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/product', function () {
        return view('admin.product');
    })->name('product');

    Route::get('/dashboards', function () {
        return view('admin.dash');
    })->name('dash');
});

// ----------------- PROFILE ROUTES -----------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ----------------- CART ROUTES -----------------

// Add product to cart
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');

// Remove product from cart
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// View cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// ----------------- CHECKOUT ROUTES -----------------
Route::get('/checkout', [CheckoutController::class, 'index'])
    ->middleware('auth')
    ->name('checkout');

Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])
    ->middleware('auth')
    ->name('checkout.placeOrder');

// ----------------- SEARCH ROUTE -----------------
Route::get('/search', [SearchController::class, 'index'])->name('products.search');

// ----------------- ADMIN ORDER ROUTE -----------------
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])
        ->name('admin.orders.index');
});

// ----------------- AUTH ROUTES -----------------
require __DIR__.'/auth.php';
