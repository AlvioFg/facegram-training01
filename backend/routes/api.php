<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function(){
    Route::prefix('auth')->group(function() {
        Route::post('register', [\App\Http\Controllers\AuthController::class, 'register']);
    });
});
