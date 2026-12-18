@extends('admin.layouts.adminApp')

@section('title', 'Cotizaciones · Yuno')

@section('content')

<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Cotizaciones</h4>
            <small>Total: {{ $cotizaciones->count() }} cotizaciones</small>
        </div>
        <a href="{{ route('admin.cotizaciones.crear') }}" class="btn-primary-admin">
            <i class="bi bi-plus-circle"></i> Nueva Cotización
        </a>
    </div>

    @if($cotizaciones->isEmpty())
        <div class="empty-state">
            <i class="bi bi-file-earmark-text"></i>
            <h5>No hay cotizaciones</h5>
            <p>Crea la primera cotización con el botón "Nueva Cotización".</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cotizaciones as $c)
                        <tr>
                            <td><strong style="color:#c9a96e;">{{ $c->folio }}</strong></td>
                            <td>{{ $c->cliente->nombre ?? '—' }}</td>
                            <td><strong>${{ number_format($c->total, 2) }}</strong></td>
                            <td>
                                <span class="badge badge-{{
                                    $c->estado === 'aceptada' ? 'success' :
                                    ($c->estado === 'rechazada' ? 'danger' :
                                    ($c->estado === 'enviada' ? 'info' : 'warning'))
                                }}">
                                    {{ ucfirst($c->estado) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($c->fecha_creacion)->format('d/m/Y') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.cotizaciones.ver', $c->id) }}" class="btn-icon" title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.cotizaciones.pdf', $c->id) }}" class="btn-icon" title="PDF">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                    <button type="button" class="btn-icon btn-icon-danger btn-eliminar-cotizacion"
                                            data-id="{{ $c->id }}"
                                            data-folio="{{ $c->folio }}"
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
    @endif
</div>

{{-- ===== MODAL CONFIRMAR ELIMINAR COTIZACIÓN ===== --}}
<div class="modal fade" id="modalConfirmEliminarCotizacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 0;">
            <div class="modal-body text-center" style="padding: 2.5rem 2rem;">
                <div style="width: 70px; height: 70px; margin: 0 auto 1.5rem; background: #fef5f5; border: 2px solid #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-trash" style="font-size: 2rem; color: #dc3545;"></i>
                </div>
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 400; margin: 0 0 0.5rem; color: #1a1a1a;">
                    ¿Eliminar cotización?
                </h3>
                <p style="font-size: 0.85rem; color: #888; margin-bottom: 2rem;">
                    Vas a eliminar la cotización <strong id="folioEliminar"></strong>.<br>
                    Esta acción no se puede deshacer.
                </p>
                <div style="display: flex; gap: 0.75rem; justify-content: center;">
                    <button type="button" class="btn" data-bs-dismiss="modal"
                            style="background: transparent; border: 1px solid #ddd; color: #666; padding: 0.75rem 2rem; font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase; border-radius: 0;">
                        No
                    </button>
                    <form method="POST" id="formEliminarCotizacion" action="" style="margin: 0;">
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

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-eliminar-cotizacion').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const folio = this.dataset.folio || '';

            const folioEl = document.getElementById('folioEliminar');
            const form = document.getElementById('formEliminarCotizacion');

            if (folioEl) folioEl.textContent = folio;
            if (form) form.action = `/panel-yuno/cotizaciones/${id}`;

            const modalEl = document.getElementById('modalConfirmEliminarCotizacion');
            if (modalEl && typeof bootstrap !== 'undefined') {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        });
    });
});
</script>
@endpush