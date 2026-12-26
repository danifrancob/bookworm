document.addEventListener('submit', function (evento) {
    const formulario = evento.target;
    if (formulario.matches('[data-validar-cuenta]')) {
        const correo = formulario.elements.correo.value.trim();
        const nombre = formulario.elements.nombre.value.trim();
        const patronCorreo = /^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i;
        const patronNombre = /^[\p{L}\p{M}][\p{L}\p{M} .’'-]{1,79}$/u;
        if (!patronNombre.test(nombre) || !patronCorreo.test(correo)) {
            evento.preventDefault();
            window.alert('Revisa el nombre y el correo electrónico.');
            return;
        }
    }
    if (formulario.matches('[data-validar-correo]')) {
        const correo = formulario.elements.correo.value.trim();
        if (!/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i.test(correo)) {
            evento.preventDefault();
            window.alert('Introduce un correo electrónico válido.');
            return;
        }
    }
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

