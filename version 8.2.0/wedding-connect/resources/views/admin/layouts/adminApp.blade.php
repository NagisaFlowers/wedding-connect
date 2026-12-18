<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel · Sistema de gestión Yuno 8.2.0')</title>
    <meta name="robots" content="noindex, nofollow">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('admin/css/panel.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/views.css') }}">
</head>
<body class="admin-panel-body">


    {{-- ===== NAVBAR ADMIN ===== --}}
    <nav class="navbar navbar-admin">
        <div class="container-fluid navbar-admin-inner">

            {{-- IZQUIERDA: brand + botón menú --}}
            <div class="navbar-admin-left">
                <a class="navbar-brand navbar-admin-brand" href="{{ route('admin.dashboard') }}">
                    <span class="brand-mark">✦</span>
                    <span class="brand-text">Sistema de gestión</span>
                    <span class="brand-sub">Yuno · 8.2.0</span>
                </a>

                <div class="dropdown">
                    <button class="btn-solid theme-primary navbar-admin-toggle" type="button"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <i class="bi bi-list"></i> Menú
                    </button>

                    <div class="dropdown-menu dropdown-admin">

                        {{-- ===== SUBMENÚ 1: Principal ===== --}}
                        <button class="menu-submenu-toggle" type="button"
                                data-bs-toggle="collapse" data-bs-target="#submenu1"
                                aria-expanded="false">
                            <i class="bi bi-grid-1x2"></i> Principal
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </button>
                        <div class="collapse menu-submenu-content" id="submenu1">
                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-grid-1x2"></i> Dashboard
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.clientes') }}">
                                <i class="bi bi-people"></i> Clientes
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.eventos') }}">
                                <i class="bi bi-calendar-heart"></i> Eventos
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.cotizaciones') }}">
                                <i class="bi bi-file-earmark-text"></i> Cotizaciones
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.reportes') }}">
                                <i class="bi bi-bar-chart"></i> Reportes
                            </a>
                        </div>

                        {{-- ===== SUBMENÚ 2: Respaldos ===== --}}
                        <button class="menu-submenu-toggle" type="button"
                                data-bs-toggle="collapse" data-bs-target="#submenu2"
                                aria-expanded="false">
                            <i class="bi bi-database"></i> Respaldos
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </button>
                        <div class="collapse menu-submenu-content" id="submenu2">
                            <a class="dropdown-item" href="{{ route('admin.backup') }}">
                                <i class="bi bi-database"></i> Respaldar BD
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.respaldos') }}">
                                <i class="bi bi-archive"></i> Ver Respaldos
                            </a>
                        </div>

                        {{-- ===== SUBMENÚ 3: Seguridad ===== --}}
                        <button class="menu-submenu-toggle" type="button"
                                data-bs-toggle="collapse" data-bs-target="#submenu3"
                                aria-expanded="false">
                            <i class="bi bi-shield-lock"></i> Seguridad
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </button>
                        <div class="collapse menu-submenu-content" id="submenu3">
                            <a class="dropdown-item" href="{{ route('admin.audit') }}">
                                <i class="bi bi-clock-history"></i> Actividad
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.login.attempts') }}">
                                <i class="bi bi-shield-lock"></i> Intentos de login
                            </a>
                        </div>

                        {{-- ===== SUBMENÚ 4: Cuenta ===== --}}
                        <button class="menu-submenu-toggle" type="button"
                                data-bs-toggle="collapse" data-bs-target="#submenu4"
                                aria-expanded="false">
                            <i class="bi bi-person-circle"></i> Cuenta
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </button>
                        <div class="collapse menu-submenu-content" id="submenu4">
                            <button type="button" class="dropdown-item" id="btnToggleDarkMode">
                                <i class="bi bi-moon" id="darkModeIcon"></i>
                                <span id="darkModeText">Modo claro</span>
                            </button>
                            <button type="button" class="dropdown-item"
                                    data-bs-toggle="modal" data-bs-target="#modalCambiarPassword">
                                <i class="bi bi-key"></i> Cambiar Contraseña
                            </button>
                        </div>

                        {{-- ===== CERRAR SESIÓN (fuera de los submenús) ===== --}}
                        <hr class="dropdown-divider">
                        <button type="button" class="dropdown-item"
                                data-bs-toggle="modal" data-bs-target="#modalConfirmLogout">
                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                        </button>

                    </div>
                </div>
            </div>

            {{-- DERECHA: footer con versión y hora --}}
            <div class="navbar-admin-right">
                <div class="navbar-admin-meta">
                    <span class="meta-brand"><i class="bi bi-heart-fill"></i> Wedding Connect</span>
                    <span class="meta-time"><i class="bi bi-clock"></i> <span id="liveTime">--:--:--</span></span>
                    <span class="meta-version">v 8.2.0</span>
                </div>
            </div>

        </div>
    </nav>



    {{-- CONTENIDO --}}
    <main class="main-content">
        <div class="welcome-card">
            <div>
                <h1>Bienvenida, {{ Auth::user()->nombre_completo ?? Auth::user()->username }}</h1>
                <p class="date mb-0"><i class="bi bi-calendar-check"></i> <span id="liveDate"></span></p>
            </div>
            <div>
                @if(request()->routeIs('admin.clientes') || request()->routeIs('admin.dashboard'))
                    <button type="button" class="btn-primary-admin" data-bs-toggle="modal" data-bs-target="#modalNuevoCliente">
                        <i class="bi bi-person-plus"></i> Nuevo Cliente
                    </button>
                @endif
            </div>
        </div>

        {{-- Mensajes flash --}}
        @if(session('success') || session('error') || $errors->any())
        <div class="modal fade" id="modalMensaje" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border: none; border-radius: 0; box-shadow: 0 30px 80px rgba(0,0,0,0.25);">
                    <div class="modal-body text-center" style="padding: 3rem 2.5rem;">
                        @if(session('success'))
                            <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: #f2f9f4; border: 2px solid #198754; border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease;">
                                <i class="bi bi-check-lg" style="font-size: 2.5rem; color: #198754;"></i>
                            </div>
                            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 400; margin: 0 0 0.75rem; color: #1a1a1a;">
                                ¡Éxito!
                            </h3>
                            <p style="font-size: 0.9rem; color: #666; line-height: 1.6; margin-bottom: 2rem;">
                                {{ session('success') }}
                            </p>
                        @elseif(session('error'))
                            <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: #fef5f5; border: 2px solid #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-exclamation-triangle" style="font-size: 2.2rem; color: #dc3545;"></i>
                            </div>
                            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 400; margin: 0 0 0.75rem; color: #1a1a1a;">
                                Error
                            </h3>
                            <p style="font-size: 0.9rem; color: #666; line-height: 1.6; margin-bottom: 2rem;">
                                {{ session('error') }}
                            </p>
                        @elseif($errors->any())
                            <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: #fef5f5; border: 2px solid #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-exclamation-triangle" style="font-size: 2.2rem; color: #dc3545;"></i>
                            </div>
                            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 400; margin: 0 0 0.75rem; color: #1a1a1a;">
                                Revisa los datos
                            </h3>
                            <div style="background: #fef5f5; padding: 1rem 1.5rem; margin-bottom: 2rem; text-align: left;">
                                <ul style="margin: 0; padding-left: 1.2rem; font-size: 0.8rem; color: #842029; line-height: 1.8;">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div style="border-top: 1px solid #f0f0f0; padding-top: 1.5rem;">
                            <button type="button" class="btn" data-bs-dismiss="modal"
                                    style="background: #1a1a1a; color: #fff; padding: 0.9rem 2.5rem; font-size: 0.7rem; letter-spacing: 3px; text-transform: uppercase; border: none; font-weight: 500;">
                                Entendido
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @yield('content')
    </main>

    {{-- ===== MODAL: CAMBIAR CONTRASEÑA ===== --}}
    <div class="modal fade" id="modalCambiarPassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 0;">
                <div class="modal-header" style="background: #1a1a1a; color: #fff; border: none; padding: 1.5rem 2rem;">
                    <h5 class="modal-title" style="font-family: 'Playfair Display', serif; font-size: 1rem; letter-spacing: 3px; text-transform: uppercase;">
                        <i class="bi bi-shield-lock"></i> Cambiar Contraseña
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.cambiar.password.panel') }}" id="formCambiarPassword">
                    @csrf
                    <div class="modal-body" style="padding: 2rem;">
                        <div class="mb-3">
                            <label class="form-label-admin">Contraseña Actual *</label>
                            <input type="password" name="password_actual" class="form-control-admin" required
                                   placeholder="Tu contraseña actual">
                        </div>
                        <div class="mb-3">
                            <label class="form-label-admin">Nueva Contraseña *</label>
                            <input type="password" name="password_nuevo" id="nuevo_password_panel"
                                   class="form-control-admin" required minlength="4" placeholder="Mínimo 4 caracteres">
                        </div>
                        <div class="mb-3">
                            <label class="form-label-admin">Confirmar Contraseña *</label>
                            <input type="password" name="password_nuevo_confirmation" id="confirmar_password_panel"
                                   class="form-control-admin" required minlength="4" placeholder="Repite la nueva contraseña">
                            <div id="password_match_panel" style="font-size: 0.7rem; margin-top: 0.5rem;"></div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border: none; padding: 1rem 2rem 2rem;">
                        <button type="button" class="btn" data-bs-dismiss="modal"
                                style="background: transparent; border: 1px solid #ddd; color: #666; padding: 0.7rem 1.5rem; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; border-radius: 0;">
                            Cancelar
                        </button>
                        <button type="submit" id="btnCambiarPasswordPanel"
                                style="background: #c9a96e; color: #fff; border: none; padding: 0.7rem 2rem; font-size: 0.7rem; letter-spacing: 3px; text-transform: uppercase;">
                            Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== MODAL: CONFIRMAR LOGOUT ===== --}}
    <div class="modal fade" id="modalConfirmLogout" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 0;">
                <div class="modal-body text-center" style="padding: 2.5rem 2rem;">
                    <div style="width: 70px; height: 70px; margin: 0 auto 1.5rem; background: #fff4e0; border: 2px solid #d97706; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-box-arrow-right" style="font-size: 2rem; color: #d97706;"></i>
                    </div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 400; margin: 0 0 0.5rem; color: #1a1a1a;">
                        ¿Cerrar sesión?
                    </h3>
                    <p style="font-size: 0.85rem; color: #888; margin-bottom: 2rem;">
                        ¿Estás seguro que quieres salir del panel?
                    </p>
                    <div style="display: flex; gap: 0.75rem; justify-content: center;">
                        <button type="button" class="btn" data-bs-dismiss="modal"
                                style="background: transparent; border: 1px solid #ddd; color: #666; padding: 0.75rem 2rem; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; border-radius: 0;">
                            No
                        </button>
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit"
                                    style="background: #dc3545; color: #fff; border: none; padding: 0.75rem 2rem; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase;">
                                Sí, salir
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin/js/panel.js') }}"></script>
    <script src="{{ asset('admin/js/views.js') }}"></script>
    @stack('scripts')
</body>
</html>