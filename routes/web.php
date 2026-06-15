<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\StockReturnController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Manajemen Stok Bengkel
|--------------------------------------------------------------------------
*/

// Redirect root ke dashboard stok
Route::get('/', fn () => redirect()->route('stocks.index'))->name('home');
Route::get('/dashboard', fn () => redirect()->route('stocks.index'))->name('dashboard');

// ── Admin: Manajemen User ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::resource('admin/users', UserController::class, ['names' => ['index' => 'admin.users.index', 'create' => 'admin.users.create', 'store' => 'admin.users.store']]);
    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});

// ── Master Stok Barang ───────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('stocks/master', [StockController::class, 'master'])->name('stocks.master');
    Route::get('stocks/export/excel', [StockController::class, 'export'])->name('stocks.export');
    Route::resource('stocks', StockController::class);
});

// ── Barang Masuk (Stock In) ──────────────────────────────────────────────
Route::get('stock-ins/export/excel', [StockInController::class, 'export'])->name('stock-ins.export')->middleware('auth');
Route::resource('stock-ins', StockInController::class)->middleware('auth');

// ── Work Order ───────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('work-orders/export/excel', [WorkOrderController::class, 'export'])->name('work-orders.export');
    Route::get('work-orders/{workOrder}/export-history', [WorkOrderController::class, 'exportCustomerHistory'])->name('work-orders.export-history');
    Route::patch('work-orders/{workOrder}/status', [WorkOrderController::class, 'updateStatus'])->name('work-orders.update-status');
    // Routes untuk edit item work order
    Route::get('work-orders/{workOrder}/items/{item}/edit', [WorkOrderController::class, 'editItem'])->name('work-orders.items.edit');
    Route::put('work-orders/{workOrder}/items/{item}', [WorkOrderController::class, 'updateItem'])->name('work-orders.items.update');
    Route::resource('work-orders', WorkOrderController::class);
});

// ── Barang Keluar (Stock Out) ────────────────────────────────────────────
Route::get('stock-outs/export/excel', [StockOutController::class, 'export'])->name('stock-outs.export')->middleware('auth');
Route::resource('stock-outs', StockOutController::class)->middleware('auth');
Route::patch('stock-outs/{stockOut}/status', [StockOutController::class, 'updateStatus'])->name('stock-outs.update-status')->middleware('auth');

// ── Pengembalian Barang (Return) ─────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('returns/export/excel', [StockReturnController::class, 'export'])->name('returns.export');
    Route::resource('returns', StockReturnController::class);
});

// ── Export Excel ─────────────────────────────────────────────────────────
Route::get('/export/excel', [ExportController::class, 'exportExcel'])->name('export.excel')->middleware('auth');
