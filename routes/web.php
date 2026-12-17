<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;

// Redirect root to dashboard or pos depending on auth
Route::get('/', function () {
    if (Illuminate\Support\Facades\Auth::check()) {
        if (Illuminate\Support\Facades\Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('cashier.pos');
    }
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Shift management routes (Strictly cashier only)
    Route::middleware('role:cashier')->group(function () {
        Route::get('/shift/open', [\App\Http\Controllers\CashShiftController::class, 'showOpenShiftForm'])->name('cashier.shift-setup');
        Route::post('/shift/open', [\App\Http\Controllers\CashShiftController::class, 'openShift'])->name('cashier.shift-open');
        Route::post('/shift/close', [\App\Http\Controllers\CashShiftController::class, 'closeShift'])->name('cashier.shift-close');
    });

    // POS routes (Wrapped in open shift enforcement middleware, strictly cashier only)
    Route::middleware(['shift', 'role:cashier'])->group(function () {
        Route::get('/pos', [POSController::class, 'index'])->name('cashier.pos');
        Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('cashier.checkout');
    });

    // Transaction logs and refund (Accessible by both cashier and admin)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/{transaction}/refund', [TransactionController::class, 'refund'])->name('transactions.refund');

    // Admin-only routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Categories Management
        Route::get('/categories', [InventoryController::class, 'categories'])->name('admin.categories');
        Route::post('/categories', [InventoryController::class, 'storeCategory'])->name('admin.categories.store');
        Route::put('/categories/{category}', [InventoryController::class, 'updateCategory'])->name('admin.categories.update');
        Route::delete('/categories/{category}', [InventoryController::class, 'destroyCategory'])->name('admin.categories.delete');

        // Products & Bundles Management
        Route::get('/products', [InventoryController::class, 'products'])->name('admin.products');
        Route::get('/products/create', [InventoryController::class, 'createProduct'])->name('admin.products.create');
        Route::post('/products', [InventoryController::class, 'storeProduct'])->name('admin.products.store');
        Route::get('/products/{product}/edit', [InventoryController::class, 'editProduct'])->name('admin.products.edit');
        Route::put('/products/{product}', [InventoryController::class, 'updateProduct'])->name('admin.products.update');
        Route::delete('/products/{product}', [InventoryController::class, 'destroyProduct'])->name('admin.products.delete');

        // Low Stock Alert Warning Screen
        Route::get('/alerts', [InventoryController::class, 'lowStockAlerts'])->name('admin.alerts');

        // Profit Reports
        Route::get('/reports', [DashboardController::class, 'profitReport'])->name('admin.reports');

        // Financial Export
        Route::get('/export-financials', [\App\Http\Controllers\FinancialExportController::class, 'export'])->name('admin.export-financials');

        // Cashier Management
        Route::get('/cashiers', [\App\Http\Controllers\Admin\CashierManagementController::class, 'index'])->name('admin.cashiers.index');
        Route::post('/cashiers', [\App\Http\Controllers\Admin\CashierManagementController::class, 'store'])->name('admin.cashiers.store');
        Route::put('/cashiers/{user}', [\App\Http\Controllers\Admin\CashierManagementController::class, 'update'])->name('admin.cashiers.update');
        Route::delete('/cashiers/{user}', [\App\Http\Controllers\Admin\CashierManagementController::class, 'destroy'])->name('admin.cashiers.delete');

        // Internal Supply Logging
        Route::get('/internal-supply', [\App\Http\Controllers\InternalSupplyController::class, 'index'])->name('admin.internal-supply.index');
        Route::post('/internal-supply/log', [\App\Http\Controllers\InternalSupplyController::class, 'logUsage'])->name('admin.internal-supply.log');
    });
});
