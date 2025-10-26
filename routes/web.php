<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// muestra la ruta por defecto
Route::get('/', function () {
    return view('auth.login');
});

// ruta para login de usuario
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ruta para registro de usuarios
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// ruta del usuario
Route::get('/dashboard', function () {
    return view('dashboard.dashboard');
})->middleware('auth')->name('dashboard');


