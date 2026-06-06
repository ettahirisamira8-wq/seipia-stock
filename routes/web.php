<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StockEntryController;
use App\Http\Controllers\Admin\StockExitController;

/*
|--------------------------------------------------------------------------
| Redirect root
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Auth routes
|--------------------------------------------------------------------------
*/

Auth::routes([
    'register' => false,
    'verify' => false,
]);

/*
|--------------------------------------------------------------------------
| ADMIN AREA (Protected)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('categories', CategoryController::class);

        Route::resource('suppliers', SupplierController::class);

        Route::resource('products', ProductController::class);

        Route::get('products/{product}/stock', [ProductController::class, 'getStock'])
            ->name('products.stock');

        Route::resource('stock-entries', StockEntryController::class);

        Route::resource('stock-exits', StockExitController::class);
    });