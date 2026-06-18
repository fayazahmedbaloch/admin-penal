<?php

use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\DesignApiController;
use App\Http\Controllers\Api\ProductTypeApiController;
use App\Http\Controllers\Api\ProductSizeApiController;
use App\Http\Controllers\Api\ColorApiController;

use Illuminate\Support\Facades\Route;

// Public APIs (Mobile App)
Route::post('/orders/create', [OrderApiController::class, 'create']);
Route::get('/orders', [OrderApiController::class, 'index']);
Route::get('/orders/{order}', [OrderApiController::class, 'show']);

Route::get('/product-types', [ProductTypeApiController::class, 'index']);
Route::get('/product-types/{productType}', [ProductTypeApiController::class, 'show']);

// Designs
Route::get('/designs', [DesignApiController::class, 'index']);
Route::get('/designs/featured', [DesignApiController::class, 'featured']);
Route::get('/designs/product/{productType}', [DesignApiController::class, 'byProductType']);
Route::get('/designs/{design}', [DesignApiController::class, 'show']);

// Product Types
Route::get('/product-types', [ProductTypeApiController::class, 'index']);
Route::get('/product-types/{productType}', [ProductTypeApiController::class, 'show']);

// Product Meta
Route::get('/product-sizes', [ProductSizeApiController::class, 'index']);
Route::get('/colors', [ColorApiController::class, 'index']);

// Protected APIs (Admin)
// Route::middleware('auth:sanctum')->group(function () {
    Route::put('/orders/{order}/status', [OrderApiController::class, 'updateStatus']);
    Route::get('/getorders/{order_number}/status', [OrderApiController::class, 'getStatus']);
// });
