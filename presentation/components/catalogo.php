<?php
declare(strict_types=1);

function pintar_documentos(array $documentos): void
{
    $portadas = [
        '91666.png',
        '55b5f.png',
        '57c16.png',
        'caa4d.png',
        '8f0c5.png',
        'b3666.png',
        'f7815.png',
        'd5e3a.png',
    ];

    if ($documentos === []) {
        ?>
        <p class="empty-state">No hay documentos para mostrar todavía.</p>
        <?php
        return;
    }
    ?>
    <div class="book-grid">
        <?php foreach ($documentos as $indice => $documento): ?>
            <?php
            $titulo = $documento->titulo;
            $autor = $documento->autor ?? 'Autor no indicado';
            $categoria = $documento->categoria?->nombre ?? 'Lecturas';
            $ejemplares = $documento->ejemplares;
            $disponibles = count(array_filter(
                $ejemplares,
                static fn (EjemplarDTO $ejemplar): bool => $ejemplar->estado === 'disponible'
            ));
            $portadaGuardada = trim((string) ($documento->portadaUrl ?? ''));
            if ($portadaGuardada !== '') {
                $portadaUrl = preg_match('/^https?:\/\//i', $portadaGuardada) === 1
                    ? $portadaGuardada
                    : url_recurso($portadaGuardada);
            } else {
                $portadaUrl = url_recurso('presentation/assets/' . $portadas[$indice % count($portadas)]);
            }
            ?>
            <article class="book-card" data-documento>
                <img
                    src="<?= escapar($portadaUrl) ?>"
                    alt="Portada ilustrativa para <?= escapar($titulo) ?>"
                >
                <h2><?= escapar($titulo) ?></h2>
                <p><?= escapar($autor) ?></p>
                <span class="book-category"><?= escapar($categoria) ?></span>
                <span class="book-availability">
                    <?= $disponibles > 0 ? $disponibles . ' disponibles' : 'No disponible' ?>
                </span>
                <?php if (!empty($_SESSION['usuario']['id']) && $disponibles > 0): ?>
                    <?php foreach ($ejemplares as $ejemplar): ?>
                        <?php if ($ejemplar->estado !== 'disponible') continue; ?>
                        <form method="post" action="<?= escapar(url('prestamo')) ?>" data-solicitar-prestamo>
                            <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                            <input type="hidden" name="ejemplar_id" value="<?= escapar($ejemplar->id) ?>">
                            <button class="button button-brown" type="submit">Solicitar préstamo</button>
                        </form>
                        <?php break; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <?php
}
