<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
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
});
