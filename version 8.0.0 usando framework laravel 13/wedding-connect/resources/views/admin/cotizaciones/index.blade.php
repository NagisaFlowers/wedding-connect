@extends('admin.layouts.app')

@section('title', 'Cotizaciones · Sistema de gestión Yuno')

@section('content')

<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Cotizaciones</h4>
            <small>Total: {{ $cotizaciones->count() }} cotizaciones</small>
        </div>
        <a href="{{ route('admin.cotizaciones.crear') }}" class="btn-primary-admin">
            <i class="bi bi-plus-circle"></i> Nueva Cotización
        </a>
    </div>

    @if($cotizaciones->isEmpty())
        <div class="empty-state">
            <i class="bi bi-file-earmark-text"></i>
            <h5>No hay cotizaciones</h5>
            <p>Crea la primera cotización con el botón "Nueva Cotización".</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cotizaciones as $c)
                        <tr>
                            <td><strong style="color:#c9a96e;">{{ $c->folio }}</strong></td>
                            <td>{{ $c->cliente->nombre ?? '—' }}</td>
                            <td><strong>${{ number_format($c->total, 2) }}</strong></td>
                            <td>
                                <span class="badge badge-{{
                                    $c->estado === 'aceptada' ? 'success' :
                                    ($c->estado === 'rechazada' ? 'danger' :
                                    ($c->estado === 'enviada' ? 'info' : 'warning'))
                                }}">
                                    {{ ucfirst($c->estado) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($c->fecha_creacion)->format('d/m/Y') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.cotizaciones.ver', $c->id) }}" class="btn-icon" title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.cotizaciones.pdf', $c->id) }}" class="btn-icon" title="PDF">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.cotizaciones.destroy', $c->id) }}" style="display:inline;" onsubmit="return confirm('¿Eliminar cotización?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-icon btn-icon-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection