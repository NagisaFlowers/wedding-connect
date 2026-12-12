<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cotización {{ $cotizacion->folio }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; color: #1a1a1a; font-size: 10px; padding: 40px; }
        .header { text-align: center; padding-bottom: 25px; margin-bottom: 30px; border-bottom: 2px solid #c9a96e; }
        .header .logo-icon { display: inline-block; width: 45px; height: 45px; line-height: 43px; border: 1px solid #c9a96e; border-radius: 50%; color: #c9a96e; font-size: 20px; margin-bottom: 10px; }
        .header h1 { font-size: 28px; letter-spacing: 5px; text-transform: uppercase; margin-bottom: 5px; font-weight: 400; }
        .header .subtitle { font-size: 9px; color: #c9a96e; letter-spacing: 3px; text-transform: uppercase; }
        .header .folio { margin-top: 15px; font-size: 12px; color: #1a1a1a; letter-spacing: 2px; font-weight: bold; }
        .info { width: 100%; margin-bottom: 25px; }
        .info td { padding: 6px 0; vertical-align: top; }
        .info .label { font-size: 8px; color: #888; text-transform: uppercase; letter-spacing: 1px; width: 25%; }
        .info .value { font-size: 10px; color: #1a1a1a; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        table.items thead { background: #1a1a1a; color: #fff; }
        table.items thead th { padding: 10px 8px; text-align: left; font-size: 8px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 500; }
        table.items tbody tr { border-bottom: 1px solid #eee; }
        table.items tbody tr:nth-child(even) { background: #faf9f7; }
        table.items tbody td { padding: 10px 8px; font-size: 10px; color: #3a3a3a; }
        table.items tbody td.text-right { text-align: right; }
        .totales { max-width: 300px; margin-left: auto; padding: 15px; background: #faf9f7; }
        .totales table { width: 100%; }
        .totales td { padding: 6px 0; font-size: 10px; }
        .totales .total-row td { padding-top: 10px; border-top: 1px solid #ddd; font-size: 13px; color: #c9a96e; font-weight: bold; }
        .totales .saldo-row td { padding-top: 8px; border-top: 1px solid #ddd; color: #dc3545; font-weight: bold; }
        .notas { margin-top: 25px; padding: 15px; background: #fff9f0; border-left: 3px solid #c9a96e; }
        .notas strong { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; }
        .notas p { margin-top: 5px; font-size: 10px; line-height: 1.6; }
        .footer { margin-top: 40px; padding-top: 15px; border-top: 1px solid #eee; text-align: center; font-size: 8px; color: #999; letter-spacing: 1px; }
        .footer strong { color: #c9a96e; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-icon">✦</div>
        <h1>Cristina Gallo</h1>
        <div class="subtitle">Wedding & Event Planner</div>
        <div class="folio">COTIZACIÓN {{ $cotizacion->folio }}</div>
    </div>

    <table class="info">
        <tr>
            <td class="label">Cliente:</td>
            <td class="value"><strong>{{ $cotizacion->cliente->nombre }}</strong></td>
            <td class="label">Fecha:</td>
            <td class="value">{{ \Carbon\Carbon::parse($cotizacion->fecha_creacion)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Email:</td>
            <td class="value">{{ $cotizacion->cliente->correo }}</td>
            <td class="label">Estado:</td>
            <td class="value">{{ ucfirst($cotizacion->estado) }}</td>
        </tr>
        <tr>
            <td class="label">Teléfono:</td>
            <td class="value">{{ $cotizacion->cliente->telefono }}</td>
            <td class="label">Válida hasta:</td>
            <td class="value">{{ $cotizacion->fecha_validez ? $cotizacion->fecha_validez->format('d/m/Y') : '—' }}</td>
        </tr>
        <tr>
            <td class="label">Tipo de Evento:</td>
            <td class="value">{{ $cotizacion->cliente->tipoEvento->nombre ?? '—' }}</td>
            <td class="label">Fecha del Evento:</td>
            <td class="value">{{ $cotizacion->cliente->fecha_evento->format('d/m/Y') }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 50%;">Descripción</th>
                <th style="width: 12%;">Cantidad</th>
                <th style="width: 19%;">Precio</th>
                <th style="width: 19%;">Importe</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cotizacion->servicios ?? [] as $s)
                <tr>
                    <td>{{ $s['descripcion'] }}</td>
                    <td>{{ $s['cantidad'] }}</td>
                    <td class="text-right">${{ number_format($s['precio'], 2) }}</td>
                    <td class="text-right"><strong>${{ number_format($s['importe'], 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totales">
        <table>
            <tr><td>Subtotal:</td><td style="text-align:right;">${{ number_format($cotizacion->subtotal, 2) }}</td></tr>
            <tr><td>Descuento:</td><td style="text-align:right;">-${{ number_format($cotizacion->descuento, 2) }}</td></tr>
            <tr><td>IVA (16%):</td><td style="text-align:right;">${{ number_format($cotizacion->iva, 2) }}</td></tr>
            <tr class="total-row"><td>TOTAL:</td><td style="text-align:right;">${{ number_format($cotizacion->total, 2) }}</td></tr>
            <tr><td>Anticipo:</td><td style="text-align:right;">${{ number_format($cotizacion->anticipo, 2) }}</td></tr>
            <tr class="saldo-row"><td>SALDO:</td><td style="text-align:right;">${{ number_format($cotizacion->total - $cotizacion->anticipo, 2) }}</td></tr>
        </table>
    </div>

    @if($cotizacion->notas)
        <div class="notas">
            <strong>Notas / Observaciones:</strong>
            <p>{{ $cotizacion->notas }}</p>
        </div>
    @endif

    <div class="footer">
        <strong>✦ Cristina Gallo Planner</strong> · Todos los derechos reservados &copy; {{ date('Y') }}<br>
        Enrique C Rebsamen 405, Bulevares, Aguascalientes · +52 449 769 8371
    </div>
</body>
</html>