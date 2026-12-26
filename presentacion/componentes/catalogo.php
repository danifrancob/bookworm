<?php
function pintar_documentos(array $documentos): void
{
    $portadas = [
        'books/covers/la-casa-de-los-espiritus.png',
        'books/covers/blue-sisters.png',
        'books/covers/normal-people.png',
        'books/covers/todo-lo-que-se-del-amor.png',
        'books/covers/vamos-a-morir-todos.png',
        'books/covers/pride-and-prejudice.png',
        'illustrations/library-window.png',
        'illustrations/library-shelf.png',
    ];

    if ($documentos === []) {
        ?>
        <p class="estado-vacio">No hay documentos para mostrar todavía.</p>
        <?php
        return;
    }
    ?>
    <div class="rejilla-libros">
        <?php foreach ($documentos as $indice => $documento): ?>
            <?php
            $titulo = $documento['titulo'];
            $autor = $documento['autor'] ?? 'Autor no indicado';
            $categoria = $documento['categoria'] ?? 'Lecturas';
            $ejemplares = $documento['ejemplares'];
            $disponibles = count(array_filter(
                $ejemplares,
                static fn (array $ejemplar): bool => $ejemplar['estado'] === 'disponible'
            ));
            $portadaGuardada = trim((string) ($documento['portada_url'] ?? ''));
            if ($portadaGuardada !== '') {
                $portadaUrl = preg_match('/^https?:\/\//i', $portadaGuardada) === 1
                    ? $portadaGuardada
                    : url_recurso($portadaGuardada);
            } else {
                $portadaUrl = url_recurso('presentacion/assets/' . $portadas[$indice % count($portadas)]);
            }
            ?>
            <article class="tarjeta-libro" data-documento>
                <img
                    src="<?= escapar($portadaUrl) ?>"
                    alt="Portada ilustrativa para <?= escapar($titulo) ?>"
                >
                <h2><?= escapar($titulo) ?></h2>
                <p><?= escapar($autor) ?></p>
                <span class="categoria-libro"><?= escapar($categoria) ?></span>
                <span class="disponibilidad-libro">
                    <?= $disponibles > 0 ? $disponibles . ' disponibles' : 'No disponible' ?>
                </span>
                <?php if (!empty($_SESSION['usuario']['id']) && $disponibles > 0): ?>
                    <?php foreach ($ejemplares as $ejemplar): ?>
                        <?php if ($ejemplar['estado'] !== 'disponible') continue; ?>
                        <form method="post" action="<?= escapar(url('prestamo')) ?>" data-solicitar-prestamo>
                            <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                            <input type="hidden" name="ejemplar_id" value="<?= escapar($ejemplar['id']) ?>">
                            <button class="boton boton-marron" type="submit">Solicitar préstamo</button>
                        </form>
                        <?php break; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <?php
}
