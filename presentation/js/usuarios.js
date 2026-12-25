document.addEventListener('submit', function (evento) {
    const campoNombre = evento.target.querySelector('input[name="nombre"]');
    if (!campoNombre) {
        return;
    }
    campoNombre.value = campoNombre.value.trim();
    if (campoNombre.value.length < 2) {
        evento.preventDefault();
        campoNombre.setCustomValidity('El nombre debe tener al menos dos caracteres.');
        campoNombre.reportValidity();
    } else {
        campoNombre.setCustomValidity('');
    }
});
