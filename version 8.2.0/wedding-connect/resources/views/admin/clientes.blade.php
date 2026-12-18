@extends('admin.layouts.adminApp')

@section('title', 'Clientes · Sistema de gestión Yuno 8.2.0')

@section('content')

<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Clientes</h4>
            <small>Total: {{ $clientes->count() }} registros</small>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="buscadorClientes" placeholder="Buscar nombre, email, teléfono...">
            </div>
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <button type="button" class="btn-outline-admin" id="btnVistaTabla" title="Vista de tabla">
                    <i class="bi bi-table"></i>
                </button>
                <button type="button" class="btn-outline-admin" id="btnVistaTarjetas" title="Vista de tarjetas">
                    <i class="bi bi-grid-3x3-gap"></i>
                </button>
                <a href="{{ route('admin.clientes.pdf') }}" class="btn-outline-admin" title="Exportar a PDF">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
                <a href="{{ route('admin.clientes.excel') }}" class="btn-outline-admin" title="Exportar a Excel">
                    <i class="bi bi-file-earmark-excel"></i> Excel
                </a>
                <button type="button" class="btn-primary-admin" data-bs-toggle="modal" data-bs-target="#modalNuevoCliente">
                    <i class="bi bi-person-plus"></i> Nuevo
                </button>
            </div>
        </div>
    </div>

    @if($clientes->isEmpty())
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>No hay clientes registrados</h5>
            <p>Usa el botón "Nuevo" para agregar el primero.</p>
        </div>
    @else
        {{-- VISTA DE TABLA --}}
        <div class="table-responsive">
            <table class="table-admin" id="clientesTable">
                <thead>
                    <tr>
                        <th onclick="ordenarTabla(0, 'clientesTable')" style="cursor:pointer;">#</th>
                        <th onclick="ordenarTabla(1, 'clientesTable')" style="cursor:pointer;">Nombre</th>
                        <th onclick="ordenarTabla(2, 'clientesTable')" style="cursor:pointer;">Email</th>
                        <th onclick="ordenarTabla(3, 'clientesTable')" style="cursor:pointer;">Teléfono</th>
                        <th onclick="ordenarTabla(4, 'clientesTable')" style="cursor:pointer;">Tipo Evento</th>
                        <th onclick="ordenarTabla(5, 'clientesTable')" style="cursor:pointer;">Fecha Evento</th>
                        <th onclick="ordenarTabla(6, 'clientesTable')" style="cursor:pointer;">Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientes as $c)
                        <tr class="fila-cliente"
                            data-nombre="{{ $c->nombre }}"
                            data-mensaje="{{ $c->mensaje ?? '' }}"
                            style="cursor: pointer;">
                            <td data-sort="{{ $c->id }}"><span class="badge badge-primary">#{{ $c->id }}</span></td>
                            <td data-sort="{{ strtolower($c->nombre) }}"><strong>{{ $c->nombre }}</strong></td>
                            <td data-sort="{{ strtolower($c->correo) }}">{{ $c->correo }}</td>
                            <td data-sort="{{ $c->telefono }}">{{ $c->telefono }}</td>
                            <td data-sort="{{ strtolower($c->tipoEvento->nombre ?? '') }}">{{ $c->tipoEvento->nombre ?? '—' }}</td>
                            <td data-sort="{{ $c->fecha_evento->format('Y-m-d') }}">{{ $c->fecha_evento->format('d/m/Y') }}</td>
                            <td data-sort="{{ $c->fecha_registro }}">{{ $c->fecha_registro->format('d/m/Y') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn-icon btn-editar"
                                            data-bs-toggle="modal" data-bs-target="#modalEditarCliente"
                                            data-id="{{ $c->id }}"
                                            data-nombre="{{ $c->nombre }}"
                                            data-correo="{{ $c->correo }}"
                                            data-telefono="{{ $c->telefono }}"
                                            data-tipo="{{ $c->tipo_evento_id }}"
                                            data-fecha="{{ $c->fecha_evento->format('Y-m-d') }}"
                                            data-mensaje="{{ $c->mensaje }}"
                                            title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <a href="mailto:{{ $c->correo }}" class="btn-icon" title="Enviar correo">
                                        <i class="bi bi-envelope"></i>
                                    </a>

                                    <a href="tel:{{ $c->telefono }}" class="btn-icon" title="Llamar">
                                        <i class="bi bi-telephone"></i>
                                    </a>

                                    <button type="button" class="btn-icon btn-icon-danger btn-eliminar"
                                            data-id="{{ $c->id }}"
                                            data-nombre="{{ $c->nombre }}"
                                            title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- VISTA DE TARJETAS --}}
        <div id="vistaTarjetas" style="display: none; padding: 2rem;">
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
                @foreach($clientes as $c)
                    <div class="tarjeta-cliente"
                         data-nombre="{{ $c->nombre }}"
                         data-mensaje="{{ $c->mensaje ?? '' }}"
                         style="background:#fff; border:1px solid rgba(0,0,0,0.06); padding:1.5rem; transition: all 0.3s ease; cursor: pointer;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #c9a96e, #a88a52); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.2rem;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div>
                                <h5 style="font-family: 'Playfair Display', serif; font-size: 1rem; margin: 0 0 0.2rem;">{{ $c->nombre }}</h5>
                                <small style="color: #888;">#{{ $c->id }}</small>
                            </div>
                        </div>
                        <div style="font-size: 0.8rem; color: #666; line-height: 1.8;">
                            <div><i class="bi bi-envelope" style="color: #c9a96e;"></i> {{ $c->correo }}</div>
                            <div><i class="bi bi-telephone" style="color: #c9a96e;"></i> {{ $c->telefono }}</div>
                            <div><i class="bi bi-calendar-heart" style="color: #c9a96e;"></i> {{ $c->tipoEvento->nombre ?? '—' }}</div>
                            <div><i class="bi bi-calendar-check" style="color: #c9a96e;"></i> {{ $c->fecha_evento->format('d/m/Y') }}</div>
                        </div>
                        <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                            <button type="button" class="btn-icon btn-editar"
                                    data-bs-toggle="modal" data-bs-target="#modalEditarCliente"
                                    data-id="{{ $c->id }}"
                                    data-nombre="{{ $c->nombre }}"
                                    data-correo="{{ $c->correo }}"
                                    data-telefono="{{ $c->telefono }}"
                                    data-tipo="{{ $c->tipo_evento_id }}"
                                    data-fecha="{{ $c->fecha_evento->format('Y-m-d') }}"
                                    data-mensaje="{{ $c->mensaje }}"
                                    title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="mailto:{{ $c->correo }}" class="btn-icon" title="Enviar correo">
                                <i class="bi bi-envelope"></i>
                            </a>
                            <a href="tel:{{ $c->telefono }}" class="btn-icon" title="Llamar">
                                <i class="bi bi-telephone"></i>
                            </a>
                            <button type="button" class="btn-icon btn-icon-danger btn-eliminar"
                                    data-id="{{ $c->id }}"
                                    data-nombre="{{ $c->nombre }}"
                                    title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div id="sinResultados" class="empty-state" style="display:none;">
            <i class="bi bi-search"></i>
            <h5>Sin resultados</h5>
        </div>
    @endif
</div>

{{-- MODAL NUEVO CLIENTE --}}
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
                            <input type="text" name="nombre" class="form-control-admin" required maxlength="50" placeholder="Ej: Juan Pérez">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Email *</label>
                            <input type="email" name="correo" class="form-control-admin" required maxlength="60" placeholder="ejemplo@correo.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Teléfono *</label>
                            <input type="tel" name="telefono" class="form-control-admin" required maxlength="10" placeholder="5512345678">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Tipo de Evento *</label>
                            <select name="tipo_evento_id" class="form-control-admin" required>
                                <option value="">Seleccionar...</option>
                                @foreach($tiposEvento->groupBy('categoria') as $categoria => $tipos)
                                    <optgroup label="{{ ucfirst($categoria) }}">
                                        @foreach($tipos as $tipo)
                                            <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Fecha del Evento *</label>
                            <input type="date" name="fecha_evento" class="form-control-admin" required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label-admin">Mensaje</label>
                            <textarea name="mensaje" class="form-control-admin" rows="3" maxlength="2000" placeholder="Requerimientos especiales..."></textarea>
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

{{-- MODAL EDITAR CLIENTE --}}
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
                            <input type="text" name="nombre" id="edit_nombre" class="form-control-admin" required maxlength="50">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Email *</label>
                            <input type="email" name="correo" id="edit_correo" class="form-control-admin" required maxlength="60">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Teléfono *</label>
                            <input type="tel" name="telefono" id="edit_telefono" class="form-control-admin" required maxlength="10">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-admin">Tipo de Evento *</label>
                            <select name="tipo_evento_id" id="edit_tipo" class="form-control-admin" required>
                                @foreach($tiposEvento->groupBy('categoria') as $categoria => $tipos)
                                    <optgroup label="{{ ucfirst($categoria) }}">
                                        @foreach($tipos as $tipo)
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

{{-- MODAL CONFIRMAR ELIMINAR --}}
<div class="modal fade" id="modalConfirmEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 0;">
            <div class="modal-body text-center" style="padding: 2.5rem 2rem;">
                <div style="width: 70px; height: 70px; margin: 0 auto 1.5rem; background: #fef5f5; border: 2px solid #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-trash" style="font-size: 2rem; color: #dc3545;"></i>
                </div>
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 400; margin: 0 0 0.5rem; color: #1a1a1a;">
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

{{-- MODAL VER MENSAJE --}}
<div class="modal fade" id="modalVerMensaje" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 0;">
            <div class="modal-header" style="background: #1a1a1a; color: #fff; border: none; padding: 1.5rem 2rem;">
                <h5 class="modal-title" style="font-family: 'Playfair Display', serif; font-size: 1rem; letter-spacing: 3px; text-transform: uppercase;">
                    <i class="bi bi-chat-text"></i> Mensaje del cliente
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 2rem;">
                <p style="font-size: 0.75rem; color: #888; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0.5rem;">
                    Cliente: <strong id="mensajeClienteNombre" style="color:#1a1a1a;"></strong>
                </p>
                <div style="background:#faf9f7; padding: 1.5rem; border-left: 3px solid #c9a96e; min-height: 100px;">
                    <p id="mensajeClienteTexto" style="margin: 0; font-size: 0.9rem; color: #3a3a3a; line-height: 1.7; white-space: pre-wrap;"></p>
                </div>
            </div>
            <div class="modal-footer" style="border: none; padding: 1rem 2rem 2rem;">
                <button type="button" class="btn" data-bs-dismiss="modal"
                        style="background: #1a1a1a; color: #fff; border: none; padding: 0.75rem 2rem; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; border-radius: 0;">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

@endsection