@extends('admin.layouts.app')

@section('title', 'Reportes · Sistema de gestión Yuno')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-pie-chart"></i></div>
        <div class="stat-number">{{ $reportesStats->count() }}</div>
        <div class="stat-label">Tipos Distintos</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div class="stat-number">{{ $totalClientes }}</div>
        <div class="stat-label">Total Clientes</div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h4>Distribución por tipo de evento</h4>
    </div>
    <div style="padding: 2rem;">
        <canvas id="graficoBarras" style="max-height:400px;"></canvas>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h4>Detalle</h4>
    </div>
    <div class="table-responsive">
        <table class="table-admin" id="reportesTable">
            <thead>
                <tr>
                    <th>Tipo de Evento</th>
                    <th>Cantidad</th>
                    <th>Porcentaje</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportesStats as $r)
                    <tr>
                        <td><strong>{{ $r['nombre'] }}</strong></td>
                        <td>{{ $r['cantidad'] }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:1rem;">
                                <div style="flex:1;background:#f5f4f0;height:6px;position:relative;">
                                    <div style="position:absolute;left:0;top:0;height:100%;width:{{ $r['porcentaje'] }}%;background:#c9a96e;"></div>
                                </div>
                                <span style="font-size:0.75rem;color:#888;min-width:50px;text-align:right;">
                                    {{ number_format($r['porcentaje'], 1) }}%
                                </span>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-md-6">
        <div class="table-container">
            <div class="table-header"><h4>Próximos Eventos</h4></div>
            <div style="padding: 1rem 2rem;">
                @forelse($proximosEventos as $e)
                    <div style="display:flex;justify-content:space-between;padding:0.75rem 0;border-bottom:1px solid #f5f4f0;">
                        <div>
                            <strong>{{ $e->nombre }}</strong><br>
                            <small style="color:#999;">{{ $e->tipoEvento->nombre ?? '—' }}</small>
                        </div>
                        <span class="badge badge-primary">{{ $e->fecha_evento->format('d/m/Y') }}</span>
                    </div>
                @empty
                    <p style="color:#999;text-align:center;padding:2rem 0;">Sin eventos próximos</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="table-container">
            <div class="table-header"><h4>Últimos Registros</h4></div>
            <div style="padding: 1rem 2rem;">
                @forelse($ultimosClientes as $c)
                    <div style="display:flex;justify-content:space-between;padding:0.75rem 0;border-bottom:1px solid #f5f4f0;">
                        <div>
                            <strong>{{ $c->nombre }}</strong><br>
                            <small style="color:#999;">{{ $c->tipoEvento->nombre ?? '—' }}</small>
                        </div>
                        <span class="badge badge-success">{{ $c->fecha_registro->format('d/m/Y') }}</span>
                    </div>
                @empty
                    <p style="color:#999;text-align:center;padding:2rem 0;">Sin registros</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('graficoBarras');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($reportesStats->pluck('nombre')),
                datasets: [{
                    label: 'Clientes',
                    data: @json($reportesStats->pluck('cantidad')),
                    backgroundColor: '#c9a96e',
                    borderRadius: 0,
                    barThickness: 24,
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
</script>
@endpush