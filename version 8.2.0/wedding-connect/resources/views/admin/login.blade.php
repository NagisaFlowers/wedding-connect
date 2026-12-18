<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de gestión Yuno 8.2.0 · Acceso</title>
    <meta name="robots" content="noindex, nofollow">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Montserrat:wght@300;400;500&family=Parisienne&display=swap" rel="stylesheet">

    {{-- CSS propio del login admin --}}
    <link rel="stylesheet" href="{{ asset('admin/css/login.css') }}">
</head>
<body class="admin-login-body" data-paso-recuperacion="{{ session('paso_recuperacion') }}">

    <div class="login-wrapper">

        {{-- ===== COLUMNA IZQUIERDA: FORMULARIO ===== --}}
        <div class="login-form-side">
            <div class="brand">
                <span class="brand-icon">✦</span>
                <h1>Panel de administración</h1>
                <span class="version">versión 8.2.0</span> {{-- linea de la versión --}}
                <div class="divider"></div>
            </div>

            {{-- Alertas --}}
            @if (session('success'))
                <div class="alert-custom alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any() && !$errors->has('email_recuperacion') && !$errors->has('codigo_verificacion') && !$errors->has('nuevo_password'))
                <div class="alert-custom alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Formulario login --}}
            <form method="POST" action="{{ route('admin.login') }}" id="loginForm">
                @csrf

                <div class="field">
                    <label for="username">Usuario</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           placeholder="Tu nombre de usuario" required autofocus autocomplete="off">
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password"
                           placeholder="Tu contraseña" required autocomplete="current-password">
                </div>

                <button type="submit" class="btn-submit">Entrar</button>

                <a href="#" class="forgot-link" data-bs-toggle="modal" data-bs-target="#modalRecuperarPassword">
                    ¿Olvidaste tu contraseña?
                </a>
            </form>

            <div class="login-footer">
                <a href="{{ route('index') }}">Volver al sitio</a>
            </div>
        </div>

        {{-- ===== COLUMNA DERECHA: IMAGEN ===== --}}
        <div class="login-image-side">
            <div class="image-content">
                <p class="image-quote">
                    "Bienvenid@ al panel de administración, donde la planificación de bodas y eventos se convierte en una experiencia inolvidable. Gestiona cada detalle con facilidad y crea momentos mágicos para tus clientes."
                </p>
                <div class="image-divider"></div>
                <p class="image-signature">Sistema de gestión Yuno</p>
                <p class="image-tagline">Wedding &amp; Event Planner</p>
            </div>
        </div>

    </div>

    {{-- ===== MODAL RECUPERACIÓN ===== --}}
    <div class="modal fade" id="modalRecuperarPassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Recuperar acceso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                {{-- PASO 1 --}}
                <div id="step1" class="recovery-step {{ session('paso_recuperacion', 1) == 1 ? 'active' : '' }}">
                    <form method="POST" action="{{ route('admin.recuperar') }}">
                        @csrf
                        <div class="modal-body">
                            <div class="text-center">
                                <span class="modal-step-icon"><i class="bi bi-envelope"></i></span>
                                <h6 class="modal-step-title">Correo electrónico</h6>
                                <p class="modal-step-subtitle">Te enviaremos un código de verificación</p>
                            </div>

                            @error('email_recuperacion')
                                <div class="alert-custom alert-error">{{ $message }}</div>
                            @enderror

                            <div class="field">
                                <label>Correo registrado</label>
                                <input type="email" name="email_recuperacion"
                                       value="{{ old('email_recuperacion') }}"
                                       placeholder="tucorreo@ejemplo.com" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn-action">Enviar código</button>
                        </div>
                    </form>
                </div>

                {{-- PASO 2 --}}
                <div id="step2" class="recovery-step {{ session('paso_recuperacion', 1) == 2 ? 'active' : '' }}">
                    <form method="POST" action="{{ route('admin.verificar.codigo') }}">
                        @csrf
                        <div class="modal-body">
                            <div class="text-center">
                                <span class="modal-step-icon"><i class="bi bi-shield-check"></i></span>
                                <h6 class="modal-step-title">Código de verificación</h6>
                                <p class="modal-step-subtitle">Revisa tu correo, expira en 10 minutos</p>
                            </div>

                            @error('codigo_verificacion')
                                <div class="alert-custom alert-error">{{ $message }}</div>
                            @enderror

                            <div class="field">
                                <label>Código de 6 dígitos</label>
                                <input type="text" name="codigo_verificacion" class="code-input"
                                       placeholder="000000" maxlength="6" pattern="[0-9]{6}"
                                       inputmode="numeric" required autofocus>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-cancel" onclick="mostrarPaso(1)">Atrás</button>
                            <button type="submit" class="btn-action">Verificar</button>
                        </div>
                    </form>
                </div>

                {{-- PASO 3 --}}
                <div id="step3" class="recovery-step {{ session('paso_recuperacion', 1) == 3 ? 'active' : '' }}">
                    <form method="POST" action="{{ route('admin.cambiar.password') }}">
                        @csrf
                        <div class="modal-body">
                            <div class="text-center">
                                <span class="modal-step-icon"><i class="bi bi-key"></i></span>
                                <h6 class="modal-step-title">Nueva contraseña</h6>
                                <p class="modal-step-subtitle">Ingresa tu nueva contraseña de acceso</p>
                            </div>

                            @error('nuevo_password')
                                <div class="alert-custom alert-error">{{ $message }}</div>
                            @enderror

                            <div class="field">
                                <label>Nueva contraseña</label>
                                <input type="password" name="nuevo_password" id="nuevo_password_rec"
                                       placeholder="Mínimo 4 caracteres" minlength="4" required>
                            </div>

                            <div class="field">
                                <label>Confirmar contraseña</label>
                                <input type="password" name="nuevo_password_confirmation" id="confirmar_password_rec"
                                       placeholder="Repite la contraseña" minlength="4" required>
                            </div>

                            <div id="passwordMatchMessageRec" class="password-match"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-cancel" onclick="mostrarPaso(2)">Atrás</button>
                            <button type="submit" class="btn-action" id="btnCambiarPasswordRec">Actualizar</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin/js/login.js') }}"></script>

    {{-- ============================================
         ABRIR MODAL AUTOMÁTICAMENTE SEGÚN EL PASO
         ============================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if (session('paso_recuperacion'))
                var modalEl = document.getElementById('modalRecuperarPassword');
                if (modalEl) {
                    var modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            @endif
        });
    </script>
</body>
</html>