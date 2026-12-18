/**
 * ADMIN VIEWS - JS compartido
 * Clientes, Eventos, Reportes
 */

document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       BUSCADOR DE CLIENTES
       ===================================================== */
    const buscadorClientes = document.getElementById('buscadorClientes');
    if (buscadorClientes) {
        buscadorClientes.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('#clientesTable tbody tr');
            let visible = 0;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (!query || text.includes(query)) {
                    row.style.display = '';
                    visible++;
                } else {
                    row.style.display = 'none';
                }
            });

            const sinRes = document.getElementById('sinResultados');
            if (sinRes) {
                sinRes.style.display = visible === 0 ? 'block' : 'none';
            }
        });
    }

    /* =====================================================
       ORDENAR TABLAS
       ===================================================== */
    window.ordenarTabla = function (colIndex, tableId = 'tablaDashboard') {
        const table = document.getElementById(tableId);
        if (!table) return;

        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const currentDir = table.dataset.sortDir === 'asc' ? 'desc' : 'asc';

        rows.sort((a, b) => {
            const aVal = a.children[colIndex]?.dataset.sort || a.children[colIndex]?.textContent || '';
            const bVal = b.children[colIndex]?.dataset.sort || b.children[colIndex]?.textContent || '';

            const aNum = parseFloat(aVal);
            const bNum = parseFloat(bVal);

            if (!isNaN(aNum) && !isNaN(bNum)) {
                return currentDir === 'asc' ? aNum - bNum : bNum - aNum;
            }
            return currentDir === 'asc'
                ? aVal.toString().localeCompare(bVal.toString())
                : bVal.toString().localeCompare(aVal.toString());
        });

        rows.forEach(row => tbody.appendChild(row));
        table.dataset.sortDir = currentDir;
    };

    /* =====================================================
       EDITAR CLIENTE
       ===================================================== */
    document.querySelectorAll('.btn-editar').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const nombreEl = document.getElementById('edit_nombre');
            const correoEl = document.getElementById('edit_correo');
            const telefonoEl = document.getElementById('edit_telefono');
            const tipoEl = document.getElementById('edit_tipo');
            const fechaEl = document.getElementById('edit_fecha');
            const mensajeEl = document.getElementById('edit_mensaje');
            const form = document.getElementById('formEditarCliente');

            if (nombreEl) nombreEl.value = this.dataset.nombre || '';
            if (correoEl) correoEl.value = this.dataset.correo || '';
            if (telefonoEl) telefonoEl.value = this.dataset.telefono || '';
            if (tipoEl) tipoEl.value = this.dataset.tipo || '';
            if (fechaEl) fechaEl.value = this.dataset.fecha || '';
            if (mensajeEl) mensajeEl.value = this.dataset.mensaje || '';

            if (form) {
                form.action = `/panel-yuno/clientes/${this.dataset.id}`;
            }
        });
    });

    /* =====================================================
       ELIMINAR CLIENTE
       ===================================================== */
    document.querySelectorAll('.btn-eliminar').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const id = this.dataset.id;
            const nombre = this.dataset.nombre || '';

            const nombreEl = document.getElementById('nombreEliminar');
            const form = document.getElementById('formEliminarCliente');

            if (nombreEl) nombreEl.textContent = nombre;
            if (form) form.action = `/panel-yuno/clientes/${id}`;

            const modalEl = document.getElementById('modalConfirmEliminar');
            if (modalEl && typeof bootstrap !== 'undefined') {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        });
    });

    /* =====================================================
       VER MENSAJE DEL CLIENTE
       (solo al click en la fila, NO en botones/links)
       ===================================================== */
    function abrirModalMensaje(nombre, mensaje) {
        const nombreEl = document.getElementById('mensajeClienteNombre');
        const mensajeEl = document.getElementById('mensajeClienteTexto');

        if (nombreEl) nombreEl.textContent = nombre;
        if (mensajeEl) mensajeEl.textContent = mensaje || '(Sin mensaje)';

        const modalEl = document.getElementById('modalVerMensaje');
        if (modalEl && typeof bootstrap !== 'undefined') {
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
    }

    // Click en fila de tabla
    document.querySelectorAll('.fila-cliente').forEach(fila => {
        fila.addEventListener('click', function (e) {
            // Si el click fue en un botón, link (<a>), o ícono → NO abrir
            if (e.target.closest('button, a, .btn-icon')) {
                return;
            }
            abrirModalMensaje(this.dataset.nombre, this.dataset.mensaje);
        });
    });

    // Click en tarjeta
    document.querySelectorAll('.tarjeta-cliente').forEach(tarjeta => {
        tarjeta.addEventListener('click', function (e) {
            if (e.target.closest('button, a, .btn-icon')) {
                return;
            }
            abrirModalMensaje(this.dataset.nombre, this.dataset.mensaje);
        });
    });

    /* =====================================================
       TOGGLE ENTRE VISTA DE TABLA Y TARJETAS
       ===================================================== */
    const btnVistaTabla = document.getElementById('btnVistaTabla');
    const btnVistaTarjetas = document.getElementById('btnVistaTarjetas');
    const vistaTabla = document.querySelector('.table-responsive');
    const vistaTarjetas = document.getElementById('vistaTarjetas');

    function mostrarTabla() {
        if (vistaTabla) vistaTabla.style.display = '';
        if (vistaTarjetas) vistaTarjetas.style.display = 'none';
        localStorage.setItem('vistaClientes', 'tabla');
        if (btnVistaTabla) {
            btnVistaTabla.style.background = '#1a1a1a';
            btnVistaTabla.style.color = '#fff';
        }
        if (btnVistaTarjetas) {
            btnVistaTarjetas.style.background = '';
            btnVistaTarjetas.style.color = '';
        }
    }

    function mostrarTarjetas() {
        if (vistaTabla) vistaTabla.style.display = 'none';
        if (vistaTarjetas) vistaTarjetas.style.display = 'block';
        localStorage.setItem('vistaClientes', 'tarjetas');
        if (btnVistaTarjetas) {
            btnVistaTarjetas.style.background = '#1a1a1a';
            btnVistaTarjetas.style.color = '#fff';
        }
        if (btnVistaTabla) {
            btnVistaTabla.style.background = '';
            btnVistaTabla.style.color = '';
        }
    }

    if (btnVistaTabla) btnVistaTabla.addEventListener('click', mostrarTabla);
    if (btnVistaTarjetas) btnVistaTarjetas.addEventListener('click', mostrarTarjetas);

    const vistaGuardada = localStorage.getItem('vistaClientes');
    if (vistaGuardada === 'tarjetas') {
        mostrarTarjetas();
    } else {
        mostrarTabla();
    }

});