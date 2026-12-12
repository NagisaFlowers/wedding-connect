@extends('admin.layouts.app')

@section('title', 'Dashboard · Sistema de gestión Yuno')

@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div class="stat-number">{{ $totalClientes }}</div>
        <div class="stat-label">Clientes Totales</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-heart-fill"></i></div>
        <div class="stat-number">{{ $tiposEvento }}</div>
        <div class="stat-label">Tipos de Eventos</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
        <div class="stat-number">
            {{ $proximoEvento ? $proximoEvento->fecha_evento->format('d/m/Y') : '--' }}
        </div>
        <div class="stat-label">Próximo Evento</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-calendar-date"></i></div>
        <div class="stat-number">
            {{ $ultimoEvento ? $ultimoEvento->fecha_evento->format('d/m/Y') : '--' }}
        </div>
        <div class="stat-label">Último Evento</div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Últimos registros</h4>
            <small>10 clientes más recientes</small>
        </div>
        <a href="{{ route('admin.clientes') }}" class="btn-outline-admin">
            <i class="bi bi-eye"></i> Ver Todos
        </a>
    </div>

    @if($clientesDashboard->isEmpty())
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>No hay clientes registrados</h5>
            <p>Los clientes aparecerán aquí cuando envíen el formulario.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-admin" id="tablaDashboard">
                <thead>
                    <tr>
                        <th onclick="ordenarTabla(0)" style="cursor:pointer;">#</th>
                        <th onclick="ordenarTabla(1)" style="cursor:pointer;">Nombre</th>
                        <th onclick="ordenarTabla(2)" style="cursor:pointer;">Email</th>
                        <th onclick="ordenarTabla(3)" style="cursor:pointer;">Teléfono</th>
                        <th onclick="ordenarTabla(4)" style="cursor:pointer;">Evento</th>
                        <th onclick="ordenarTabla(5)" style="cursor:pointer;">Fecha Evento</th>
                        <th onclick="ordenarTabla(6)" style="cursor:pointer;">Registro</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientesDashboard as $c)
                        <tr>
                            <td data-sort="{{ $c->id }}"><span class="badge badge-primary">#{{ $c->id }}</span></td>
                            <td data-sort="{{ strtolower($c->nombre) }}"><strong>{{ $c->nombre }}</strong></td>
                            <td data-sort="{{ strtolower($c->correo) }}">{{ $c->correo }}</td>
                            <td data-sort="{{ $c->telefono }}">{{ $c->telefono }}</td>
                            <td data-sort="{{ strtolower($c->tipoEvento->nombre ?? '') }}">{{ $c->tipoEvento->nombre ?? '—' }}</td>
                            <td data-sort="{{ $c->fecha_evento->format('Y-m-d') }}">{{ $c->fecha_evento->format('d/m/Y') }}</td>
                            <td data-sort="{{ $c->fecha_registro }}">{{ $c->fecha_registro->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection