<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Registro</h2>
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label>Registro</label>
                <input type="number" name="registro" class="border w-full p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" class="border w-full p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label>Correo</label>
                <input type="email" name="correo" class="border w-full p-2 rounded" required>
            </div>



            <div class="mb-4">
                <label>Contraseña</label>
                <input type="password" name="contrasena" class="border w-full p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label>Confirmar Contraseña</label>
                <input type="password" name="contrasena_confirmation" class="border w-full p-2 rounded" required>
            </div>

            <button type="submit" class="bg-green-500 text-white w-full py-2 rounded hover:bg-green-600">
                Registrarse
            </button>
        </form>
    </div>
</body>
</html>