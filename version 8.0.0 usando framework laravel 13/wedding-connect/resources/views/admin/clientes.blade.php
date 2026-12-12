@extends('admin.layouts.app') <!-- llama el layout principal del panel de administración -->

@section('title', 'Clientes · Sistema de gestión Yuno')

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
            <div style="display: flex; gap: 0.5rem;">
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
                        <tr>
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
                                    <a href="mailto:{{ $c->correo }}" class="btn-icon" title="Email">
                                        <i class="bi bi-envelope"></i>
                                    </a>
                                    <a href="tel:{{ $c->telefono }}" class="btn-icon" title="Llamar">
                                        <i class="bi bi-telephone"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.clientes.destroy', $c->id) }}"
                                          style="display: inline;"
                                          onsubmit="return confirm('¿Eliminar a {{ addslashes($c->nombre) }}?')">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn-icon btn-icon-danger btn-eliminar"
                                                data-id="{{ $c->id }}"
                                                data-nombre="{{ $c->nombre }}"
                                                title="Eliminar">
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
        <div id="sinResultados" class="empty-state" style="display:none;">
            <i class="bi bi-search"></i>
            <h5>Sin resultados</h5>
        </div>
    @endif
</div>

@endsection