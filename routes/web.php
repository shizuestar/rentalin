<?php

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarReturnController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'index'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});
Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('cars', CarController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('finances', FinanceController::class);

    Route::prefix('rentals')->name('rentals.')->group(function () {
        Route::get('/', [RentalController::class, 'index'])->name('index');
        Route::get('/create', [RentalController::class, 'create'])->name('create');
        Route::get('/{rental:rental_code}', [RentalController::class, 'show'])->name('show');
        Route::post('/store', [RentalController::class, 'store'])->name('store');
        Route::post('/set_rented', [RentalController::class, 'setRented'])->name('set_rented');
        Route::get('/{rental:rental_code}/struk', [RentalController::class, 'struk'])->name('struk');
        Route::delete('/set_canceled/{rental:rental_code}', [RentalController::class, 'setCanceled'])->name('set_canceled');
    });

    Route::prefix('car_returns')->name('car_returns.')->group(function () {
        Route::get('/', [CarReturnController::class, 'index'])->name('index');
        Route::get('/create', [CarReturnController::class, 'create'])->name('create');
        Route::post('/store', [CarReturnController::class, 'store'])->name('store');
    });

    Route::prefix('fines')->name('fines.')->group(function () {
        Route::get('/', [FineController::class, 'index'])->name('index');
        Route::get('/{fine}', [FineController::class, 'show'])->name('show');
        Route::post('/{fine:id}/uploadProof', [FineController::class, 'store'])->name('uploadProof');
        Route::get('/{fine}/print', [FineController::class, 'printFine'])->name('print');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);

        Route::prefix('report')->name('report.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::post('/profit', [ReportController::class, 'storeProfit'])->name('profit.store');
            Route::post('/rental', [ReportController::class, 'storeRental'])->name('rental.store');
            Route::post('/fine', [ReportController::class, 'storeFine'])->name('fine.store');
            Route::post('/finance', [ReportController::class, 'storeFinance'])->name('finance.store');
        });
    });
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});
