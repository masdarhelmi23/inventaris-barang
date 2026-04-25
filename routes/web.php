<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Login & Logout
Route::get('/', [AuthController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman CRUD (Hanya bisa diakses kalau sudah login)
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');

    // Produk
    Route::resource('produk', ProductController::class);

    // Category
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/category/tambah', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/category/simpan', [CategoryController::class, 'store'])->name('category.store');

    // Tambahan biar error category.edit hilang
    Route::get('/category/{category}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('/category/{category}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
});