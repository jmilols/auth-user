<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['message' => 'CSRF cookie set']);
});

Route::post('/api/signup', [AuthController::class, 'signup']);
Route::post('/api/login', [AuthController::class, 'login']);
Route::post('/api/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::get('/api/verify-email/{token}', [AuthController::class, 'verifyEmail']);
Route::post('/api/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/api/reset-password', [AuthController::class, 'resetPassword']);
Route::get('/api/user', [AuthController::class, 'getUser'])->middleware('auth');

Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
