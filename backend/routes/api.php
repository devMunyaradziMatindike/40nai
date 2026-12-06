<?php

use App\Http\Controllers\Api\AccessoryController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PhoneController;
use App\Http\Controllers\Api\PlanController;
use Illuminate\Support\Facades\Route;

Route::get('/phones', [PhoneController::class, 'index']);
Route::get('/phones/{slug}', [PhoneController::class, 'show']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);

Route::get('/accessories', [AccessoryController::class, 'index']);
Route::get('/accessories/{slug}', [AccessoryController::class, 'show']);

Route::get('/plans', [PlanController::class, 'index']);
Route::get('/plans/{slug}', [PlanController::class, 'show']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
