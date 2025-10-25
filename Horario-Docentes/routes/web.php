<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


// Página de login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Registro
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Cambio de contraseña
Route::get('/password/change', [AuthController::class, 'showChangePassword'])->name('password.change');
Route::post('/password/change', [AuthController::class, 'changePassword'])->name('password.update');

// Cerrar sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirección principal
Route::get('/', function () {
    return redirect('/login');
});

// Dashboard (si lo tienes)
//Route::get('/dashboard', function () {
//   return view('dashboard');
//})->name('dashboard');
