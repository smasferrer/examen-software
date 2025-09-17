<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\ClientApiController;

Route::get('/ping', fn() => response()->json(['pong' => true])); 

Route::post('/login',  [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('usuarios',  UserApiController::class);
    Route::apiResource('productos', ProductApiController::class);
    Route::apiResource('clientes',  ClientApiController::class);

    Route::post('/logout', [AuthController::class, 'logout']);
});

