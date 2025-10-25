@extends('layouts.base')

@section('title', 'Iniciar sesión')

@section('content')
<div class="bg-white shadow-2xl rounded-2xl p-8 w-full max-w-md text-center">
    <img src="{{ asset('images/logo_facultad.png') }}" alt="Logo Facultad" class="mx-auto mb-6 w-24 h-24 rounded-full shadow-md">
    <h2 class="text-3xl font-bold text-gray-800 mb-4">Iniciar sesión</h2>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-2 rounded mb-4">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login" class="space-y-4 text-left">
        @csrf
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Registro o Correo</label>
            <input type="text" name="identificador" placeholder="Ej: 202300123 o usuario@facultad.edu"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-1">Contraseña</label>
            <input type="password" name="contrasena" placeholder="********"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-300">
            Ingresar
        </button>
    </form>

    <p class="mt-6 text-gray-600 text-sm">
        ¿No tienes cuenta?
        <a href="/register" class="text-blue-600 hover:underline font-semibold">Regístrate aquí</a>
    </p>
</div>
@endsection
