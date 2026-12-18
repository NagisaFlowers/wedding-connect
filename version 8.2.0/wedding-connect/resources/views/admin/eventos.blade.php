@extends('admin.layouts.adminApp')

@section('title', 'Eventos · Sistema de gestión Yuno 8.2.0')

@section('content')

{{-- ===== STATS ===== --}}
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

{{-- ===== CALENDARIO ===== --}}
<div class="table-container" style="margin-bottom: 2rem;">
    <div class="table-header">
        <div>
            <h4>Calendario</h4>
            <small>Vista mensual de eventos</small>
        </div>
        <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
            {{-- Leyenda de colores --}}
            <div style="display: flex; gap: 1rem; font-size: 0.7rem; flex-wrap: wrap; margin-right: 1rem;">
                <span style="display: flex; align-items: center; gap: 0.3rem;">
                    <span style="width: 10px; height: 10px; background: #f39c12; border-radius: 50%;"></span> Hoy
                </span>
                <span style="display: flex; align-items: center; gap: 0.3rem;">
                    <span style="width: 10px; height: 10px; background: #dc3545; border-radius: 50%;"></span> Próximo
                </span>
                <span style="display: flex; align-items: center; gap: 0.3rem;">
                    <span style="width: 10px; height: 10px; background: #198754; border-radius: 50%;"></span> Programado
                </span>
                <span style="display: flex; align-items: center; gap: 0.3rem;">
                    <span style="width: 10px; height: 10px; background: #0d6efd; border-radius: 50%;"></span> Terminado
                </span>
            </div>

            {{-- Navegación de mes --}}
            <a href="{{ route('admin.eventos', ['mes' => $mes - 1, 'ano' => $ano]) }}" class="calendar-nav-btn">
                <i class="bi bi-chevron-left"></i>
            </a>
            <span style="font-family: 'Playfair Display', serif; font-size: 1rem; letter-spacing: 1px; padding: 0 1rem; font-weight: 500;">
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
                        <div class="calendar-event {{ $estado }}" title="{{ $evento->nombre }} ({{ $evento->tipoEvento->nombre ?? 'Sin tipo' }})">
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

{{-- ===== TABLA DE EVENTOS ===== --}}
<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Lista de eventos</h4>
            <small>Ordenados por fecha</small>
        </div>
        <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="buscadorEventos" placeholder="Buscar cliente, email, tipo...">
            </div>
            <div style="display: flex; gap: 0.3rem; flex-wrap: wrap;" id="filtrosEventos">
                <button type="button" class="btn-outline-admin filtro-evento active" data-filtro="todos">
                    Todos
                </button>
                <button type="button" class="btn-outline-admin filtro-evento" data-filtro="hoy">
                    Hoy
                </button>
                <button type="button" class="btn-outline-admin filtro-evento" data-filtro="proximo">
                    Próximos
                </button>
                <button type="button" class="btn-outline-admin filtro-evento" data-filtro="programado">
                    Programados
                </button>
                <button type="button" class="btn-outline-admin filtro-evento" data-filtro="terminado">
                    Terminados
                </button>
            </div>
        </div>
    </div>

    @if($eventos->isEmpty())
        <div class="empty-state">
            <i class="bi bi-calendar-x"></i>
            <h5>No hay eventos</h5>
            <p>Los eventos aparecerán cuando los clientes se registren.</p>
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
                        <th onclick="ordenarTabla(4, 'eventosTable')" style="cursor:pointer;">Días Restantes</th>
                        <th onclick="ordenarTabla(5, 'eventosTable')" style="cursor:pointer;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($eventos as $e)
                        @php
                            $fechaStr = $e->fecha_evento->format('Y-m-d');
                            $dias = now()->startOfDay()->diffInDays($e->fecha_evento, false);

                            if ($e->fecha_evento->format('Y-m-d') < $hoyStr) {
                                $estado = 'Terminado'; $badgeClass = 'badge-info';
                                $estadoFiltro = 'terminado';
                                $diasTexto = 'Finalizado';
                            } elseif ($e->fecha_evento->format('Y-m-d') === $hoyStr) {
                                $estado = 'Hoy'; $badgeClass = 'badge-warning';
                                $estadoFiltro = 'hoy';
                                $diasTexto = '¡HOY!';
                            } elseif ($dias <= 7) {
                                $estado = 'Próximo'; $badgeClass = 'badge-danger';
                                $estadoFiltro = 'proximo';
                                $diasTexto = $dias . ' días';
                            } else {
                                $estado = 'Programado'; $badgeClass = 'badge-success';
                                $estadoFiltro = 'programado';
                                $diasTexto = $dias . ' días';
                            }
                        @endphp
                        <tr class="fila-evento" data-estado="{{ $estadoFiltro }}">
                            <td data-sort="{{ $fechaStr }}"><strong>{{ $e->fecha_evento->format('d/m/Y') }}</strong></td>
                            <td data-sort="{{ strtolower($e->nombre) }}">{{ $e->nombre }}</td>
                            <td data-sort="{{ strtolower($e->correo) }}">
                                <div style="font-size: 0.75rem;">{{ $e->correo }}</div>
                                <div style="font-size: 0.75rem; color:#999;">{{ $e->telefono }}</div>
                            </td>
                            <td data-sort="{{ strtolower($e->tipoEvento->nombre ?? '') }}">{{ $e->tipoEvento->nombre ?? '—' }}</td>
                            <td data-sort="{{ $dias }}" style="font-weight: 500;">
                                @if($estadoFiltro === 'hoy')
                                    <span style="color:#f39c12; font-weight: bold;">¡HOY!</span>
                                @elseif($estadoFiltro === 'terminado')
                                    <span style="color:#999;">Finalizado</span>
                                @else
                                    {{ $diasTexto }}
                                @endif
                            </td>
                            <td data-sort="{{ $estado }}">
                                <span class="badge {{ $badgeClass }}">{{ $estado }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="sinResultadosEventos" class="empty-state" style="display: none;">
            <i class="bi bi-search"></i>
            <h5>No se encontraron eventos</h5>
            <p>Intenta con otros filtros.</p>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const buscador = document.getElementById('buscadorEventos');
    const filtros = document.querySelectorAll('.filtro-evento');
    const filas = document.querySelectorAll('.fila-evento');
    const sinResultados = document.getElementById('sinResultadosEventos');

    let filtroActual = 'todos';
    let busquedaActual = '';

    function aplicarFiltros() {
        let visibles = 0;

        filas.forEach(fila => {
            const estado = fila.dataset.estado;
            const texto = fila.textContent.toLowerCase();

            const pasaFiltro = filtroActual === 'todos' || estado === filtroActual;
            const pasaBusqueda = !busquedaActual || texto.includes(busquedaActual);

            if (pasaFiltro && pasaBusqueda) {
                fila.style.display = '';
                visibles++;
            } else {
                fila.style.display = 'none';
            }
        });

        if (sinResultados) {
            sinResultados.style.display = visibles === 0 ? 'block' : 'none';
        }
    }

    if (buscador) {
        buscador.addEventListener('input', function () {
            busquedaActual = this.value.toLowerCase().trim();
            aplicarFiltros();
        });
    }

    filtros.forEach(btn => {
        btn.addEventListener('click', function () {
            filtros.forEach(b => {
                b.classList.remove('active');
                b.style.background = '';
                b.style.color = '';
            });
            this.classList.add('active');
            this.style.background = '#1a1a1a';
            this.style.color = '#fff';
            filtroActual = this.dataset.filtro;
            aplicarFiltros();
        });
    });

    // Marcar filtro "Todos" como activo al inicio
    const btnTodos = document.querySelector('[data-filtro="todos"]');
    if (btnTodos) {
        btnTodos.style.background = '#1a1a1a';
        btnTodos.style.color = '#fff';
    }
});
</script>
@endpush