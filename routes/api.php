<?php

use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 1. Route Login dan register publik
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// 2. Route yang diproteksi pakai jwt
Route::middleware('auth:api')->group(function () {
    // Route login dan register

    Route::get('me', [AuthController::class, 'me']);
    // Route CRUD Student
    Route::apiResource('students', StudentController::class);

    // Route Logout
    Route::post('logout', [AuthController::class, 'logout']);

});
