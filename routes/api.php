<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UrlController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public Routes
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/login',fn() =>response()->json(['message' => 'Please log in .'], 401))->name('login');


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/shorten', [UrlController::class, 'store']);
    Route::get('/url_index', [UrlController::class, 'index']);
    Route::get('/redirect/{code}', [UrlController::class, 'redirect']);
});
