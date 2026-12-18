@extends('admin.layouts.adminApp')

@section('title', 'Actividad · Sistema de gestión Yuno 8.2.0')

@section('content')

<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Registro de actividad</h4>
            <small>Últimas 100 acciones</small>
        </div>
    </div>

    @if($logs->isEmpty())
        <div class="empty-state">
            <i class="bi bi-clock-history"></i>
            <h5>No hay actividad registrada</h5>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Admin</th>
                        <th>Acción</th>
                        <th>Entidad</th>
                        <th>Descripción</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td>{{ $log->fecha->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->admin->username ?? '—' }}</td>
                            <td>
                                <span class="badge badge-{{
                                    $log->accion === 'crear' ? 'success' :
                                    ($log->accion === 'eliminar' ? 'danger' :
                                    ($log->accion === 'login' ? 'info' : 'warning'))
                                }}">
                                    {{ ucfirst($log->accion) }}
                                </span>
                            </td>
                            <td>{{ ucfirst($log->entidad) }}</td>
                            <td>{{ $log->descripcion }}</td>
                            <td><small>{{ $log->ip }}</small></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection