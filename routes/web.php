<?php
// routes/web.php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleOrderController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /** Category */
    Route::resource('categories', CategoryController::class);
    Route::post('categories/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('categories/{id}/force', [CategoryController::class, 'forceDelete'])->name('categories.forceDelete');
    Route::post('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggleStatus');
    Route::post('categories/upload-temp', [CategoryController::class, 'uploadTemp'])->name('categories.uploadTemp');

    /** Item */
    Route::resource('items', ItemController::class)->except(['show']);
    Route::post('/items/upload-temp', [ItemController::class, 'uploadTemp'])->name('items.uploadTemp');
    Route::patch('items/{item}/toggle-status', [ItemController::class, 'toggleStatus'])->name('items.toggleStatus');
    Route::post('/items/{id}/restore', [ItemController::class, 'restore'])->name('items.restore');
    Route::delete('/items/{id}/force-delete', [ItemController::class, 'forceDelete'])->name('items.forceDelete');

    /** Transaction */
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('transactions/{transaction}/pdf', [TransactionController::class, 'pdf'])->name('transactions.pdf');

    /** Supplier */
    Route::resource('suppliers', SupplierController::class);
    Route::post('suppliers/{supplier}/toggle-status', [SupplierController::class, 'toggleStatus'])->name('suppliers.toggleStatus');
    Route::post('suppliers/{id}/restore', [SupplierController::class, 'restore'])->name('suppliers.restore');
    Route::delete('suppliers/{id}/force-delete', [SupplierController::class, 'forceDelete'])->name('suppliers.forceDelete');

    /** Customer */
    Route::resource('customers', CustomerController::class);
    Route::post('customers/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggleStatus');
    Route::post('customers/{id}/restore', [CustomerController::class, 'restore'])->name('customers.restore');
    Route::delete('customers/{id}/force-delete', [CustomerController::class, 'forceDelete'])->name('customers.forceDelete');

    /** Purchase Orders */
    Route::resource('purchases', PurchaseOrderController::class);

    Route::post('purchases/{purchase}/receive', [PurchaseOrderController::class, 'receive'])
        ->name('purchases.receive');

    Route::get('purchases/{purchase}/receipt', [PurchaseOrderController::class, 'receipt'])
        ->name('purchases.receipt');

    Route::get('purchases/{purchase}/receipt-pdf', [PurchaseOrderController::class, 'receiptPdf'])
        ->name('purchases.receiptPdf');

    /** Sale */
    Route::get('/sales', [SaleOrderController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [SaleOrderController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleOrderController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}', [SaleOrderController::class, 'show'])->name('sales.show');
    Route::post('/sales/{sale}/invoice', [SaleOrderController::class, 'invoice'])->name('sales.invoice');
    Route::get('/sales/{sale}/invoice/view', [SaleOrderController::class, 'invoiceView'])->name('sales.invoiceView');
    Route::get('/sales/{sale}/invoice/pdf', [SaleOrderController::class, 'invoicePdf'])->name('sales.invoicePdf');

    /** Stock Movements */
    Route::get('/stocks', [StockMovementController::class, 'index'])->name('stocks.index');
    /** Stock Adjustment */
    Route::get('/stocks/adjust', [StockMovementController::class, 'createAdjust'])
        ->name('stocks.adjust.create');

    Route::post('/stocks/adjust', [StockMovementController::class, 'storeAdjust'])
        ->name('stocks.adjust.store');


    /** Reports */
    Route::get('/reports/stock-monthly', [ReportController::class, 'stockMonthly'])->name('reports.stock');
});

require __DIR__ . '/auth.php';
