<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->middleware(['auth', 'verified']);

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('products/export', [ProductController::class, 'export'])->name('products.export');
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);

    Route::get('stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::get('stocks/export', [StockController::class, 'export'])->name('stocks.export');
    Route::get('stocks/create', [StockController::class, 'create'])->name('stocks.create');
    Route::post('stocks', [StockController::class, 'store'])->name('stocks.store');
    Route::get('stocks/{product}/in/create', [StockController::class, 'createIn'])->name('stocks.in.create');
    Route::post('stocks/{product}/in', [StockController::class, 'storeIn'])->name('stocks.in.store');
    Route::get('stocks/{product}/out/create', [StockController::class, 'createOut'])->name('stocks.out.create');
    Route::post('stocks/{product}/out', [StockController::class, 'storeOut'])->name('stocks.out.store');
});

require __DIR__.'/auth.php';
