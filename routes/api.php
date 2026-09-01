<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;

Route::get('/test', function () {
    return response()->json(['status' => 'API is working']);
});

Route::post('/login', [AdminController::class, 'loginSubmit']);

Route::middleware('user')->get('/admin/users', function () {
    return Auth::user()->role === 'admin';
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/stats', [AdminController::class, 'apiStats']);
    Route::get('/products', [ProductController::class, 'apiIndex']);
    Route::post('/product/to-inactive/{id}', [ProductController::class, 'apiToInactive']);
    Route::post('/product/to-active/{id}', [ProductController::class, 'apiToActive']);
    Route::get('/product/{id}', [ProductController::class, 'apiShow']);
    Route::post('/product/destroy/{id}', [ProductController::class, 'apiDestroy']);
    Route::post('/product/destroy-products', [ProductController::class, 'apiDestroyProducts']);
    Route::get('/orders', [AdminController::class, 'apiOrders']);
    // Route::get('/order/{id}', [AdminController::class, 'apiOrderDetail']);
    Route::get('/order/search', [AdminController::class, 'apiOrderSearch']);
    Route::post('/order/to-shipping/{id}', [AdminController::class, 'apiToShipping']);
    Route::post('/order/to-cancel/{id}', [AdminController::class, 'apiToCancel']);
    Route::get('/order/invoice/{id}', [AdminController::class, 'apiOrderDetail']);
});

