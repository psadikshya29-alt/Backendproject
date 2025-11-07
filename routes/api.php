<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\Admin\MenuItemController as AdminMenuItemController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\OrderItemController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public routes
Route::get('/menu-items', [MenuItemController::class, 'index']);
Route::get('/menu-items/{id}', [MenuItemController::class, 'show']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Orders for users
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);

    // Order Items
    Route::apiResource('order-items', OrderItemController::class);

    // Admin routes
    Route::prefix('admin')->group(function () {
        Route::apiResource('menu-items', AdminMenuItemController::class);
        Route::get('orders', [AdminOrderController::class, 'index']);
        Route::put('orders/{id}', [AdminOrderController::class, 'update']);
    });
});
