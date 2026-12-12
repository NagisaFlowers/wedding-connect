@extends('admin.layouts.app')

@section('title', 'Eventos · Sistema de gestión Yuno')

@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-calendar-event"></i></div>
        <div class="stat-number">{{ $totalEventos }}</div>
        <div class="stat-label">Total Eventos</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-calendar-heart"></i></div>
        <div class="stat-number">{{ $eventosFuturos }}</div>
        <div class="stat-label">Eventos Futuros</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-calendar-day"></i></div>
        <div class="stat-number">{{ $eventosHoy }}</div>
        <div class="stat-label">Eventos Hoy</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
        <div class="stat-number">{{ $eventosPasados }}</div>
        <div class="stat-label">Eventos Pasados</div>
    </div>
</div>

{{-- Calendario --}}
<div class="table-container">
    <div class="table-header">
        <h4>Calendario</h4>
        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <a href="{{ route('admin.eventos', ['mes' => $mes - 1, 'ano' => $ano]) }}" class="calendar-nav-btn">
                <i class="bi bi-chevron-left"></i>
            </a>
            <span style="font-family: 'Playfair Display', serif; font-size: 1rem; letter-spacing: 1px; padding: 0 1rem;">
                @php
                    $meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
                @endphp
                {{ $meses[$mes - 1] }} {{ $ano }}
            </span>
            <a href="{{ route('admin.eventos', ['mes' => $mes + 1, 'ano' => $ano]) }}" class="calendar-nav-btn">
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>

    <div class="calendar-wrapper">
        @php
            $primerDia = \Carbon\Carbon::create($ano, $mes, 1);
            $diasEnMes = $primerDia->daysInMonth;
            $diaInicio = $primerDia->dayOfWeekIso;
            $hoyStr = now()->toDateString();
        @endphp

        <div class="calendar-grid">
            @foreach(['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'] as $dia)
                <div class="calendar-day-name">{{ $dia }}</div>
            @endforeach

            @for($i = 1; $i < $diaInicio; $i++)
                <div class="calendar-day empty"></div>
            @endfor

            @for($dia = 1; $dia <= $diasEnMes; $dia++)
                @php
                    $fecha = sprintf('%04d-%02d-%02d', $ano, $mes, $dia);
                    $eventosDelDia = $eventos->filter(fn($e) => $e->fecha_evento->format('Y-m-d') === $fecha);
                    $esHoy = $fecha === $hoyStr;
                @endphp
                <div class="calendar-day {{ $esHoy ? 'today' : '' }}">
                    <div class="calendar-day-number">{{ $dia }}</div>
                    @foreach($eventosDelDia->take(2) as $evento)
                        @php
                            $estado = 'programado';
                            if ($evento->fecha_evento->format('Y-m-d') < $hoyStr) $estado = 'completado';
                            elseif ($evento->fecha_evento->format('Y-m-d') === $hoyStr) $estado = 'hoy';
                            elseif ($evento->fecha_evento->diffInDays(now()) <= 7) $estado = 'proximo';
                        @endphp
                        <div class="calendar-event {{ $estado }}" title="{{ $evento->nombre }}">
                            {{ $evento->nombre }}
                        </div>
                    @endforeach
                    @if($eventosDelDia->count() > 2)
                        <div class="calendar-event" style="background:transparent;border:none;color:#999;font-size:0.6rem;">
                            +{{ $eventosDelDia->count() - 2 }} más
                        </div>
                    @endif
                </div>
            @endfor
        </div>
    </div>
</div>

{{-- Tabla de eventos con leyenda --}}
<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Lista de eventos</h4>
            <small>Ordenados por fecha</small>
        </div>
        <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; font-size: 0.7rem;">
            <span style="display: flex; align-items: center; gap: 0.4rem;">
                <span style="display: inline-block; width: 12px; height: 12px; background: #f39c12; border-radius: 50%;"></span>
                Hoy
            </span>
            <span style="display: flex; align-items: center; gap: 0.4rem;">
                <span style="display: inline-block; width: 12px; height: 12px; background: #dc3545; border-radius: 50%;"></span>
                Próximo (≤7 días)
            </span>
            <span style="display: flex; align-items: center; gap: 0.4rem;">
                <span style="display: inline-block; width: 12px; height: 12px; background: #198754; border-radius: 50%;"></span>
                Programado
            </span>
            <span style="display: flex; align-items: center; gap: 0.4rem;">
                <span style="display: inline-block; width: 12px; height: 12px; background: #0d6efd; border-radius: 50%;"></span>
                Terminado / Pasado
            </span>
        </div>
    </div>

    @if($eventos->isEmpty())
        <div class="empty-state">
            <i class="bi bi-calendar-x"></i>
            <h5>No hay eventos</h5>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-admin" id="eventosTable">
                <thead>
                    <tr>
                        <th onclick="ordenarTabla(0, 'eventosTable')" style="cursor:pointer;">Fecha</th>
                        <th onclick="ordenarTabla(1, 'eventosTable')" style="cursor:pointer;">Cliente</th>
                        <th onclick="ordenarTabla(2, 'eventosTable')" style="cursor:pointer;">Contacto</th>
                        <th onclick="ordenarTabla(3, 'eventosTable')" style="cursor:pointer;">Tipo</th>
                        <th onclick="ordenarTabla(4, 'eventosTable')" style="cursor:pointer;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($eventos as $e)
                        @php
                            $fechaStr = $e->fecha_evento->format('Y-m-d');
                            $dias = now()->startOfDay()->diffInDays($e->fecha_evento, false);
                            if ($e->fecha_evento->format('Y-m-d') < $hoyStr) {
                                $estado = 'Terminado'; $badgeClass = 'badge-info';
                            } elseif ($e->fecha_evento->format('Y-m-d') === $hoyStr) {
                                $estado = 'Hoy'; $badgeClass = 'badge-warning';
                            } elseif ($dias <= 7) {
                                $estado = 'Próximo'; $badgeClass = 'badge-danger';
                            } else {
                                $estado = 'Programado'; $badgeClass = 'badge-success';
                            }
                        @endphp
                        <tr>
                            <td data-sort="{{ $fechaStr }}"><strong>{{ $e->fecha_evento->format('d/m/Y') }}</strong></td>
                            <td data-sort="{{ strtolower($e->nombre) }}">{{ $e->nombre }}</td>
                            <td data-sort="{{ strtolower($e->correo) }}">
                                <div style="font-size: 0.75rem;">{{ $e->correo }}</div>
                                <div style="font-size: 0.75rem; color:#999;">{{ $e->telefono }}</div>
                            </td>
                            <td data-sort="{{ strtolower($e->tipoEvento->nombre ?? '') }}">{{ $e->tipoEvento->nombre ?? '—' }}</td>
                            <td data-sort="{{ $estado }}">
                                <span class="badge {{ $badgeClass }}">{{ $estado }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection