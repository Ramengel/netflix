<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MovieController\MovieController;
use App\Http\Controllers\Api\ReviewController\ReviewController;
use App\Http\Controllers\Api\UserController\UserController;

Route::prefix('v1')->group(function () {
    Route::prefix('movies')->group(function () {
        Route::get('/', [MovieController::class, 'index']);
        Route::get('/{id}', [MovieController::class, 'show']);
    });

    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/{id}', [UserController::class, 'show']);
    });

    Route::apiResource('reviews', ReviewController::class);
});
