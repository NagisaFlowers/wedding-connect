<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo cliente registrado</title>
</head>
<body style="font-family: 'Helvetica', Arial, sans-serif; background: #f5f4f0; padding: 40px 20px; margin: 0;">
    <div style="max-width: 560px; margin: 0 auto; background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden;">

        {{-- Encabezado --}}
        <div style="background: #1a1a1a; padding: 30px; text-align: center;">
            <div style="display: inline-block; width: 50px; height: 50px; border: 1px solid #c9a96e; border-radius: 50%; line-height: 48px; color: #c9a96e; font-size: 22px; margin-bottom: 10px;">✦</div>
            <h1 style="font-family: 'Georgia', serif; font-size: 22px; color: #fff; margin: 0; font-weight: 400; letter-spacing: 4px; text-transform: uppercase;">
                Cristina Gallo
            </h1>
            <p style="font-size: 9px; letter-spacing: 4px; color: #c9a96e; text-transform: uppercase; margin: 5px 0 0;">
                Nuevo Cliente Registrado
            </p>
        </div>

        {{-- Contenido --}}
        <div style="padding: 35px 30px;">

            <p style="font-size: 15px; color: #1a1a1a; margin: 0 0 20px; line-height: 1.6;">
                Hola <strong>Cristina</strong>,
            </p>

            <p style="font-size: 14px; color: #666; margin: 0 0 25px; line-height: 1.7;">
                Se ha registrado un <strong>nuevo cliente</strong> en el sitio web. Aquí están los detalles:
            </p>

            {{-- Tabla de datos --}}
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px; width: 40%;">Nombre</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 14px; color: #1a1a1a;"><strong>{{ $cliente->nombre }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px;">Correo</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 14px; color: #1a1a1a;">
                        <a href="mailto:{{ $cliente->correo }}" style="color: #c9a96e; text-decoration: none;">{{ $cliente->correo }}</a>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px;">Teléfono</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 14px; color: #1a1a1a;">
                        <a href="tel:{{ $cliente->telefono }}" style="color: #1a1a1a; text-decoration: none;">{{ $cliente->telefono }}</a>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px;">Tipo de evento</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 14px; color: #1a1a1a;">
                        <span style="background: #faf9f7; border: 1px solid #e5e5e5; padding: 3px 10px; font-size: 12px;">
                            {{ $cliente->tipoEvento->nombre ?? 'Sin tipo' }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px;">Fecha del evento</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 14px; color: #1a1a1a;">
                        <strong>{{ $cliente->fecha_evento->format('d/m/Y') }}</strong>
                    </td>
                </tr>
                @if($cliente->mensaje)
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px; vertical-align: top;">Mensaje</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eee; font-size: 14px; color: #1a1a1a; line-height: 1.6;">
                        {{ $cliente->mensaje }}
                    </td>
                </tr>
                @endif
            </table>

            {{-- Botón para ir al panel --}}
            <div style="text-align: center; margin: 30px 0 20px;">
                <a href="{{ url('/panel-yuno/clientes') }}"
                   style="display: inline-block; background: #1a1a1a; color: #fff; padding: 14px 32px; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; text-decoration: none;">
                    Ver en el Panel
                </a>
            </div>

        </div>

        {{-- Footer --}}
        <div style="padding: 20px; background: #faf9f7; text-align: center; font-size: 10px; color: #999; letter-spacing: 1px; border-top: 1px solid #eee;">
            <strong style="color: #c9a96e;">✦ Cristina Gallo Planner</strong><br>
            Todos los derechos reservados &copy; {{ date('Y') }}
        </div>

    </div>
</body>
</html>