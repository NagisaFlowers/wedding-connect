@extends('admin.layouts.adminApp')

@section('title', 'Reportes · Sistema de gestión Yuno 8.2.0')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')

{{-- ===== STATS ===== --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div class="stat-number">{{ $totalClientes }}</div>
        <div class="stat-label">Clientes Totales</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-pie-chart"></i></div>
        <div class="stat-number">{{ $reportesStats->count() }}</div>
        <div class="stat-label">Tipos Distintos</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-file-earmark-text"></i></div>
        <div class="stat-number">{{ $totalCotizaciones ?? 0 }}</div>
        <div class="stat-label">Cotizaciones</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
        <div class="stat-number">${{ number_format($ingresosProyectados ?? 0, 0) }}</div>
        <div class="stat-label">Ingresos Proyectados</div>
    </div>
</div>

{{-- ===== GRÁFICO PRINCIPAL: DISTRIBUCIÓN POR TIPO ===== --}}
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="table-container">
            <div class="table-header">
                <div>
                    <h4>Distribución por tipo de evento</h4>
                    <small>Top {{ $reportesStats->count() }} tipos</small>
                </div>
            </div>
            <div style="padding: 2rem;">
                <canvas id="graficoDistribucion" style="max-height: 400px;"></canvas>
            </div>
        </div>
    </div>

    {{-- TOP 5 CON BARRAS --}}
    <div class="col-lg-5">
        <div class="table-container">
            <div class="table-header">
                <div>
                    <h4>Top 5 tipos</h4>
                    <small>Más solicitados</small>
                </div>
            </div>
            <div style="padding: 2rem;">
                @foreach($reportesStats->take(5) as $index => $r)
                    <div style="margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <span style="font-size: 0.85rem; font-weight: 500; color: #1a1a1a;">
                                <span style="display: inline-block; width: 22px; height: 22px; background: #c9a96e; color: #fff; border-radius: 50%; text-align: center; line-height: 22px; font-size: 0.7rem; margin-right: 0.5rem;">
                                    {{ $index + 1 }}
                                </span>
                                {{ $r['nombre'] }}
                            </span>
                            <span style="font-size: 0.85rem; font-weight: 600; color: #c9a96e;">
                                {{ $r['cantidad'] }} ({{ number_format($r['porcentaje'], 1) }}%)
                            </span>
                        </div>
                        <div style="background: #f5f4f0; height: 8px; border-radius: 4px; overflow: hidden;">
                            <div style="height: 100%; width: {{ $r['porcentaje'] }}%; background: linear-gradient(90deg, #c9a96e, #a88a52); transition: width 0.5s ease;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ===== GRÁFICO POR MES + CONVERSIÓN ===== --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="table-container">
            <div class="table-header">
                <div>
                    <h4>Registros por mes</h4>
                    <small>Últimos 12 meses</small>
                </div>
            </div>
            <div style="padding: 2rem;">
                <canvas id="graficoMeses" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="table-container" style="height: 100%;">
            <div class="table-header">
                <div>
                    <h4>Tasa de conversión</h4>
                    <small>Registros → Cotizaciones</small>
                </div>
            </div>
            <div style="padding: 2rem; text-align: center;">
                <div style="position: relative; width: 180px; height: 180px; margin: 0 auto 1.5rem;">
                    <canvas id="graficoConversion"></canvas>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                        <div style="font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 600; color: #c9a96e;">
                            {{ number_format($tasaConversion ?? 0, 1) }}%
                        </div>
                        <div style="font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase; color: #999;">
                            Conversión
                        </div>
                    </div>
                </div>
                <div style="font-size: 0.8rem; color: #666; line-height: 1.8;">
                    <div><strong style="color: #1a1a1a;">{{ $totalClientes }}</strong> clientes registrados</div>
                    <div><strong style="color: #1a1a1a;">{{ $totalCotizaciones ?? 0 }}</strong> cotizaciones creadas</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== TABLA DETALLADA ===== --}}
<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Detalle por tipo de evento</h4>
            <small>Análisis completo</small>
        </div>
        <button type="button" class="btn-outline-admin" onclick="exportarReportePDF()">
            <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
        </button>
    </div>
    <div class="table-responsive">
        <table class="table-admin" id="reportesTable">
            <thead>
                <tr>
                    <th onclick="ordenarTabla(0, 'reportesTable')" style="cursor:pointer;">Tipo de Evento</th>
                    <th onclick="ordenarTabla(1, 'reportesTable')" style="cursor:pointer;">Cantidad</th>
                    <th onclick="ordenarTabla(2, 'reportesTable')" style="cursor:pointer;">Porcentaje</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportesStats as $r)
                    <tr>
                        <td data-sort="{{ strtolower($r['nombre']) }}"><strong>{{ $r['nombre'] }}</strong></td>
                        <td data-sort="{{ $r['cantidad'] }}">{{ $r['cantidad'] }}</td>
                        <td data-sort="{{ $r['porcentaje'] }}">
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="flex: 1; background: #f5f4f0; height: 8px; position: relative; border-radius: 4px; overflow: hidden;">
                                    <div style="position: absolute; left: 0; top: 0; height: 100%; width: {{ $r['porcentaje'] }}%; background: linear-gradient(90deg, #c9a96e, #a88a52);"></div>
                                </div>
                                <span style="font-size: 0.75rem; color: #888; min-width: 55px; text-align: right;">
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

{{-- ===== PRÓXIMOS Y ÚLTIMOS ===== --}}
<div class="row g-4 mt-4">
    <div class="col-lg-6">
        <div class="table-container">
            <div class="table-header">
                <h4>Próximos Eventos</h4>
            </div>
            <div style="padding: 1rem 2rem;">
                @forelse($proximosEventos as $e)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #f5f4f0;">
                        <div>
                            <strong style="color: #1a1a1a;">{{ $e->nombre }}</strong><br>
                            <small style="color: #999;">{{ $e->tipoEvento->nombre ?? '—' }}</small>
                        </div>
                        <span class="badge badge-primary">{{ $e->fecha_evento->format('d/m/Y') }}</span>
                    </div>
                @empty
                    <p style="color: #999; text-align: center; padding: 2rem 0;">Sin eventos próximos</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="table-container">
            <div class="table-header">
                <h4>Últimos Registros</h4>
            </div>
            <div style="padding: 1rem 2rem;">
                @forelse($ultimosClientes as $c)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #f5f4f0;">
                        <div>
                            <strong style="color: #1a1a1a;">{{ $c->nombre }}</strong><br>
                            <small style="color: #999;">{{ $c->tipoEvento->nombre ?? '—' }}</small>
                        </div>
                        <span class="badge badge-success">{{ $c->fecha_registro->format('d/m/Y') }}</span>
                    </div>
                @empty
                    <p style="color: #999; text-align: center; padding: 2rem 0;">Sin registros</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ===== GRÁFICO DE DISTRIBUCIÓN (BARRAS HORIZONTALES) ===== */
    const ctxDist = document.getElementById('graficoDistribucion');
    if (ctxDist) {
        new Chart(ctxDist, {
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
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { stepSize: 1 } },
                    y: { ticks: { font: { size: 11 } } }
                }
            }
        });
    }

    /* ===== GRÁFICO POR MES (BARRAS) ===== */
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

    /* ===== GRÁFICO DE CONVERSIÓN (DONA) ===== */
    const ctxConv = document.getElementById('graficoConversion');
    if (ctxConv) {
        const tasa = {{ $tasaConversion ?? 0 }};
        new Chart(ctxConv, {
            type: 'doughnut',
            data: {
                labels: ['Con cotización', 'Sin cotización'],
                datasets: [{
                    data: [tasa, 100 - tasa],
                    backgroundColor: ['#c9a96e', '#f5f4f0'],
                    borderWidth: 0,
                    cutout: '75%',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: false }
                }
            }
        });
    }
});

function exportarReportePDF() {
    window.print();
}
</script>
@endpush