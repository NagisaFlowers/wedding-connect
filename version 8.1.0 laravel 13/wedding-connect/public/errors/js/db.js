/**
 * ========================================
 * ERROR: SIN CONEXIÓN A BD
 * JavaScript de la pantalla amigable
 * ========================================
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ===== Botón "Reintentar" ===== */
    const btnRetry = document.querySelector('.btn-retry');
    if (btnRetry) {
        btnRetry.addEventListener('click', function () {
            // Animación de carga en el botón
            this.disabled = true;
            this.style.opacity = '0.6';
            this.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Reintentando...';

            // Recargar después de 400ms (da tiempo a ver el cambio)
            setTimeout(() => {
                window.location.reload();
            }, 400);
        });
    }

    /* ===== Auto-reintentar cada 30 segundos (opcional) ===== */
    // Descomenta las siguientes líneas si quieres que la página
    // se recargue automáticamente cada 30 segundos hasta que la BD vuelva:
    //
    // let secondsLeft = 30;
    // const description = document.querySelector('.description');
    // if (description) {
    //     const timer = document.createElement('p');
    //     timer.style.cssText = 'font-size:0.7rem;color:#aaa;margin-top:1rem;';
    //     description.after(timer);
    //
    //     setInterval(() => {
    //         secondsLeft--;
    //         timer.textContent = `Reintentando automáticamente en ${secondsLeft}s...`;
    //         if (secondsLeft <= 0) {
    //             window.location.reload();
    //         }
    //     }, 1000);
    // }

});