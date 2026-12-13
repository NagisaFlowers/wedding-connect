<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Código de recuperación</title>
</head>
<body style="font-family: 'Helvetica', Arial, sans-serif; background: #f5f4f0; padding: 40px 20px; margin: 0;">
    <div style="max-width: 500px; margin: 0 auto; background: #fff; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
        <h1 style="font-family: 'Georgia', serif; font-size: 24px; text-align: center; margin: 0 0 10px; color: #1a1a1a; font-weight: 400;">
            Cristina Gallo
        </h1>
        <p style="text-align: center; font-size: 11px; letter-spacing: 4px; text-transform: uppercase; color: #c9a96e; margin: 0 0 30px;">
            Admin Panel
        </p>

        <p style="font-size: 15px; color: #333; line-height: 1.6;">
            Hola <strong>{{ $nombre }}</strong>,
        </p>

        <p style="font-size: 15px; color: #333; line-height: 1.6;">
            Recibimos una solicitud para restablecer tu contraseña. Aquí está tu código de verificación:
        </p>

        <div style="text-align: center; margin: 30px 0;">
            <div style="display: inline-block; background: #f5f4f0; border: 2px solid #c9a96e; padding: 20px 40px;">
                <span style="font-size: 32px; letter-spacing: 12px; font-weight: bold; color: #1a1a1a; font-family: monospace;">
                    {{ $codigo }}
                </span>
            </div>
        </div>

        <p style="font-size: 13px; color: #888; text-align: center; line-height: 1.6;">
            Este código expira en <strong>15 minutos</strong>.<br>
            Si no solicitaste este cambio, ignora este correo.
        </p>

        <hr style="border: none; border-top: 1px solid #eee; margin: 30px 0;">

        <p style="font-size: 11px; color: #aaa; text-align: center; margin: 0;">
            &copy; {{ date('Y') }} Cristina Gallo Planner. Todos los derechos reservados.
        </p>
    </div>
</body>
</html>