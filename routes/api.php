<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('login', [AuthController::class, 'login'])->name('login');
Route::apiResource('products', ProductController::class)
    ->only(['index', 'show']);
Route::apiResource('orders', OrderController::class)
    ->middleware('auth:sanctum');
Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');