@extends('layouts.base')

@section('title', 'Panel de Usuario')

@section('content')
<div class="bg-white shadow-lg rounded-2xl p-6 w-full max-w-3xl text-center">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">
        Bienvenido, {{ $usuario->nombre }}
    </h2>
    <p class="text-gray-600 mb-6">Rol: <strong>{{ $usuario->rol->nombre }}</strong></p>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 justify-center">
        {{-- Ejemplo de botones por permisos --}}
        @if($usuario->tienePermiso('ver_materias'))
            <a href="{{ url('/materias') }}" class="bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700 transition">📘 Ver Materias</a>
        @endif

        @if($usuario->tienePermiso('ver_horarios'))
            <a href="{{ url('/horarios') }}" class="bg-green-600 text-white p-3 rounded-xl hover:bg-green-700 transition">🕒 Ver Horarios</a>
        @endif

        @if($usuario->tienePermiso('ver_asistencias'))
            <a href="{{ url('/asistencias') }}" class="bg-yellow-600 text-white p-3 rounded-xl hover:bg-yellow-700 transition">📋 Ver Asistencias</a>
        @endif

        @if($usuario->tienePermiso('gestionar_asistencias'))
            <a href="{{ url('/admin/asistencias') }}" class="bg-red-600 text-white p-3 rounded-xl hover:bg-red-700 transition">⚙️ Gestionar Asistencias</a>
        @endif

        {{-- Puedes seguir agregando más permisos fácilmente --}}
    </div>

    <p class="text-gray-500 mt-8">Solo ves las opciones según tus permisos asignados.</p>
</div>
@endsection