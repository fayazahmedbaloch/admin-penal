<?php

use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\DesignApiController;
use App\Http\Controllers\Api\DesignCategoryApiController;
use App\Http\Controllers\Api\ProductSizeApiController;
use App\Http\Controllers\Api\ColorApiController;
use Illuminate\Support\Facades\Route;

// Public APIs (Mobile App)
Route::post('/orders/create', [OrderApiController::class, 'create']);
Route::get('/orders', [OrderApiController::class, 'index']);
Route::get('/orders/{order}', [OrderApiController::class, 'show']);

// Designs
Route::get('/designs', [DesignApiController::class, 'index']);
Route::get('/designs/featured', [DesignApiController::class, 'featured']);
Route::get('/designs/product/{productType}', [DesignApiController::class, 'byProductType']);
Route::get('/designs/{design}', [DesignApiController::class, 'show']);

// Design Categories
Route::get('/design-categories', [DesignCategoryApiController::class, 'index']);
Route::get('/design-categories/{designCategory}', [DesignCategoryApiController::class, 'show']);

// Product Meta
Route::get('/product-sizes', [ProductSizeApiController::class, 'index']);
Route::get('/colors', [ColorApiController::class, 'index']);

// Protected APIs (Admin)
Route::middleware('auth:sanctum')->group(function () {
    Route::put('/orders/{order}/status', [OrderApiController::class, 'updateStatus']);
});
