<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ItemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Aplikasi Data Inventaris
|--------------------------------------------------------------------------
*/

// Auth routes (public)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (wajib JWT token di header Authorization: Bearer <token>)
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);

    // CRUD Kategori
    Route::apiResource('categories', CategoryController::class);

    // CRUD Item / Barang Inventaris
    Route::apiResource('items', ItemController::class);
});
