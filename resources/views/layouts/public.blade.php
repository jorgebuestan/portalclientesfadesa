<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Registro de Transportista' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex items-center justify-center min-h-screen">
        <div class="w-full max-w-3xl bg-white shadow-md rounded p-6">
            {{ $slot }}
        </div>
    </div>

    @livewireScripts
</body>
</html>