<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PenjualController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
    Route::get('/register/admin', [AuthController::class, 'showRegisterAdmin'])->name('register.admin');
    Route::post('/register/admin', [AuthController::class, 'registerAdmin'])->name('register.admin.store');
    Route::get('/register/penjual', [AuthController::class, 'showRegisterPenjual'])->name('register.penjual');
    Route::post('/register/penjual', [AuthController::class, 'registerPenjual'])->name('register.penjual.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/user/dashboard', [AuthController::class, 'userDashboard'])->name('user.dashboard');
    Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/penjual/dashboard', [AuthController::class, 'penjualDashboard'])->name('penjual.dashboard');
});

// Penjual Routes (hanya untuk penjual)
Route::middleware(['auth'])->prefix('penjual')->group(function () {
    Route::get('/products', [PenjualController::class, 'products'])->name('penjual.products');
    Route::get('/products/create', [PenjualController::class, 'createProduct'])->name('penjual.products.create');
    Route::post('/products', [PenjualController::class, 'storeProduct'])->name('penjual.products.store');
    Route::get('/products/{product}/edit', [PenjualController::class, 'editProduct'])->name('penjual.products.edit');
    Route::put('/products/{product}', [PenjualController::class, 'updateProduct'])->name('penjual.products.update');
    Route::delete('/products/{product}', [PenjualController::class, 'deleteProduct'])->name('penjual.products.delete');

    // Pesanan Masuk
    Route::get('/orders', [PenjualController::class, 'orders'])->name('penjual.orders');
    Route::put('/orders/{order}/status', [PenjualController::class, 'updateOrderStatus'])->name('penjual.orders.updateStatus');

    // Keuangan
    Route::get('/keuangan', [PenjualController::class, 'keuangan'])->name('penjual.keuangan');
    Route::post('/keuangan/withdraw', [PenjualController::class, 'requestWithdrawal'])->name('penjual.keuangan.withdraw');

    // Profil Toko
    Route::get('/profil-toko', [PenjualController::class, 'profilToko'])->name('penjual.profil-toko');
    Route::put('/profil-toko', [PenjualController::class, 'updateProfilToko'])->name('penjual.profil-toko.update');
});

// User Routes (hanya untuk user biasa)
Route::middleware(['auth'])->prefix('user')->group(function () {
    Route::get('/menu', [UserController::class, 'menu'])->name('user.menu');
    Route::get('/menu/{id}', [UserController::class, 'showProduct'])->name('user.product.detail');

    // Cart Routes
    Route::get('/cart', [UserController::class, 'cart'])->name('user.cart');
    Route::post('/cart/add/{id}', [UserController::class, 'addToCart'])->name('user.cart.add');
    Route::put('/cart/update/{id}', [UserController::class, 'updateCart'])->name('user.cart.update');
    Route::delete('/cart/remove/{id}', [UserController::class, 'removeFromCart'])->name('user.cart.remove');
    Route::delete('/cart/clear', [UserController::class, 'clearCart'])->name('user.cart.clear');

    // Checkout
    Route::post('/checkout', [UserController::class, 'checkout'])->name('user.checkout');

    // Riwayat Pesanan
    Route::get('/orders', [UserController::class, 'orders'])->name('user.orders');
});

// Admin Management Routes (hanya untuk admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/users', function () {
        return view('admin.users');
    })->name('admin.users');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/sellers', [AdminController::class, 'sellers'])->name('admin.sellers');
    Route::post('/sellers', [AdminController::class, 'storeSeller'])->name('admin.sellers.store');
    Route::put('/sellers/{id}/approve', [AdminController::class, 'approveSeller'])->name('admin.sellers.approve');
    Route::put('/sellers/{id}', [AdminController::class, 'updateSeller'])->name('admin.sellers.update');
    Route::delete('/sellers/{id}', [AdminController::class, 'deleteSeller'])->name('admin.sellers.delete');

    // Top Up Saldo Routes
    Route::get('/topup', [AdminController::class, 'topUpPage'])->name('admin.topup');
    Route::post('/topup/search', [AdminController::class, 'searchUserByPhone'])->name('admin.topup.search');
    Route::post('/topup/process', [AdminController::class, 'topUpSaldo'])->name('admin.topup.process');

    // Penarikan Saldo
    Route::get('/withdrawals', [AdminController::class, 'withdrawals'])->name('admin.withdrawals');
    Route::put('/withdrawals/{id}/approve', [AdminController::class, 'approveWithdrawal'])->name('admin.withdrawals.approve');
    Route::put('/withdrawals/{id}/reject', [AdminController::class, 'rejectWithdrawal'])->name('admin.withdrawals.reject');

    // Kategori Produk
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
});
