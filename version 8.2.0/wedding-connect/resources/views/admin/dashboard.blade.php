@extends('admin.layouts.adminApp')

@section('title', 'Dashboard · Sistema de gestión Yuno 8.2.0')

@section('content')

{{-- TARJETAS DE ESTADÍSTICAS --}}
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

{{-- GRÁFICOS --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="table-container">
            <div class="table-header">
                <h4>Eventos por tipo</h4>
            </div>
            <div style="padding: 2rem;">
                <canvas id="graficoTipos" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="table-container">
            <div class="table-header">
                <h4>Registros por mes</h4>
            </div>
            <div style="padding: 2rem;">
                <canvas id="graficoMeses" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- TABLA ÚLTIMOS REGISTROS --}}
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Gráfico de tipos de evento (dona)
    const ctxTipos = document.getElementById('graficoTipos');
    if (ctxTipos) {
        new Chart(ctxTipos, {
            type: 'doughnut',
            data: {
                labels: @json($porTipo->pluck('label')),
                datasets: [{
                    data: @json($porTipo->pluck('total')),
                    backgroundColor: ['#c9a96e', '#1a1a1a', '#a88a52', '#dc3545', '#198754', '#0d6efd'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { size: 11 } }
                    }
                }
            }
        });
    }

    // Gráfico de registros por mes (barras)
    const ctxMeses = document.getElementById('graficoMeses');
    if (ctxMeses) {
        new Chart(ctxMeses, {
            type: 'bar',
            data: {
                labels: @json($porMes->pluck('label')),
                datasets: [{
                    label: 'Registros',
                    data: @json($porMes->pluck('total')),
                    backgroundColor: '#c9a96e',
                    borderRadius: 0,
                    barThickness: 20,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { ticks: { font: { size: 10 } } }
                }
            }
        });
    }
});
</script>
@endpush