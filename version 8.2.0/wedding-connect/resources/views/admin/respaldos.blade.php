@extends('admin.layouts.adminApp') 

@section('title', 'Respaldos · Sistema de gestión Yuno 8.2.0')

@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-database"></i></div>
        <div class="stat-number">{{ $stats['total'] }}</div>
        <div class="stat-label">Total Respaldos</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-hdd-stack"></i></div>
        <div class="stat-number">{{ round(($stats['total_size'] ?? 0) / 1024, 2) }} KB</div>
        <div class="stat-label">Espacio Total</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
        <div class="stat-number">{{ $stats['dias'] }}</div>
        <div class="stat-label">Días con Respaldo</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
        <div class="stat-number">
            {{ $stats['ultimo'] ? \Carbon\Carbon::parse($stats['ultimo'])->format('d/m') : 'N/A' }}
        </div>
        <div class="stat-label">Último Respaldo</div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Historial de Respaldos</h4>
            <small>Últimos 50 respaldos</small>
        </div>
        <a href="{{ route('admin.backup') }}" class="btn-primary-admin">
            <i class="bi bi-database"></i> Nuevo Respaldo
        </a>
    </div>

    @if($respaldos->isEmpty())
        <div class="empty-state">
            <i class="bi bi-database-x"></i>
            <h5>No hay respaldos registrados aún</h5>
            <p>Haz click en "Nuevo Respaldo" para generar el primero.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Archivo</th>
                        <th>Tamaño</th>
                        <th>Administrador</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($respaldos as $r)
                        <tr>
                            <td><span class="badge badge-primary">#{{ $r->id }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($r->fecha_respaldo)->format('d/m/Y H:i') }}</td>
                            <td>
                                <i class="bi bi-file-earmark-sql" style="color:#c9a96e;"></i>
                                {{ $r->nombre_archivo }}
                            </td>
                            <td>{{ round($r->tamano / 1024, 2) }} KB</td>
                            <td>{{ $r->admin->nombre_completo ?? $r->admin->username ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="padding: 1rem 2rem; background: #faf9f7; border-top: 1px solid rgba(0,0,0,0.06);">
            <small style="color:#999;">
                <i class="bi bi-info-circle"></i>
                Solo se guarda el <strong>registro</strong> del respaldo, no el archivo. Los archivos se descargan directamente a tu computadora.
            </small>
        </div>
    @endif
</div>

@endsection