<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #1a1a1a;
            padding: 30px;
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            margin-bottom: 30px;
            border-bottom: 2px solid #c9a96e;
        }
        .header h1 {
            font-size: 28px;
            color: #1a1a1a;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .header .subtitle {
            font-size: 10px;
            color: #c9a96e;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        .header .meta {
            margin-top: 15px;
            font-size: 9px;
            color: #888;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        thead {
            background: #1a1a1a;
            color: #fff;
        }
        thead th {
            padding: 10px 8px;
            text-align: left;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 500;
        }
        tbody tr {
            border-bottom: 1px solid #eee;
        }
        tbody tr:nth-child(even) {
            background: #faf9f7;
        }
        tbody td {
            padding: 8px;
            font-size: 9px;
            vertical-align: top;
        }
        tbody td strong {
            color: #1a1a1a;
        }
        .id-cell {
            color: #c9a96e;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            text-align: center;
            font-size: 8px;
            color: #999;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            background: #faf9f7;
            border: 1px solid #ddd;
            font-size: 8px;
            color: #1a1a1a;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Cristina Gallo</h1>
        <div class="subtitle">Lista de Clientes</div>
        <div class="meta">
            Generado el {{ date('d/m/Y H:i') }} &nbsp;|&nbsp; Total: {{ $clientes->count() }} registros
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 18%;">Nombre</th>
                <th style="width: 20%;">Correo</th>
                <th style="width: 12%;">Teléfono</th>
                <th style="width: 18%;">Tipo de Evento</th>
                <th style="width: 12%;">Fecha Evento</th>
                <th style="width: 15%;">Registro</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $c)
                <tr>
                    <td class="id-cell">#{{ $c->id }}</td>
                    <td><strong>{{ $c->nombre }}</strong></td>
                    <td>{{ $c->correo }}</td>
                    <td>{{ $c->telefono }}</td>
                    <td><span class="badge">{{ $c->tipoEvento->nombre ?? '—' }}</span></td>
                    <td>{{ $c->fecha_evento->format('d/m/Y') }}</td>
                    <td>{{ $c->fecha_registro ? $c->fecha_registro->format('d/m/Y H:i') : '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Cristina Gallo Planner · Todos los derechos reservados
    </div>

</body>
</html>