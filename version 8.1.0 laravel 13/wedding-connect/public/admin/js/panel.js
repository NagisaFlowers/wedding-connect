/**
 * ADMIN PANEL - Yuno 8.0.0
 * Menú hamburguesa universal
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ===== Reloj ===== */
    const liveTime = document.getElementById('liveTime');
    const liveDate = document.getElementById('liveDate');

    function updateClock() {
        const now = new Date();
        if (liveTime) {
            liveTime.textContent = now.toLocaleTimeString('es-MX', {
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        }
        if (liveDate) {
            liveDate.textContent = now.toLocaleDateString('es-MX', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
            });
        }
    }
    updateClock();
    setInterval(updateClock, 1000);

    /* ===== HAMBURGUESA (PC + móvil) ===== */
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarClose = document.getElementById('sidebarClose');

    function abrirSidebar() {
        if (sidebar) sidebar.classList.add('open');
        if (sidebarOverlay) sidebarOverlay.classList.add('active');

        // En desktop, empuja el contenido
        if (window.innerWidth > 992) {
            document.body.classList.add('sidebar-open-desktop');
        } else {
            document.body.style.overflow = 'hidden';
        }
    }

    function cerrarSidebar() {
        if (sidebar) sidebar.classList.remove('open');
        if (sidebarOverlay) sidebarOverlay.classList.remove('active');
        document.body.classList.remove('sidebar-open-desktop');
        document.body.style.overflow = '';
    }

    function toggleSidebar() {
        if (sidebar && sidebar.classList.contains('open')) {
            cerrarSidebar();
        } else {
            abrirSidebar();
        }
    }

    if (hamburgerBtn) hamburgerBtn.addEventListener('click', toggleSidebar);
    if (sidebarClose) sidebarClose.addEventListener('click', cerrarSidebar);
    if (sidebarOverlay) sidebarOverlay.addEventListener('click', cerrarSidebar);

    // Cerrar al hacer click en un link del sidebar
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', () => {
            if (link.tagName === 'A') {
                cerrarSidebar();
            }
        });
    });

    // Cerrar con ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') cerrarSidebar();
    });

    // Cerrar al cambiar de tamaño (por si el usuario redimensiona)
    window.addEventListener('resize', () => {
        if (window.innerWidth > 992 && document.body.classList.contains('sidebar-open-desktop')) {
            // En desktop queda abierto, no hace nada
        } else if (window.innerWidth <= 992) {
            document.body.classList.remove('sidebar-open-desktop');
        }
    });

    /* ===== Confirmar logout ===== */
    document.querySelectorAll('.logout-link').forEach(link => {
        link.addEventListener('click', function (e) {
            if (!confirm('¿Cerrar sesión?')) {
                e.preventDefault();
            }
        });
    });

    /* ===== Modal de mensajes automático ===== */
    const modalMensajeEl = document.getElementById('modalMensaje');
    if (modalMensajeEl && typeof bootstrap !== 'undefined') {
        const modalMensaje = new bootstrap.Modal(modalMensajeEl);
        modalMensaje.show();
    }

    /* ===== Validar contraseñas ===== */
    const passPanel = document.getElementById('nuevo_password_panel');
    const confirmPanel = document.getElementById('confirmar_password_panel');
    const msgPanel = document.getElementById('password_match_panel');
    const btnPanel = document.getElementById('btnCambiarPasswordPanel');

    if (passPanel && confirmPanel && msgPanel && btnPanel) {
        function validarPanel() {
            if (passPanel.value.length >= 4 && passPanel.value === confirmPanel.value) {
                msgPanel.innerHTML = '<span style="color:#198754;">Las contraseñas coinciden</span>';
                btnPanel.disabled = false;
            } else if (confirmPanel.value.length > 0) {
                msgPanel.innerHTML = '<span style="color:#dc3545;">Las contraseñas no coinciden</span>';
                btnPanel.disabled = true;
            } else {
                msgPanel.innerHTML = '';
                btnPanel.disabled = false;
            }
        }
        passPanel.addEventListener('input', validarPanel);
        confirmPanel.addEventListener('input', validarPanel);
        validarPanel();
    }

    /* =====================================================
    MODO OSCURO
    ===================================================== */
    const btnDarkMode = document.getElementById('btnToggleDarkMode');
    const darkModeIcon = document.getElementById('darkModeIcon');
    const darkModeText = document.getElementById('darkModeText');

    function aplicarModoOscuro(oscuro) {
        if (oscuro) {
            document.body.classList.add('dark-mode');
            if (darkModeIcon) darkModeIcon.className = 'bi bi-sun';
            if (darkModeText) darkModeText.textContent = 'Modo claro';
        } else {
            document.body.classList.remove('dark-mode');
            if (darkModeIcon) darkModeIcon.className = 'bi bi-moon';
            if (darkModeText) darkModeText.textContent = 'Modo oscuro';
        }
        localStorage.setItem('darkMode', oscuro ? '1' : '0');
    }

    // Cargar preferencia guardada
    const darkModeGuardado = localStorage.getItem('darkMode') === '1';
    aplicarModoOscuro(darkModeGuardado);

    if (btnDarkMode) {
        btnDarkMode.addEventListener('click', function () {
            const estaOscuro = document.body.classList.contains('dark-mode');
            aplicarModoOscuro(!estaOscuro);
        });
    }
});