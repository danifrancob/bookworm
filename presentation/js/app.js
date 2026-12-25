document.addEventListener('submit', function (evento) {
    const formulario = evento.target;
    const mensaje = formulario.dataset.confirmar;

    if (mensaje && !window.confirm(mensaje)) {
        evento.preventDefault();
    }
});

document.addEventListener('click', function (evento) {
    const boton = evento.target.closest('[data-alternar-clave]');

    if (!boton) {
        return;
    }

    const campo = document.getElementById(boton.dataset.alternarClave);

    if (!campo) {
        return;
    }

    campo.type = campo.type === 'password' ? 'text' : 'password';
    boton.textContent = campo.type === 'password' ? 'Mostrar' : 'Ocultar';
});

