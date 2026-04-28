<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\ReportController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    // Product Import
    Route::post('/products/import', [ProductController::class, 'import']);

    // Transactions
    Route::post('/transactions', [TransactionController::class, 'store']);

    // Reports
    Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss']);
});
