<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function(){
    Route::prefix('auth')->group(function() {
        Route::post('register', [\App\Http\Controllers\AuthController::class, 'register']);
        Route::post('login', [\App\Http\Controllers\AuthController::class, 'login']);
        Route::post('logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth:sanctum');
    });

    Route::middleware('auth:sanctum')->group(function() {
        Route::post('posts', [\App\Http\Controllers\PostController::class, 'create']);
        Route::DELETE('posts/{id}', [\App\Http\Controllers\PostController::class, 'destroy']);
        Route::get('posts', [\App\Http\Controllers\PostController::class, 'index']);

        Route::POST('/users/{username}/follow', [\App\Http\Controllers\FollowController::class, 'follow']);
        Route::delete('/users/{username}/unfollow', [\App\Http\Controllers\FollowController::class, 'unfollow']);
        Route::get('/users/{username}/following', [\App\Http\Controllers\FollowController::class, 'index']);

        Route::put('/users/{username}/accept', [\App\Http\Controllers\FollowController::class, 'accept']);
        Route::get('/users/{username}/followers', [\App\Http\Controllers\FollowController::class, 'followers']);
    });
});
