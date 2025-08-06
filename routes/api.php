<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\QueueController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Admin only routes
    Route::post('/queues/next', [QueueController::class, 'next']);
    Route::post('/queues/prev', [QueueController::class, 'prev']);
});

// Public queue routes
Route::get('/queues', [QueueController::class, 'index']);
Route::get('/queues/current', [QueueController::class, 'current']);
Route::post('/queues', [QueueController::class, 'store']);
Route::get('/queues/{id}', [QueueController::class, 'show']);
Route::put('/queues/{id}', [QueueController::class, 'update']);
Route::delete('/queues/{id}', [QueueController::class, 'destroy']);
