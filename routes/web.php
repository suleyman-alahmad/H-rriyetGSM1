<?php

use App\Http\Controllers\RepairController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\DevelopersController;

// Theme Routes
Route::get('/theme/{theme}', [ThemeController::class, 'switchTheme'])->name('theme.switch');

// Language Routes
Route::get('/language/{lang}', [LanguageController::class, 'switchLang'])->name('language.switch');

Route::middleware(['auth'])->group(function () {


Route::middleware(['auth'])->group(function () {
    // ... diğer routes
        
    // News Management Routes
    Route::prefix('news')->group(function () {
        Route::get('/', [NewsController::class, 'index'])->name('news.index');
        Route::get('/create', [NewsController::class, 'create'])->name('news.create');
        Route::post('/', [NewsController::class, 'store'])->name('news.store');
        Route::get('/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
        Route::put('/{news}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('/{news}', [NewsController::class, 'destroy'])->name('news.destroy');
        Route::patch('/{news}/toggle-status', [NewsController::class, 'toggleStatus'])->name('news.toggle-status');
    });

    // Developers Routes
    Route::prefix('developers')->group(function () {
        Route::get('/', [DevelopersController::class, 'index'])->name('developers.index');
        Route::get('/about', [DevelopersController::class, 'about'])->name('developers.about');
    });
});
    // Customer Management Routes
    Route::prefix('customers')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/{customer}', [CustomerController::class, 'show'])->name('customers.show');
        Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    });

    // Repair Management Routes
    Route::prefix('repairs')->group(function () {
        Route::get('/', [RepairController::class, 'index'])->name('repairs.index');
        Route::get('/create', [RepairController::class, 'create'])->name('repairs.create');
        Route::post('/', [RepairController::class, 'store'])->name('repairs.store');
        Route::get('/{repair}', [RepairController::class, 'show'])->name('repairs.show');
        Route::get('/{repair}/edit', [RepairController::class, 'edit'])->name('repairs.edit');
        Route::put('/{repair}', [RepairController::class, 'update'])->name('repairs.update');
        Route::delete('/{repair}', [RepairController::class, 'destroy'])->name('repairs.destroy');
        Route::post('/{repair}/update-status', [RepairController::class, 'updateStatus'])->name('repairs.update-status');
        Route::get('/search/tracking', [RepairController::class, 'search'])->name('repairs.search');
        Route::post('/track', [RepairController::class, 'track'])->name('repairs.track');
    });
    
    // Sales Management Routes
    Route::prefix('sales')->group(function () {
        Route::get('/', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/create', [SaleController::class, 'create'])->name('sales.create');
        Route::post('/', [SaleController::class, 'store'])->name('sales.store');
        Route::get('/{sale}', [SaleController::class, 'show'])->name('sales.show');
        Route::delete('/{sale}', [SaleController::class, 'destroy'])->name('sales.destroy');
        Route::get('/{sale}/print', [SaleController::class, 'printInvoice'])->name('sales.print');
    });

    // API Routes for barcode scanning
    Route::get('/api/products/barcode/{barcode}', [SaleController::class, 'getProductByBarcode']);
});