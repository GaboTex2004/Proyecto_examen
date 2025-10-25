<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Bitacora;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        // ✅ Obtenemos todos los roles disponibles para el select
        $roles = Rol::all();
        return view('auth.register', compact('roles'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'registro' => 'required|integer|unique:usuarios,registro',
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasena' => 'required|min:6|confirmed',
        ]);

        Usuario::create([
            'registro' => $request->registro,
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->contrasena),
            'rol_id' => null, // por defecto
        ]);

        Bitacora::create([
            'usuario_registro' => $request->registro,
            'accion' => 'REGISTRO',
            'descripcion' => 'El usuario se registró por primera vez.',
        ]);
            // ✅ Autenticar automáticamente después del registro
        //Auth::login();
        // ✅ Redirigir al dashboard o donde desees
        return redirect('/login')->with('success', 'Cuenta creada correctamente.');
    }

    public function login(Request $request)
    {
            $request->validate([
            'identificador' => 'required',
            'contrasena' => 'required',
        ]);

        // Intentar login por correo o por registro
        $usuario = Usuario::where('correo', $request->identificador)
            ->orWhere('registro', $request->identificador)
            ->first();

        if ($usuario && Auth::attempt(['correo' => $usuario->correo, 'password' => $request->contrasena])) {

            // Registrar en bitácora
            Bitacora::create([
                'usuario_registro' => $usuario->registro,
                'accion' => 'LOGIN',
                'descripcion' => 'Inicio de sesión exitoso.',
            ]);
        // Inicia sesión manualmente
        Auth::login($usuario);
            // Si es administrador
        if ($usuario->rol_id == 1) {
                return redirect()->route('admin.dashboard');
            } elseif (is_null($usuario->rol_id)) {
                return redirect()->route('usuario.sindefinir');
            } else {
                return redirect()->route('inicio.usuario');
            }

        return back()->with('error', 'Registro, correo o contraseña incorrectos.');
    }
}
    

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'contrasena_actual' => 'required',
            'nueva_contrasena' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        // Verificar que haya usuario autenticado
        if (!$user) {
            return redirect('/login')->with('error', 'Debes iniciar sesión primero.');
        }

        // Verificar contraseña actual
        if (!Hash::check($request->contrasena_actual, $user->contrasena)) {
            return back()->with('error', 'La contraseña actual no es correcta.');
        }

        // Cambiar la contraseña
        $user->password = Hash::make($request->nueva_contrasena);
        $user->save(); // ✅ Usa save() en lugar de update()

        return back()->with('success', 'Contraseña actualizada correctamente.');
    }
}