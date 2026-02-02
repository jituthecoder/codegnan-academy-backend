<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// routes/web.php
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TestController;
use App\Http\Controllers\Auth\LoginController;

// Minimal web auth (login/logout) so middleware can redirect to route('login')
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware(['auth','role:admin'])->group(function () {
    // Admin dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Courses (existing)
    Route::resource('courses', CourseController::class)
        ->names('admin.courses');

    // Tests (admin)
    Route::resource('tests', TestController::class)
        ->names('admin.tests');

    // Bundles (admin)
    Route::resource('bundles', \App\Http\Controllers\Admin\BundleController::class)
        ->names('admin.bundles');
});
