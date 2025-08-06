<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Acceso Denegado</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-lg p-8 max-w-lg text-center">
        <div class="mx-auto w-24 h-24 flex items-center justify-center bg-red-100 text-red-600 rounded-full mb-6">
            <!-- Icono de candado cerrado -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M12 11c.667 0 1.333 0 2 0m-4 0c.667 0 1.333 0 2 0m0-2a2 2 0 100-4 2 2 0 000 4zm-3 9a5 5 0 0010 0v-4a5 5 0 00-10 0v4z" />
            </svg>
        </div>

        <h1 class="text-4xl font-bold text-gray-800 mb-2">403 - Acceso Denegado</h1>
        <p class="text-gray-600 mb-4">
            {{ $exception->getMessage() ?? 'No tienes los permisos necesarios para acceder a esta página.' }}
        </p>

        <div class="flex justify-center gap-4 mt-6">
            <a href="{{ url()->previous() }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow-md">
                Volver atrás
            </a>

        </div>
    </div>

</body>
</html>
