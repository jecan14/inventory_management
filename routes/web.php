<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Services\StockService;

Route::middleware(['auth'])->group(function () {
    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Reports
    Route::get('/reports/print', [App\Http\Controllers\ReportController::class, 'printReport']);
    Route::get('/reports/low-stock', [ReportController::class, 'lowStock'])->name('reports.lowstock');
    Route::get('/reports/inventory-value', [ReportController::class, 'inventoryValue'])->name('reports.inventory-value');
    Route::get('/reports/stock-movements', [ReportController::class, 'stockMovements'])->name('reports.stock-movements');
    Route::post('/reports/stock-movements-filtered', [ReportController::class, 'stockMovementsByDate'])->name('reports.stock-movements-filtered');
});

// In a controller method:
$stockService = app(StockService::class);
$stockService->updateStock($product, 10, 'purchase', 'New stock received');
