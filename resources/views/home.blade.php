<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-black text-light">
    <main class="container py-5 text-center">
        {{-- {{ }} escapa el texto automáticamente: protege contra XSS --}}
        <h1 style="letter-spacing:.3em">{{ strtoupper(config('app.name')) }}</h1>
        <p class="text-secondary">Conexión a la base de datos: <strong>{{ $baseDatos }}</strong></p>
    </main>
</body>
</html>