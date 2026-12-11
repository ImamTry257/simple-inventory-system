<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->middleware(['auth', 'verified']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'can:dashboard.view'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('can:products.export')->get('products/export', [ProductController::class, 'export'])->name('products.export');
    Route::middleware('can:products.view')->get('products', [ProductController::class, 'index'])->name('products.index');
    Route::middleware('can:products.create')->get('products/create', [ProductController::class, 'create'])->name('products.create');
    Route::middleware('can:products.create')->post('products', [ProductController::class, 'store'])->name('products.store');
    Route::middleware('can:products.view')->get('products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::middleware('can:products.update')->get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::middleware('can:products.update')->match(['put', 'patch'], 'products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::middleware('can:products.delete')->delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::middleware('can:categories.view')->get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::middleware('can:categories.create')->get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::middleware('can:categories.create')->post('categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::middleware('can:categories.update')->get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::middleware('can:categories.update')->match(['put', 'patch'], 'categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::middleware('can:categories.delete')->delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::middleware('can:stocks.view')->get('stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::middleware('can:stocks.export')->get('stocks/export', [StockController::class, 'export'])->name('stocks.export');
    Route::middleware('can:stocks.create')->get('stocks/create', [StockController::class, 'create'])->name('stocks.create');
    Route::middleware('can:stocks.create')->post('stocks', [StockController::class, 'store'])->name('stocks.store');
    Route::middleware('can:stocks.create')->get('stocks/{product}/in/create', [StockController::class, 'createIn'])->name('stocks.in.create');
    Route::middleware('can:stocks.create')->post('stocks/{product}/in', [StockController::class, 'storeIn'])->name('stocks.in.store');
    Route::middleware('can:stocks.create')->get('stocks/{product}/out/create', [StockController::class, 'createOut'])->name('stocks.out.create');
    Route::middleware('can:stocks.create')->post('stocks/{product}/out', [StockController::class, 'storeOut'])->name('stocks.out.store');

    Route::middleware('can:roles.manage')->resource('roles', RoleController::class)->except(['show']);
    Route::middleware('can:users.manage')->resource('users', UserController::class)->except(['show']);
});

require __DIR__.'/auth.php';
