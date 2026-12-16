<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderBoardController;
use App\Http\Controllers\TableAvailabilityController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/tables/availability', TableAvailabilityController::class)->name('tables.availability');
Route::get('/orders/live', OrderBoardController::class)->name('orders.live');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'show'])->name('show');
    Route::post('/items', [CartController::class, 'store'])->name('store');
    Route::patch('/items/{key}', [CartController::class, 'update'])
        ->name('update')->where('key', '[a-f0-9]{32}');
    Route::delete('/items/{key}', [CartController::class, 'destroy'])
        ->name('destroy')->where('key', '[a-f0-9]{32}');
});
