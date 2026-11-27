<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-black text-light">
<main class="container py-5">
    <h1 class="h4" style="letter-spacing:.2em">PANEL ADMINISTRATIVO</h1>

    {{-- auth()->user() es la persona con sesión activa --}}
    <p class="text-secondary mb-4">
        Hola, <strong>{{ auth()->user()->name }}</strong>
        · Rol: <strong>{{ auth()->user()->role->nombre }}</strong>
    </p>

    blade
    <p class="text-secondary mb-4">
        <strong>Correo:</strong> {{ auth()->user()->email }}<br>
        <strong>ultimo acceso</strong> {{ auth()->user()->ultimo_acceso?->format('d/m/Y H:i') }}
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
    </form>
</main>
</body>
</html>