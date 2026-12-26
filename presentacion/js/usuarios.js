document.addEventListener('submit', function (evento) {
    const campoNombre = evento.target.querySelector('input[name="nombre"]');
    if (!campoNombre) {
        return;
    }
    campoNombre.value = campoNombre.value.trim();
    const patronNombre = /^[\p{L}\p{M}][\p{L}\p{M} .’'-]{1,79}$/u;
    if (!patronNombre.test(campoNombre.value)) {
        evento.preventDefault();
        campoNombre.setCustomValidity('Escribe un nombre de 2 a 80 caracteres con letras y espacios.');
        campoNombre.reportValidity();
    } else {
        campoNombre.setCustomValidity('');
    }
});
