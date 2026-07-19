<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TextureController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/lang/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'fr', 'ar'])) {
            session(['locale' => $locale]);
        }
        return back();
    })->name('lang.switch');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('textures', TextureController::class)->except(['show']);
    Route::resource('products',   ProductController::class);
    Route::delete('/products/{product}/image', [ProductController::class, 'destroyMainImage'])->name('products.image.destroy');
    Route::delete('/product-images/{productImage}', [ProductController::class, 'destroyImage'])->name('product-images.destroy');
    Route::resource('users',      UserController::class)->except(['show']);

    Route::get('/stock/in',      [StockMovementController::class, 'indexIn'])->name('stock.in');
    Route::post('/stock/in',     [StockMovementController::class, 'storeIn'])->name('stock.in.store');
    Route::get('/stock/out',     [StockMovementController::class, 'indexOut'])->name('stock.out');
    Route::post('/stock/out',    [StockMovementController::class, 'storeOut'])->name('stock.out.store');
    Route::get('/stock/history', [StockMovementController::class, 'history'])->name('stock.history');
    Route::get('/debts', [DebtController::class, 'index'])->name('debts.index');

    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::put('/password', [App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');

    Route::delete('/stock/{stockMovement}', [StockMovementController::class, 'destroy'])->name('stock.destroy');
    Route::get('/stock/{stockMovement}/edit', [StockMovementController::class, 'edit'])->name('stock.edit');
    Route::patch('/stock/{stockMovement}', [StockMovementController::class, 'update'])->name('stock.update');
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/search', [SearchController::class, 'index'])->name('search')->middleware(['auth']);
});

require __DIR__ . '/auth.php';
