<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\DocenteController;
use App\Http\Controllers\Admin\HorarioController;
use App\Http\Controllers\Admin\GrupoController;
use App\Http\Controllers\Admin\MateriaController;
use App\Http\Controllers\Admin\AsistenciaController;

/*
|--------------------------------------------------------------------------
| RUTAS DE AUTENTICACIÓN
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/password/change', [AuthController::class, 'showChangePassword'])->name('password.change');
Route::post('/password/change', [AuthController::class, 'changePassword'])->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect('/login');
});


/*
|--------------------------------------------------------------------------
| RUTAS DEL PANEL ADMINISTRADOR
|--------------------------------------------------------------------------
|
| Solo accesibles para usuarios autenticados y con rol_id = 1
|
*/
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware('auth');

Route::get('/usuario/inicio', function () {
    return view('usuario.inicio');
})->name('inicio.usuario')->middleware('auth');

Route::get('/usuario/sin-definir', function () {
    return view('usuario.sindefinir');
})->name('usuario.sindefinir')->middleware('auth');
// Dashboard (si lo tienes)
//Route::get('/dashboard', function () {
//   return view('dashboard');
//})->name('dashboard');
