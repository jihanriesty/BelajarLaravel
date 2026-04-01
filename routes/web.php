<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Member\ShopController;
use App\Http\Controllers\CartController;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/dashboard', function () {
    return redirect()->route('redirect');
})->middleware('auth')->name('dashboard');


// =====================
// REDIRECT BERDASARKAN ROLE
// =====================
Route::get('/redirect', function () {
    $role = trim(Auth::user()->role);

    return $role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('member.dashboard');
})->middleware('auth')->name('redirect');


// =====================
// ADMIN ROUTES
// =====================
 Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');


    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PRODUCT
    Route::get('/product', [ProductController::class, 'viewproduct'])->name('product.index');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

    // KATEGORI
    Route::get('/kategori', [CategoryController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create', [CategoryController::class, 'create'])->name('kategori.create');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{id}/edit', [CategoryController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}', [CategoryController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [CategoryController::class, 'destroy'])->name('kategori.destroy');
});

// =====================
// MEMBER ROUTES
// =====================
Route::middleware(['auth','role:member'])->prefix('member')->group(function () {
    Route::get('/dashboard', fn () => view('member.dashboard'))->name('member.dashboard');
    Route::get('/shop', [ShopController::class,'index'])->name('shop.index');
    Route::get('/cart', fn () => view('member.cart'))->name('cart.index');
    Route::get('/orders', fn () => view('member.orders'))->name('orders.index');
});

Route::middleware(['auth','role:member'])->prefix('member')->group(function () {
    Route::get('/dashboard', fn () => view('member.dashboard'))->name('member.dashboard');
    Route::get('/shop', [ShopController::class,'index'])->name('shop.index');

    // ✅ CART (PAKAI CONTROLLER)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.remove');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');

    Route::get('/orders', fn () => view('member.orders'))->name('orders.index');
});



require __DIR__.'/auth.php';
