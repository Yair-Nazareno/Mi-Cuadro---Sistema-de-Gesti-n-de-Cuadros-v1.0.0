<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\CuadroController;
use Illuminate\Support\Facades\Route;

//Rutas publicas
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

//Rutas protegidas
Route::middleware('auth:api')->prefix('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get(  'me',      [AuthController::class, 'me']);

});

Route::middleware('auth:api')->group(function () {
    Route::get('cuadros',      [CuadroController::class, 'index']);
    Route::post('cuadros',     [CuadroController::class, 'store']);
    Route::get('cuadros/{id}', [CuadroController::class, 'show']);
    Route::patch('cuadros/{id}', [CuadroController::class, 'update']);
    Route::delete('cuadros/{id}',  [CuadroController::class, 'destroy']);
});
