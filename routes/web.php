<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Registration Routes
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Login Routes
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Dashboard Route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');
