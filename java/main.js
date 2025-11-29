console.log('✅ main.js cargado correctamente');

document.addEventListener('DOMContentLoaded', () => {
    // ===================================================================
    // LÓGICA DE GESTIÓN DEL FORMULARIO DE CITAS (CLIENTE)
    // ===================================================================
    const appointmentForm = document.getElementById('appointmentForm');
    const formMessage = document.getElementById('form-message');
    const serviceSelect = document.getElementById('service');

    const urlParams = new URLSearchParams(window.location.search);
    const selectedService = urlParams.get('servicio');

    if (selectedService && serviceSelect) {
        serviceSelect.value = selectedService;
    }

    if (appointmentForm) {
        appointmentForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (formMessage) {
                formMessage.textContent = '¡Tu cita ha sido enviada con éxito! Nos pondremos en contacto contigo pronto.';
                formMessage.style.color = 'green';
            }
            appointmentForm.reset();
        });
    }

})