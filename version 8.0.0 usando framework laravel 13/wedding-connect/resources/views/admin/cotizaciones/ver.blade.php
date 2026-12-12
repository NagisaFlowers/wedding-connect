@extends('admin.layouts.app')

@section('title', 'Cotización ' . $cotizacion->folio)

@section('content')

<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Cotización {{ $cotizacion->folio }}</h4>
            <small>Cliente: {{ $cotizacion->cliente->nombre }}</small>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
            <a href="{{ route('admin.cotizaciones.pdf', $cotizacion->id) }}" class="btn-primary-admin">
                <i class="bi bi-file-earmark-pdf"></i> Descargar PDF
            </a>
            <a href="{{ route('admin.cotizaciones') }}" class="btn-outline-admin">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <div style="padding: 2rem;">
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <h5 style="font-family:'Playfair Display',serif;margin-bottom:1rem;">Cliente</h5>
                <p><strong>Nombre:</strong> {{ $cotizacion->cliente->nombre }}</p>
                <p><strong>Email:</strong> {{ $cotizacion->cliente->correo }}</p>
                <p><strong>Teléfono:</strong> {{ $cotizacion->cliente->telefono }}</p>
                <p><strong>Tipo de Evento:</strong> {{ $cotizacion->cliente->tipoEvento->nombre ?? '—' }}</p>
                <p><strong>Fecha del Evento:</strong> {{ $cotizacion->cliente->fecha_evento->format('d/m/Y') }}</p>
            </div>
            <div class="col-md-6">
                <h5 style="font-family:'Playfair Display',serif;margin-bottom:1rem;">Detalles</h5>
                <p><strong>Folio:</strong> {{ $cotizacion->folio }}</p>
                <p><strong>Estado:</strong> {{ ucfirst($cotizacion->estado) }}</p>
                <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($cotizacion->fecha_creacion)->format('d/m/Y H:i') }}</p>
                @if($cotizacion->fecha_validez)
                    <p><strong>Válida hasta:</strong> {{ $cotizacion->fecha_validez->format('d/m/Y') }}</p>
                @endif
            </div>
        </div>

        <h5 style="font-family:'Playfair Display',serif;margin-bottom:1rem;">Servicios</h5>
        <table class="table-admin" style="margin-bottom:2rem;">
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Importe</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cotizacion->servicios ?? [] as $s)
                    <tr>
                        <td>{{ $s['descripcion'] }}</td>
                        <td>{{ $s['cantidad'] }}</td>
                        <td>${{ number_format($s['precio'], 2) }}</td>
                        <td><strong>${{ number_format($s['importe'], 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="max-width:400px;margin-left:auto;background:#faf9f7;padding:1.5rem;">
            <div style="display:grid;grid-template-columns:1fr auto;gap:0.5rem;">
                <span>Subtotal:</span>
                <strong>${{ number_format($cotizacion->subtotal, 2) }}</strong>
                <span>Descuento:</span>
                <strong>-${{ number_format($cotizacion->descuento, 2) }}</strong>
                <span>IVA (16%):</span>
                <strong>${{ number_format($cotizacion->iva, 2) }}</strong>
                <span style="font-size:1.1rem;padding-top:0.75rem;border-top:1px solid #ddd;">Total:</span>
                <strong style="font-size:1.1rem;color:#c9a96e;padding-top:0.75rem;border-top:1px solid #ddd;">${{ number_format($cotizacion->total, 2) }}</strong>
                <span>Anticipo:</span>
                <strong>${{ number_format($cotizacion->anticipo, 2) }}</strong>
                <span style="padding-top:0.5rem;border-top:1px solid #ddd;">Saldo:</span>
                <strong style="color:#dc3545;padding-top:0.5rem;border-top:1px solid #ddd;">
                    ${{ number_format($cotizacion->total - $cotizacion->anticipo, 2) }}
                </strong>
            </div>
        </div>

        @if($cotizacion->notas)
            <div style="margin-top:2rem;padding:1.5rem;background:#fff9f0;border-left:3px solid #c9a96e;">
                <strong>Notas:</strong>
                <p style="margin:0.5rem 0 0;">{{ $cotizacion->notas }}</p>
            </div>
        @endif
    </div>
</div>

@endsection