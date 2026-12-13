<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sin conexión · Cristina Gallo</title>
    <meta name="robots" content="noindex, nofollow">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">

    {{-- CSS propio --}}
    <link rel="stylesheet" href="{{ asset('errors/css/db.css') }}">
</head>
<body>

    <div class="db-error-card">

        <div class="warning-banner">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <p>Servicio temporalmente no disponible</p>
        </div>

        <div class="question-icon">?</div>

        <h1>No hay conexión</h1>

        <p class="description">
            Disculpa las molestias, pero no pudimos conectar con el servidor.
            Por favor, inténtalo de nuevo en unos momentos.
        </p>

        <div class="divider"></div>

        <button type="button" class="btn-retry">
            Reintentar
        </button>

        <a href="{{ url('/index') }}" class="btn-home">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>

    </div>

    {{-- JS propio --}}
    <script src="{{ asset('errors/js/db.js') }}"></script>

</body>
</html>