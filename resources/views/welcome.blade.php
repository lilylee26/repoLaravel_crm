<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a CRM Ferravi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100">
    <div class="text-center mt-24">
        <h1 class="text-3xl font-bold text-gray-700">Bienvenido al CRM Ferravi</h1>
        <a href="{{ route('login') }}" class="text-blue-600 underline mt-4 inline-block">Iniciar sesión</a>
    </div>
</body>
</html>
