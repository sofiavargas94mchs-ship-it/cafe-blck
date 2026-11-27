<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class=" bg-black text-light">
<main class="container py-5" style="max-width:420px">
    <h1 class="h4 text-center mb-4" style="letter-spacing:.3em">
        {{ strtoupper(config('app.name')) }}
    </h1>

    <form method="POST" action="{{ route('login.store') }}" novalidate>
        {{-- @csrf: token que prueba que el formulario viene de tu sitio --}}
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Correo</label>
            {{-- old() conserva lo escrito si hubo error --}}
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="form-control bg-dark text-light @error('email') is-invalid @enderror"
                   autocomplete="username" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" id="password" name="password"
                   class="form-control bg-dark text-light @error('password') is-invalid @enderror"
                   autocomplete="current-password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="recordar" name="recordar" value="1">
            <label class="form-check-label" for="recordar">Mantener sesión iniciada</label>
        </div>

        <button type="submit" class="btn btn-light w-100"> Ingresar</button>
    </form>
</main>
</body>
</html>