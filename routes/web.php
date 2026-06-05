<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('products', ProductController::class);
Route::resource('customers', CustomerController::class);
Route::resource('inventory', InventoryMovementController::class)
    ->parameters(['inventory' => 'inventory'])
    ->only(['index', 'create', 'store', 'destroy']);
