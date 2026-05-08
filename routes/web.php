<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController; // Muhimu!
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| 2. ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/sellers', [AdminController::class, 'sellersIndex'])->name('admin.sellers.index');
    Route::post('/admin/verify-seller/{id}', [AdminController::class, 'verify'])->name('admin.verify');
    Route::get('/admin/products', [AdminController::class, 'productsIndex'])->name('admin.products.index');
    Route::get('/admin/orders', [AdminController::class, 'ordersIndex'])->name('admin.orders.index');
});

/*
|--------------------------------------------------------------------------
| 3. SELLER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:seller'])->group(function () {
    Route::get('/seller/dashboard', [SellerController::class, 'index'])->name('seller.dashboard');
    Route::get('/seller/add-product', [ProductController::class, 'create'])->name('seller.add-product');
    Route::post('/seller/store-product', [ProductController::class, 'store'])->name('seller.product.store');
});

/*
|--------------------------------------------------------------------------
| 4. CUSTOMER/USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    // Imeunganishwa na UserController badala ya Closure
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| 5. GENERAL AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
