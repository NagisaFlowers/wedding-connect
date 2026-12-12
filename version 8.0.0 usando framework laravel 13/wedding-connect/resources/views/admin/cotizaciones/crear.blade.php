@extends('admin.layouts.app')

@section('title', 'Nueva Cotización · Sistema de gestión Yuno')

@section('content')

<div class="table-container">
    <div class="table-header">
        <div>
            <h4>Nueva Cotización</h4>
            <small>Completa los datos para generar la cotización</small>
        </div>
        <a href="{{ route('admin.cotizaciones') }}" class="btn-outline-admin">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <form method="POST" action="{{ route('admin.cotizaciones.store') }}" id="formCotizacion" style="padding: 2rem;">
        @csrf

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label-admin">Cliente *</label>
                <select name="cliente_id" class="form-control-admin" required>
                    <option value="">Seleccionar cliente...</option>
                    @foreach($clientes as $c)
                        <option value="{{ $c->id }}">{{ $c->nombre }} — {{ $c->correo }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label-admin">Fecha de validez</label>
                <input type="date" name="fecha_validez" class="form-control-admin"
                       value="{{ date('Y-m-d', strtotime('+30 days')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label-admin">Estado</label>
                <select name="estado" class="form-control-admin">
                    <option value="borrador">Borrador</option>
                    <option value="enviada">Enviada</option>
                    <option value="aceptada">Aceptada</option>
                </select>
            </div>
        </div>

        <h5 style="font-family:'Playfair Display',serif; margin-bottom:1rem;">Servicios</h5>

        <div id="serviciosContainer">
            <div class="servicio-row" style="display:grid;grid-template-columns:2fr 1fr 1fr 40px;gap:0.5rem;margin-bottom:0.5rem;">
                <input type="text" class="form-control-admin servicio-desc" placeholder="Descripción del servicio" value="">
                <input type="number" class="form-control-admin servicio-cant" placeholder="Cant." value="1" min="1">
                <input type="number" class="form-control-admin servicio-precio" placeholder="Precio" value="0" min="0" step="0.01">
                <button type="button" class="btn-icon btn-icon-danger quitar-servicio" style="height:100%;">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>

        <button type="button" id="agregarServicio" class="btn-outline-admin" style="margin-bottom: 2rem;">
            <i class="bi bi-plus"></i> Agregar servicio
        </button>

        <div class="row g-3 mb-4" style="max-width: 500px; margin-left: auto;">
            <div class="col-12">
                <label class="form-label-admin">Descuento ($)</label>
                <input type="number" name="descuento" id="descuento" class="form-control-admin" value="0" min="0" step="0.01">
            </div>
            <div class="col-12">
                <label class="form-label-admin">Anticipo ($)</label>
                <input type="number" name="anticipo" id="anticipo" class="form-control-admin" value="0" min="0" step="0.01">
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label-admin">Notas / Observaciones</label>
                <textarea name="notas" class="form-control-admin" rows="3" placeholder="Notas adicionales..."></textarea>
            </div>
        </div>

        <div style="background:#faf9f7;padding:1.5rem;margin-bottom:2rem;">
            <h5 style="font-family:'Playfair Display',serif;font-size:1rem;margin-bottom:1rem;">Resumen</h5>
            <div style="display:grid;grid-template-columns:1fr auto;gap:0.75rem;max-width:400px;margin-left:auto;">
                <span>Subtotal:</span>
                <strong id="resumenSubtotal">$0.00</strong>
                <span>Descuento:</span>
                <strong id="resumenDescuento">-$0.00</strong>
                <span>IVA (16%):</span>
                <strong id="resumenIVA">$0.00</strong>
                <span style="font-size:1.1rem;padding-top:0.75rem;border-top:1px solid #ddd;">Total:</span>
                <strong id="resumenTotal" style="font-size:1.1rem;color:#c9a96e;padding-top:0.75rem;border-top:1px solid #ddd;">$0.00</strong>
                <span>Anticipo:</span>
                <strong id="resumenAnticipo">$0.00</strong>
                <span style="padding-top:0.5rem;border-top:1px solid #ddd;">Saldo:</span>
                <strong id="resumenSaldo" style="color:#dc3545;padding-top:0.5rem;border-top:1px solid #ddd;">$0.00</strong>
            </div>
        </div>

        <input type="hidden" name="servicios" id="serviciosJson">
        <input type="hidden" name="subtotal" id="subtotalInput">

        <div style="display:flex;gap:1rem;justify-content:flex-end;">
            <a href="{{ route('admin.cotizaciones') }}" class="btn-outline-admin">Cancelar</a>
            <button type="submit" class="btn-primary-admin">
                <i class="bi bi-check"></i> Crear Cotización
            </button>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
const serviciosContainer = document.getElementById('serviciosContainer');
const btnAgregar = document.getElementById('agregarServicio');

function crearServicioRow() {
    const row = document.createElement('div');
    row.className = 'servicio-row';
    row.style.cssText = 'display:grid;grid-template-columns:2fr 1fr 1fr 40px;gap:0.5rem;margin-bottom:0.5rem;';
    row.innerHTML = `
        <input type="text" class="form-control-admin servicio-desc" placeholder="Descripción del servicio" value="">
        <input type="number" class="form-control-admin servicio-cant" placeholder="Cant." value="1" min="1">
        <input type="number" class="form-control-admin servicio-precio" placeholder="Precio" value="0" min="0" step="0.01">
        <button type="button" class="btn-icon btn-icon-danger quitar-servicio" style="height:100%;">
            <i class="bi bi-x"></i>
        </button>
    `;
    return row;
}

btnAgregar.addEventListener('click', () => {
    serviciosContainer.appendChild(crearServicioRow());
});

serviciosContainer.addEventListener('click', (e) => {
    if (e.target.closest('.quitar-servicio')) {
        const rows = serviciosContainer.querySelectorAll('.servicio-row');
        if (rows.length > 1) {
            e.target.closest('.servicio-row').remove();
            calcular();
        }
    }
});

function calcular() {
    let subtotal = 0;
    const servicios = [];

    serviciosContainer.querySelectorAll('.servicio-row').forEach(row => {
        const desc = row.querySelector('.servicio-desc').value.trim();
        const cant = parseFloat(row.querySelector('.servicio-cant').value) || 0;
        const precio = parseFloat(row.querySelector('.servicio-precio').value) || 0;
        const importe = cant * precio;

        if (desc && cant > 0) {
            servicios.push({ descripcion: desc, cantidad: cant, precio, importe });
            subtotal += importe;
        }
    });

    const descuento = parseFloat(document.getElementById('descuento').value) || 0;
    const anticipo = parseFloat(document.getElementById('anticipo').value) || 0;
    const subtotalConDesc = subtotal - descuento;
    const iva = subtotalConDesc * 0.16;
    const total = subtotalConDesc + iva;
    const saldo = total - anticipo;

    document.getElementById('resumenSubtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('resumenDescuento').textContent = '-$' + descuento.toFixed(2);
    document.getElementById('resumenIVA').textContent = '$' + iva.toFixed(2);
    document.getElementById('resumenTotal').textContent = '$' + total.toFixed(2);
    document.getElementById('resumenAnticipo').textContent = '$' + anticipo.toFixed(2);
    document.getElementById('resumenSaldo').textContent = '$' + saldo.toFixed(2);

    document.getElementById('serviciosJson').value = JSON.stringify(servicios);
    document.getElementById('subtotalInput').value = subtotal.toFixed(2);
}

serviciosContainer.addEventListener('input', calcular);
document.getElementById('descuento').addEventListener('input', calcular);
document.getElementById('anticipo').addEventListener('input', calcular);

calcular();
</script>
@endpush