<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de gestión Yuno 8.2.0 · Panel</title>
    <meta name="robots" content="noindex, nofollow">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">

    {{-- CSS propio del panel --}}
    <link rel="stylesheet" href="{{ asset('admin/css/panel.css') }}">
</head>
<body class="admin-panel-body">

    {{-- TOPBAR --}}
    <div class="topbar">
        <div class="brand">
            <span class="icon">✦</span>
            Sistema de gestión Yuno 8.2.0 · Admin
        </div>
        <div class="user-area">
            <span class="user-name">
                <strong>{{ Auth::user()->nombre_completo ?? Auth::user()->username }}</strong>
            </span>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Cerrar sesión</button>
            </form>
        </div>
    </div>

    {{-- CONTENIDO --}}
    <div class="content">
        <div class="page-header">
            <p class="tagline">Solicitudes de cotización</p>
            <h1>Registros de clientes</h1>
            <div class="divider"></div>
            <p class="count">
                <strong>{{ $totalClientes }}</strong> {{ $totalClientes === 1 ? 'registro' : 'registros' }}
            </p>
        </div>

        @if ($clientes->isEmpty())
            <div class="empty-state">
                <span class="icon"><i class="bi bi-inbox"></i></span>
                <h3>Aún no hay registros</h3>
                <p>Cuando un cliente envíe el formulario, aparecerá aquí.</p>
            </div>
        @else
            <div class="table-wrapper">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Contacto</th>
                                <th>Evento</th>
                                <th>Mensaje</th>
                                <th>Registrado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clientes as $cliente)
                                <tr>
                                    <td>
                                        <div class="client-name">{{ $cliente->nombre }}</div>
                                        <div class="client-id">#{{ str_pad($cliente->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </td>
                                    <td>
                                        <span class="contact-line">
                                            <a href="mailto:{{ $cliente->correo }}">{{ $cliente->correo }}</a>
                                        </span>
                                        <span class="contact-line">
                                            <a href="tel:+52{{ $cliente->telefono }}">+52 {{ $cliente->telefono }}</a>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="event-badge">{{ $cliente->tipoEvento->nombre ?? 'Sin tipo' }}</span>
                                        <span class="event-date">
                                            {{ $cliente->fecha_evento ? $cliente->fecha_evento->format('d M Y') : 'Sin fecha' }}
                                        </span>
                                    </td>
                                    <td class="message-cell">
                                        {{ $cliente->mensaje ?: '—' }}
                                    </td>
                                    <td class="date-cell">
                                        {{ $cliente->fecha_registro ? $cliente->fecha_registro->format('d/m/Y') : '—' }}
                                        <br>
                                        <small style="color:#ccc;">{{ $cliente->fecha_registro ? $cliente->fecha_registro->format('H:i') : '' }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pagination-wrapper">
                {{ $clientes->links() }}
            </div>
        @endif
    </div>

    {{-- JS propio del panel --}}
    <script src="{{ asset('admin/js/panel.js') }}"></script>
</body>
</html>