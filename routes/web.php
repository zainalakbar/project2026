<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('menus', MenuController::class);
    Route::resource('tables', TableController::class);
    Route::get('orders/check-new', [OrderController::class, 'checkNewOrders'])->name('orders.check_new');
    Route::resource('orders', OrderController::class)->only(['index', 'show', 'update']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index'); // Added this line
});

use App\Http\Controllers\Customer\TableSessionController;
use App\Http\Controllers\Customer\MenuOrderController;

// Customer Routes
Route::get('/table/{table_number}', [TableSessionController::class, 'scan'])->name('customer.scan');

Route::name('customer.')->group(function () {
    Route::get('/menu', [MenuOrderController::class, 'index'])->name('menu');
    Route::post('/cart/add', [MenuOrderController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [MenuOrderController::class, 'cart'])->name('cart');
    Route::post('/cart/update', [MenuOrderController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/empty', [MenuOrderController::class, 'emptyCart'])->name('cart.empty');
    Route::post('/checkout', [MenuOrderController::class, 'checkout'])->name('checkout');
    Route::get('/order/{id}/success', [MenuOrderController::class, 'success'])->name('order.success');
});
