<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/login-custom', [AuthController::class, 'login'])->name('login.custom');
Route::get('/dashboard', function () {
    return view('dashboard');
});

