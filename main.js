// ===================================================================
    // LÓGICA DE GESTIÓN DE CITAS (BARBERO)
    // ===================================================================
    const tablaCitas = document.querySelector('.table-citas');
    const container = document.querySelector('.container');

    function mostrarMensaje(texto, tipo = 'success') {
        if (!container) return;

        // Eliminar alertas anteriores
        container.querySelectorAll('.alert').forEach(a => a.remove());

        // Crear nueva alerta
        const alerta = document.createElement('div');
        alerta.className = `alert alert-${tipo} mt-3 fade show`;
        alerta.textContent = texto;

        const jumbotron = document.querySelector('.jumbotron');
        if (jumbotron) jumbotron.after(alerta);
        else container.prepend(alerta);

        // Desaparecer automáticamente
        setTimeout(() => {
            alerta.classList.remove('show');
            setTimeout(() => alerta.remove(), 500);
        }, 2500);
    }

    const botonesOriginales = `
        <button class="btn btn-sm btn-success btn-completar me-1">Completar</button>
        <button class="btn btn-sm btn-danger btn-cancelar">Cancelar</button>
    `;

    if (tablaCitas) {
        tablaCitas.addEventListener('click', (e) => {
            const boton = e.target.closest('button');
            const fila = e.target.closest('tr');
            const celdaAccion = e.target.closest('td');

            if (!boton || !fila) return;

            const nombreCliente = fila.querySelector('td:nth-child(2)')?.textContent.trim() || 'la cita';

            if (boton.classList.contains('btn-completar')) {
                mostrarMensaje(`✅ Cita de ${nombreCliente} completada con éxito.`, 'success');
                setTimeout(() => fila.remove(), 400);

            } else if (boton.classList.contains('btn-cancelar')) {
                if (!celdaAccion) return;
                celdaAccion.innerHTML = `
                    <span class="text-danger fw-bold me-2" style="font-size:0.85rem">¿Eliminar?</span>
                    <button class="btn btn-sm btn-outline-danger btn-confirmar me-1">Sí</button>
                    <button class="btn btn-sm btn-outline-secondary btn-no">No</button>
                `;

            } else if (boton.classList.contains('btn-confirmar')) {
                mostrarMensaje(`❌ Cita de ${nombreCliente} eliminada.`, 'danger');
                setTimeout(() => fila.remove(), 400);

            } else if (boton.classList.contains('btn-no')) {
                if (celdaAccion) celdaAccion.innerHTML = botonesOriginales;
            }
        });
    }

