<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// routes/api.php
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{slug}', [CourseController::class, 'show']);

// Tests API (public)
Route::get('/tests', [\App\Http\Controllers\Api\TestController::class, 'index']);
Route::get('/tests/{slug}', [\App\Http\Controllers\Api\TestController::class, 'show']);

// Bundles API (public)
Route::get('/bundles', [\App\Http\Controllers\Api\BundleController::class, 'index']);
Route::get('/bundles/{slug}', [\App\Http\Controllers\Api\BundleController::class, 'show']);
