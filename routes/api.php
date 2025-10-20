<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\CustomertthController;
use App\Http\Controllers\Api\CustomertthDetailController;
use App\Http\Controllers\Api\MobileConfigController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/product/{id}', [ProductController::class, 'index']);
Route::apiResource('/products', ProductController::class);

Route::get('/initdata', [MobileConfigController::class, 'index']);
// Route::apiResource('/customers', CustomerController::class);
Route::get('/customerstth/{id}', [CustomertthController::class, 'index']);
// Route::apiResource('/customertth-details', CustomertthDetailController::class);
// Route::apiResource('/mobile-config', MobileConfigController::class);
Route::post('/confirm', [CustomerTTHController::class, 'update']);