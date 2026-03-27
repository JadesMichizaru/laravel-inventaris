<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\LogoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;

Route::post('/register', RegisterController::class);
Route::post('/login', LoginController::class);

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/me', [UserController::class, 'me']);
    Route::delete('/logout/{id}', [LogoutController::class, 'logout']);
    Route::put('/user/update/{id}', [UserController::class, 'update']);
    Route::apiResource('/categories', CategoryController::class);
    Route::apiResource('/products', ProductController::class);
    Route::apiResource('/suppliers', SupplierController::class);
});
