document.addEventListener('input', function (evento) {
    if (!evento.target.matches('[data-buscar-documentos]')) {
        return;
    }
    const busqueda = evento.target.value.trim().toLocaleLowerCase();
    document.querySelectorAll('[data-documento]').forEach(function (documento) {
        documento.hidden = !documento.textContent.toLocaleLowerCase().includes(busqueda);
    });
});
