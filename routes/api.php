<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Akses Tanpa Login / Tanpa Token)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{media}', [MediaController::class, 'show']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Wajib JWT Bearer Token - Semua Role yang Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {
    // Endpoint Wajib Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Fitur User & Koleksi Media (Many-to-Many)
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::get('/users/{user}/collection', [UserController::class, 'collection']);
    Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
    Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);

    /*
    |----------------------------------------------------------------------
    | CREATOR STUDIO ROUTES (Wajib JWT Token + Role: creator)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:creator')->group(function () {
        Route::get('/creator/studio', [MediaController::class, 'studio']);
        Route::post('/creator/media', [MediaController::class, 'store']);
        Route::match(['put', 'patch'], '/creator/media/{media}', [MediaController::class, 'update']);
        Route::delete('/creator/media/{media}', [MediaController::class, 'destroy']);
    });
});
