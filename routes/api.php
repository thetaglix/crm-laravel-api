<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;

// Meta Data - starting
use App\Http\Controllers\Api\IndustryController;
// Meta Data - ending

// Items - starting
use App\Http\Controllers\Api\SolutionController;
use App\Http\Controllers\Api\AppController;
use App\Http\Controllers\Api\ModuleController;
// Items - ending


Route::post('/login', [AuthController::class, 'login']);



Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Meta Data - starting
    Route::crud('industries', IndustryController::class);
    // Meta Data - ending

    // Items - starting
    Route::crud('apps', AppController::class);
    Route::crud('solutions', SolutionController::class);
    Route::crud('modules', ModuleController::class);
    // Items - ending
});
