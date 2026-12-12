/**
 * ADMIN VIEWS - JS compartido
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ===== Buscador de clientes ===== */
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

    /* ===== Ordenar tablas ===== */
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

    /* ===== Cargar datos en modal de editar cliente ===== */
    document.querySelectorAll('.btn-editar').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_nombre').value = this.dataset.nombre;
            document.getElementById('edit_correo').value = this.dataset.correo;
            document.getElementById('edit_telefono').value = this.dataset.telefono;
            document.getElementById('edit_tipo').value = this.dataset.tipo;
            document.getElementById('edit_fecha').value = this.dataset.fecha;
            document.getElementById('edit_mensaje').value = this.dataset.mensaje || '';

            const form = document.getElementById('formEditarCliente');
            form.action = `/panel-yuno/clientes/${this.dataset.id}`;
        });
    });

});