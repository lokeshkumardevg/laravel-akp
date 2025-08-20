<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/v1/auth/login', [AuthController::class, 'loginUser']);

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('purchased-courses',[UserController::class,'purchasedCourse']);
    Route::get('get-profile',[UserController::class,'getProfile']);
    Route::get('get-playlist/{id}',[UserController::class,'getPlaylist']);
    
});