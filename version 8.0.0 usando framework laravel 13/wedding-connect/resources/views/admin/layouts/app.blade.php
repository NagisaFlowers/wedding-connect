<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel · Yuno 8.0.0')</title>
    <meta name="robots" content="noindex, nofollow">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('admin/css/panel.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/views.css') }}">
</head>
<body class="admin-panel-body">

    {{-- Header con hamburguesa (visible en TODOS los dispositivos) --}}
    <header class="mobile-header">
        <button type="button" class="mobile-hamburger" id="hamburgerBtn" aria-label="Menú">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="mobile-brand">
            <i class="bi bi-heart-fill" style="color: #c9a96e;"></i>
            Sistema de gestión Yuno <span style="color:#c9a96e;font-size:0.65rem;">v 8.0.0</span>
        </div>
    </header>

    {{-- Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <button type="button" class="sidebar-close-btn" id="sidebarClose" aria-label="Cerrar menú">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="sidebar-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <h4>{{ Auth::user()->nombre_completo ?? Auth::user()->username }}</h4>
            <small>✦ SGY v 8.0.0</small>
        </div>

        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.clientes') }}"
                class="sidebar-link {{ request()->routeIs('admin.clientes') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Clientes
                </a>
            </li>
            <li>
                <a href="{{ route('admin.eventos') }}"
                class="sidebar-link {{ request()->routeIs('admin.eventos') ? 'active' : '' }}">
                    <i class="bi bi-calendar-heart"></i> Eventos
                </a>
            </li>
            <li>
                <a href="{{ route('admin.cotizaciones') }}"
                class="sidebar-link {{ request()->routeIs('admin.cotizaciones') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Cotizaciones
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reportes') }}"
                class="sidebar-link {{ request()->routeIs('admin.reportes') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i> Reportes
                </a>
            </li>

            <li class="sidebar-divider"></li>

            <li>
                <a href="{{ route('admin.backup') }}" class="sidebar-link">
                    <i class="bi bi-database"></i> Respaldar BD
                </a>
            </li>
            <li>
                <a href="{{ route('admin.respaldos') }}"
                class="sidebar-link {{ request()->routeIs('admin.respaldos') ? 'active' : '' }}">
                    <i class="bi bi-archive"></i> Ver Respaldos
                </a>
            </li>

            <li class="sidebar-divider"></li>

            <li>
                <button type="button" class="sidebar-link"
                        data-bs-toggle="modal" data-bs-target="#modalCambiarPassword"
                        style="width: 100%; background: none; border: none; text-align: left;">
                    <i class="bi bi-key"></i> Cambiar Contraseña
                </button>
            </li>

            <li>
                <button type="button" class="sidebar-link"
                        data-bs-toggle="modal" data-bs-target="#modalConfirmLogout"
                        style="width: 100%; background: none; border: none; text-align: left;">
                    <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                </button>
            </li>
        </ul>

        <div class="sidebar-footer">
            <i class="bi bi-heart-fill" style="color: #c9a96e;"></i> Sistema de gestión Yuno<br>
            <span id="liveTime"></span>
            <br>v 8.0.0
        </div>
    </aside>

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

        {{-- Modal global de mensajes --}}
        @if(session('success') || session('error') || $errors->any())
        <div class="modal fade" id="modalMensaje" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border: none; border-radius: 0; box-shadow: 0 30px 80px rgba(0,0,0,0.25);">
                    <div class="modal-body text-center" style="padding: 3rem 2.5rem;">

                        @if(session('success'))
                            <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: #f2f9f4; border: 2px solid #198754; border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease;">
                                <i class="bi bi-check-lg" style="font-size: 2.5rem; color: #198754;"></i>
                            </div>
                            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 400; margin: 0 0 0.75rem; color: #1a1a1a; letter-spacing: 1px;">
                                ¡Éxito!
                            </h3>
                            <p style="font-size: 0.9rem; color: #666; line-height: 1.6; margin-bottom: 2rem;">
                                {{ session('success') }}
                            </p>
                        @elseif(session('error'))
                            <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: #fef5f5; border: 2px solid #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease;">
                                <i class="bi bi-exclamation-triangle" style="font-size: 2.2rem; color: #dc3545;"></i>
                            </div>
                            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 400; margin: 0 0 0.75rem; color: #1a1a1a; letter-spacing: 1px;">
                                Error
                            </h3>
                            <p style="font-size: 0.9rem; color: #666; line-height: 1.6; margin-bottom: 2rem;">
                                {{ session('error') }}
                            </p>
                        @elseif($errors->any())
                            <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: #fef5f5; border: 2px solid #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease;">
                                <i class="bi bi-exclamation-triangle" style="font-size: 2.2rem; color: #dc3545;"></i>
                            </div>
                            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 400; margin: 0 0 0.75rem; color: #1a1a1a; letter-spacing: 1px;">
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
                                    style="background: #1a1a1a; color: #fff; padding: 0.9rem 2.5rem; font-size: 0.7rem; letter-spacing: 3px; text-transform: uppercase; border: none; font-weight: 500;"
                                    onmouseover="this.style.background='#c9a96e'"
                                    onmouseout="this.style.background='#1a1a1a'">
                                Entendido
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        

        {{-- Modal confirmar logout --}}
        <div class="modal fade" id="modalConfirmLogout" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border: none; border-radius: 0; box-shadow: 0 30px 80px rgba(0,0,0,0.25);">
                    <div class="modal-body text-center" style="padding: 2.5rem 2rem;">
                        <div style="width: 70px; height: 70px; margin: 0 auto 1.5rem; background: #fff4e0; border: 2px solid #d97706; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-box-arrow-right" style="font-size: 2rem; color: #d97706;"></i>
                        </div>
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 400; margin: 0 0 0.5rem; color: #1a1a1a; letter-spacing: 1px;">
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
        

        {{-- Modal confirmar eliminar cliente --}}
        <div class="modal fade" id="modalConfirmEliminar" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border: none; border-radius: 0; box-shadow: 0 30px 80px rgba(0,0,0,0.25);">
                    <div class="modal-body text-center" style="padding: 2.5rem 2rem;">
                        <div style="width: 70px; height: 70px; margin: 0 auto 1.5rem; background: #fef5f5; border: 2px solid #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-trash" style="font-size: 2rem; color: #dc3545;"></i>
                        </div>
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 400; margin: 0 0 0.5rem; color: #1a1a1a; letter-spacing: 1px;">
                            ¿Eliminar cliente?
                        </h3>
                        <p style="font-size: 0.85rem; color: #888; margin-bottom: 2rem;">
                            Vas a eliminar a <strong id="nombreEliminar"></strong>.<br>
                            Esta acción no se puede deshacer.
                        </p>
                        <div style="display: flex; gap: 0.75rem; justify-content: center;">
                            <button type="button" class="btn" data-bs-dismiss="modal"
                                    style="background: transparent; border: 1px solid #ddd; color: #666; padding: 0.75rem 2rem; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; border-radius: 0;">
                                No
                            </button>
                            <form method="POST" id="formEliminarCliente" action="" style="margin: 0;">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        style="background: #dc3545; color: #fff; border: none; padding: 0.75rem 2rem; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase;">
                                    Sí, eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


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
                            <label style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; color: #888; font-weight: 500;">Contraseña Actual *</label>
                            <input type="password" name="password_actual" class="form-control" required
                                   placeholder="Tu contraseña actual"
                                   style="border: 1px solid #ddd; border-radius: 0; padding: 0.75rem;">
                        </div>
                        <div class="mb-3">
                            <label style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; color: #888; font-weight: 500;">Nueva Contraseña *</label>
                            <input type="password" name="password_nuevo" id="nuevo_password_panel"
                                   class="form-control" required minlength="4" placeholder="Mínimo 4 caracteres"
                                   style="border: 1px solid #ddd; border-radius: 0; padding: 0.75rem;">
                        </div>
                        <div class="mb-3">
                            <label style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; color: #888; font-weight: 500;">Confirmar Contraseña *</label>
                            <input type="password" name="password_nuevo_confirmation" id="confirmar_password_panel"
                                   class="form-control" required minlength="4" placeholder="Repite la nueva contraseña"
                                   style="border: 1px solid #ddd; border-radius: 0; padding: 0.75rem;">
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

    {{-- ===== MODAL: NUEVO CLIENTE ===== --}}
    <div class="modal fade" id="modalNuevoCliente" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 0;">
                <div class="modal-header" style="background: #1a1a1a; color: #fff; border: none; padding: 1.5rem 2rem;">
                    <h5 class="modal-title" style="font-family: 'Playfair Display', serif; font-size: 1rem; letter-spacing: 3px; text-transform: uppercase;">
                        <i class="bi bi-person-plus"></i> Nuevo Cliente
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.clientes.store') }}">
                    @csrf
                    <div class="modal-body" style="padding: 2rem;">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-admin">Nombre Completo *</label>
                                <input type="text" name="nombre" class="form-control-admin" required
                                       maxlength="50" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+"
                                       placeholder="Ej: Juan Pérez">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Email *</label>
                                <input type="email" name="correo" class="form-control-admin" required
                                       maxlength="60" placeholder="ejemplo@correo.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Teléfono *</label>
                                <input type="tel" name="telefono" class="form-control-admin" required
                                       maxlength="10" pattern="[0-9]{10}"
                                       placeholder="5512345678">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Tipo de Evento *</label>
                                <select name="tipo_evento_id" class="form-control-admin" required>
                                    <option value="">Seleccionar...</option>
                                    @php
                                        $tipos = \App\Models\TipoEvento::where('activo', true)
                                            ->orderBy('categoria')
                                            ->orderBy('nombre')
                                            ->get()
                                            ->groupBy('categoria');
                                    @endphp
                                    @foreach($tipos as $categoria => $items)
                                        <optgroup label="{{ ucfirst(str_replace('_', ' ', $categoria)) }}">
                                            @foreach($items as $tipo)
                                                <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Fecha del Evento *</label>
                                <input type="date" name="fecha_evento" class="form-control-admin" required
                                       min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label-admin">Mensaje</label>
                                <textarea name="mensaje" class="form-control-admin" rows="3" maxlength="2000"
                                          placeholder="Requerimientos especiales..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border: none; padding: 1rem 2rem 2rem;">
                        <button type="button" class="btn" data-bs-dismiss="modal"
                                style="background: transparent; border: 1px solid #ddd; color: #666; padding: 0.7rem 1.5rem; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; border-radius: 0;">
                            Cancelar
                        </button>
                        <button type="submit"
                                style="background: #c9a96e; color: #fff; border: none; padding: 0.7rem 2rem; font-size: 0.7rem; letter-spacing: 3px; text-transform: uppercase;">
                            Guardar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== MODAL: EDITAR CLIENTE ===== --}}
    <div class="modal fade" id="modalEditarCliente" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 0;">
                <div class="modal-header" style="background: #1a1a1a; color: #fff; border: none; padding: 1.5rem 2rem;">
                    <h5 class="modal-title" style="font-family: 'Playfair Display', serif; font-size: 1rem; letter-spacing: 3px; text-transform: uppercase;">
                        <i class="bi bi-pencil-square"></i> Editar Cliente
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="formEditarCliente" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body" style="padding: 2rem;">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-admin">Nombre Completo *</label>
                                <input type="text" name="nombre" id="edit_nombre" class="form-control-admin" required
                                       maxlength="50" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Email *</label>
                                <input type="email" name="correo" id="edit_correo" class="form-control-admin" required maxlength="60">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Teléfono *</label>
                                <input type="tel" name="telefono" id="edit_telefono" class="form-control-admin" required
                                       maxlength="10" pattern="[0-9]{10}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Tipo de Evento *</label>
                                <select name="tipo_evento_id" id="edit_tipo" class="form-control-admin" required>
                                    @foreach($tipos as $categoria => $items)
                                        <optgroup label="{{ ucfirst(str_replace('_', ' ', $categoria)) }}">
                                            @foreach($items as $tipo)
                                                <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-admin">Fecha del Evento *</label>
                                <input type="date" name="fecha_evento" id="edit_fecha" class="form-control-admin" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label-admin">Mensaje</label>
                                <textarea name="mensaje" id="edit_mensaje" class="form-control-admin" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border: none; padding: 1rem 2rem 2rem;">
                        <button type="button" class="btn" data-bs-dismiss="modal"
                                style="background: transparent; border: 1px solid #ddd; color: #666; padding: 0.7rem 1.5rem; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; border-radius: 0;">
                            Cancelar
                        </button>
                        <button type="submit"
                                style="background: #c9a96e; color: #fff; border: none; padding: 0.7rem 2rem; font-size: 0.7rem; letter-spacing: 3px; text-transform: uppercase;">
                            Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin/js/panel.js') }}"></script>
    <script src="{{ asset('admin/js/views.js') }}"></script>
    @stack('scripts')
</body>
</html>