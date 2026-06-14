<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AlbumApiController;

// API 11: Ruta pública para obtener el token
Route::post('/token', [AuthController::class, 'getToken']);

// Rutas protegidas (Las usaremos en los siguientes pasos)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/albums', [AlbumApiController::class, 'index']);
    Route::post('/albums', [AlbumApiController::class, 'store']);
    Route::get('/albums/{id}', [AlbumApiController::class, 'show']);
    Route::delete('/albums/{id}', [AlbumApiController::class, 'destroy']);
});