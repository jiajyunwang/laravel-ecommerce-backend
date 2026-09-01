<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;

Route::prefix('api')->group(base_path('routes/api.php'));

Route::group(['prefix' => '/admin', 'middleware' => ['auth', 'admin']], function () {
    Route::get('/', [AdminController::class, 'purchaseType'])->name('admin');
    Route::get('/product', [AdminController::class, 'purchaseType']);
    Route::get('/order', [AdminController::class, 'purchaseType'])->name('admin.order');
    Route::get('/order/order-detail/{id}', [AdminController::class, 'orderDetail'])->name('admin.order.detail');
    Route::get('/order/to-shipping/{id}', [AdminController::class, 'toShipping'])->name('to-shipping');
    Route::get('/order/to-cancel/{id}', [AdminController::class, 'toCancel'])->name('admin.to-cancel');
    Route::post('/order/search', [AdminController::class, 'searchByOrderNumber'])->name('order.search');
    Route::get('/chat/room-list', [AdminController::class, 'fetchRoomList']);
    Route::get('/chat/messages', [AdminController::class, 'fetchRoomMessages']);
});
