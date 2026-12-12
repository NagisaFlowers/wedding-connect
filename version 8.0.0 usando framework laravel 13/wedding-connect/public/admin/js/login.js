/**
 * ADMIN LOGIN - JS
 * Recuperación de contraseña en 3 pasos
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ===== Cambiar entre pasos del modal ===== */
    window.mostrarPaso = function (paso) {
        document.querySelectorAll('.recovery-step').forEach(el => el.classList.remove('active'));
        const step = document.getElementById('step' + paso);
        if (step) step.classList.add('active');
    };

    /* ===== Validar contraseñas coincidentes ===== */
    const pass = document.getElementById('nuevo_password_rec');
    const confirm = document.getElementById('confirmar_password_rec');
    const btn = document.getElementById('btnCambiarPasswordRec');
    const msg = document.getElementById('passwordMatchMessageRec');

    if (pass && confirm && btn && msg) {
        function validar() {
            if (pass.value.length >= 4 && pass.value === confirm.value) {
                msg.innerHTML = '<span style="color:#198754;">✓ Las contraseñas coinciden</span>';
                btn.disabled = false;
            } else if (confirm.value.length > 0) {
                msg.innerHTML = '<span style="color:#dc3545;">Las contraseñas no coinciden</span>';
                btn.disabled = true;
            } else {
                msg.innerHTML = '';
                btn.disabled = false;
            }
        }
        pass.addEventListener('input', validar);
        confirm.addEventListener('input', validar);
        validar();
    }
});