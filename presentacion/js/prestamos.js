document.addEventListener('submit', function (evento) {
    if (evento.target.matches('[data-solicitar-prestamo]')
        && !window.confirm('¿Quieres solicitar este préstamo?')) {
        evento.preventDefault();
    }
});
