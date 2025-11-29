document.addEventListener('DOMContentLoaded', () => {
    const panelContenido = document.getElementById('panelContenido');
  
    let barberos = [
      { nombre: "Juan López", especialidad: "Cortes Clásicos", telefono: "300-123-4567" },
      { nombre: "Pedro Gómez", especialidad: "Degradados", telefono: "301-987-6543" }
    ];
  
    const servicios = [
      { nombre: "Corte Clásico", precio: "$20.000" },
      { nombre: "Afeitado Premium", precio: "$25.000" },
      { nombre: "Coloración", precio: "$30.000" }
    ];
  
    const reportes = {
      citasHoy: 12,
      servicioPopular: "Corte Clásico",
      ingresosDiarios: "$240.000"
    };
  
    // Mostrar tabla barberos
    document.getElementById('btnBarberos').addEventListener('click', () => {
      mostrarBarberos();
    });
  
    // Mostrar servicios
    document.getElementById('btnServicios').addEventListener('click', () => {
      mostrarContenido(`
        <h3 class="text-warning mb-3">Servicios Disponibles</h3>
        <table class="table table-dark table-striped">
          <thead><tr><th>Servicio</th><th>Precio</th></tr></thead>
          <tbody>
            ${servicios.map(s => `<tr><td>${s.nombre}</td><td>${s.precio}</td></tr>`).join('')}
          </tbody>
        </table>
      `);
    });
  
    // Mostrar reportes
    document.getElementById('btnReportes').addEventListener('click', () => {
      mostrarContenido(`
        <h3 class="text-warning mb-3">Resumen de Reportes</h3>
        <p><strong>Citas Hoy:</strong> ${reportes.citasHoy}</p>
        <p><strong>Servicio más solicitado:</strong> ${reportes.servicioPopular}</p>
        <p><strong>Ingresos del día:</strong> ${reportes.ingresosDiarios}</p>
      `);
    });
  
    function mostrarBarberos() {
      const tabla = `
        <h3 class="text-warning mb-3">Barberos Activos</h3>
        <table class="table table-dark table-striped">
          <thead><tr><th>Nombre</th><th>Especialidad</th><th>Teléfono</th></tr></thead>
          <tbody>
            ${barberos.map(b => `
              <tr>
                <td>${b.nombre}</td>
                <td>${b.especialidad}</td>
                <td>${b.telefono}</td>
              </tr>
            `).join('')}
          </tbody>
        </table>`;
      mostrarContenido(tabla);
    }
  
    function mostrarContenido(html) {
      panelContenido.innerHTML = html;
      panelContenido.style.display = "block";
      panelContenido.scrollIntoView({ behavior: "smooth" });
    }
  
    // Modal
    const addBtn = document.getElementById('btnAddBarbero');
    const modal = document.getElementById('barberModal');
    const closeModal = document.getElementById('closeModal');
    const form = document.getElementById('barberForm');
  
    addBtn.addEventListener('click', () => modal.style.display = 'flex');
    closeModal.addEventListener('click', () => modal.style.display = 'none');
    window.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });
  
    // Agregar barbero
    form.addEventListener('submit', e => {
      e.preventDefault();
      const nuevo = {
        nombre: document.getElementById('nombreBarbero').value,
        especialidad: document.getElementById('especialidadBarbero').value,
        telefono: document.getElementById('telefonoBarbero').value
      };
      barberos.push(nuevo);
      form.reset();
      modal.style.display = 'none';
      mostrarBarberos();
    });
  });
  