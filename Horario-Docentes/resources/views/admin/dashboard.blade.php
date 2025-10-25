@extends('layouts.base')

@section('title', 'Panel de Administrador')

@section('content')
<div class="bg-white shadow-2xl rounded-2xl p-8 w-full max-w-2xl text-center">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Bienvenido, Administrador</h2>
    <p class="text-gray-600 mb-8">Selecciona una de las siguientes opciones:</p>

    <div class="grid grid-cols-2 gap-6">
        <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-300">
            Materias
        </button>
        <button class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition duration-300">
            Grupos
        </button>
        <button class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg transition duration-300">
            Horarios
        </button>
        <button class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-3 rounded-lg transition duration-300">
            Bitácora
        </button>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="mt-10">
        @csrf
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg">
            Cerrar sesión
        </button>
    </form>
</div>
@endsection