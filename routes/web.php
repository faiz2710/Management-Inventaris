<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::latest()->take(8)->get();
    return view('welcome', compact('products'));
});

/**
 * CUSTOM ROUTE UNTUK PINJAM PRODUK
 * WAJIB DI ATAS resource FORM !!!
 */
Route::get('/form/create/{id}', [FormController::class, 'create'])
    ->name('form.create');

/**
 * STORE PINJAMAN
 */
Route::post('/form/store', [FormController::class, 'store'])
    ->name('form.store');

/**
 * RESOURCE FORM (tidak dipakai create, tapi tetap jalan untuk index/show/destroy)
 */
Route::resource('form', FormController::class)->except(['create', 'store']);


// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile setting
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Products CRUD
Route::resource('products', ProductController::class);

require __DIR__.'/auth.php';
