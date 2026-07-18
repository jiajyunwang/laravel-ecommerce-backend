<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\LoginController;

Auth::routes(['register' => false]);

Route::prefix('api')->group(base_path('routes/api.php'));

Route::group(['prefix' => '/admin', 'middleware' => ['auth', 'admin']], function () {
    Route::get('/', [AdminController::class, 'purchaseType'])->name('admin');
    Route::get('/product', [AdminController::class, 'purchaseType']);
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    Route::post('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/{id}/update', [ProductController::class, 'update'])->name('product.update');
    Route::post('/product/to-inactive/{id}', [ProductController::class, 'toInactive'])->name('to-inactive');
    Route::post('/product/to-active/{id}', [ProductController::class, 'toActive'])->name('to-active');
    Route::post('/product/destroy/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    Route::post('/product/destroy-products', [ProductController::class, 'destroyProducts'])->name('destroy.products');
    Route::get('/order', [AdminController::class, 'purchaseType'])->name('admin.order');
    Route::get('/order/order-detail/{id}', [AdminController::class, 'orderDetail'])->name('admin.order.detail');
    Route::get('/order/to-shipping/{id}', [AdminController::class, 'toShipping'])->name('to-shipping');
    Route::get('/order/to-cancel/{id}', [AdminController::class, 'toCancel'])->name('admin.to-cancel');
    Route::post('/order/search', [AdminController::class, 'searchByOrderNumber'])->name('order.search');
    Route::get('/chat/room-list', [AdminController::class, 'fetchRoomList']);
    Route::get('/chat/messages', [AdminController::class, 'fetchRoomMessages']);
});
