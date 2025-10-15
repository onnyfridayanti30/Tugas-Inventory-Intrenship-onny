<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest Routes (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes (sudah login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Barang
    Route::resource('barang', BarangController::class);
    Route::get('/barang-trash', [BarangController::class, 'trash'])->name('barang.trash');
    Route::post('/barang/{id}/restore', [BarangController::class, 'restore'])->name('barang.restore');
    Route::delete('/barang/{id}/force-delete', [BarangController::class, 'forceDelete'])->name('barang.force-delete');
    
    // Kategori
    Route::resource('kategori', KategoriBarangController::class);
    Route::get('/kategori-trash', [KategoriBarangController::class, 'trash'])->name('kategori.trash');
    Route::post('/kategori/{id}/restore', [KategoriBarangController::class, 'restore'])->name('kategori.restore');
    Route::delete('/kategori/{id}/force-delete', [KategoriBarangController::class, 'forceDelete'])->name('kategori.force-delete');
    
    // Users
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
    Route::get('/users-trash', [UserController::class, 'trash'])->name('users.trash');
    Route::post('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::delete('/users/{id}/force-delete', [UserController::class, 'forceDelete'])->name('users.force-delete');

});