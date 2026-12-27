<?php

/*
 * Esta vista recibe los datos que prepara index.php y dibuja la página actual.
 * El HTML se genera en el servidor; app.js mejora después la navegación sin recargar.
 */

$escapar = static function ($valor): string {
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$recurso = static function (string $ruta) use ($presentacion): string {
    return $presentacion . '/assets/' . $ruta;
};

$urlsPagina = [
    'home' => url_pagina('inicio'),
    'catalog' => url_pagina('documentos'),
    'login' => url_pagina('inicio_sesion'),
    'signup' => url_pagina('registro'),
    'loans' => url_pagina('prestamos'),
    'profile' => url_pagina('usuarios'),
    'edit-profile' => url_pagina('editar_perfil'),
];

$perfil = [
    'nombre' => $userName,
    'correo' => $userEmail,
    'fecha_registro' => $userRegisteredAt,
    'generos' => is_array($usuario['generos'] ?? null) ? $usuario['generos'] : [],
];

/*
 * La barra se comparte entre todas las páginas.
 * $paginaActiva permite marcar el enlace de la sección actual.
 */
$navegacion = static function (string $paginaActiva = '') use (
    $urlsPagina,
    $recurso,
    $isAuthenticated,
    $escapar
): string {
    ob_start();
    ?>
    <header class="brand-nav">
        <a class="brand" href="<?= $escapar($urlsPagina['home']) ?>" data-go="home">
            <img src="<?= $escapar($recurso('logos/bookworm-quill-mark-brown.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>

        <button
            class="menu-toggle"
            type="button"
            data-action="toggle-menu"
            aria-label="Abrir menú"
            aria-expanded="false"
            aria-controls="site-menu"
        >
            <span></span><span></span><span></span>
        </button>

        <nav id="site-menu" aria-label="Menú principal">
            <a
                class="<?= $paginaActiva === 'home' ? 'active' : '' ?>"
                href="<?= $escapar($urlsPagina['home']) ?>"
                data-go="home"
            >
                <img src="<?= $escapar($recurso('icons/navigation/home-light.svg')) ?>" alt="">
                Inicio
            </a>

            <a
                class="<?= $paginaActiva === 'catalog' ? 'active' : '' ?>"
                href="<?= $escapar($urlsPagina['catalog']) ?>"
                data-go="catalog"
            >
                <img src="<?= $escapar($recurso('icons/books/open-book-light.svg')) ?>" alt="">
                Catálogo
            </a>

            <a
                class="<?= $paginaActiva === 'loans' ? 'active' : '' ?>"
                href="<?= $escapar($urlsPagina['loans']) ?>"
                data-go="loans"
            >
                <img src="<?= $escapar($recurso('icons/books/open-book-light.svg')) ?>" alt="">
                Mis libros
            </a>

            <button type="button" class="nav-search" data-action="open-search">
                <img src="<?= $escapar($recurso('icons/actions/search-light.svg')) ?>" alt="">
                <span>Buscar libros…</span>
            </button>

            <?php if ($isAuthenticated): ?>
                <a
                    class="avatar-button <?= $paginaActiva === 'profile' ? 'active' : '' ?>"
                    href="<?= $escapar($urlsPagina['profile']) ?>"
                    data-go="profile"
                    aria-label="Perfil"
                >
                    <img src="<?= $escapar($recurso('icons/profile/user-circle.svg')) ?>" alt="">
                    <span>Perfil</span>
                </a>
            <?php else: ?>
                <a
                    class="nav-login <?= $paginaActiva === 'login' ? 'active' : '' ?>"
                    href="<?= $escapar($urlsPagina['login']) ?>"
                    data-go="login"
                >
                    Iniciar sesión
                </a>
            <?php endif; ?>
        </nav>
    </header>
    <?php

    return (string) ob_get_clean();
};

/* Solo hace falta pedir los documentos cuando la página los va a mostrar. */
$documentos = [];
$errorCatalogo = false;
if (in_array($page, ['home', 'catalog'], true)) {
    try {
        $documentos = ControladorDocumento::listar();
    } catch (Throwable $error) {
        // La vista sigue siendo utilizable aunque el servicio de datos no responda.
        error_log('Bookworm: no se pudo cargar el catálogo: ' . $error->getMessage());
        $errorCatalogo = true;
    }
}

$portadasPorTitulo = [
    'La casa de los espíritus' => 'books/covers/la-casa-de-los-espiritus.png',
    'Las hermanas Blue' => 'books/covers/blue-sisters.png',
    'Gente normal' => 'books/covers/normal-people.png',
    'Todo lo que sé sobre el amor' => 'books/covers/todo-lo-que-se-del-amor.png',
    'Vamos a morir todos' => 'books/covers/vamos-a-morir-todos.png',
    'Orgullo y prejuicio' => 'books/covers/pride-and-prejudice.png',
];

$lomosDisponibles = [
    'books/spines/gold-embossed-leather.png',
    'books/spines/olive-lily-leather.png',
    'books/spines/burgundy-rose.png',
    'books/spines/dusty-rose-victorian.png',
    'books/spines/ivory-leather.png',
];

/*
 * Añadimos a cada documento el primer ejemplar disponible y el dibujo del lomo.
 * Esta lista se usa tanto en Inicio como en Catálogo.
 */
$libros = [];

foreach ($documentos as $indice => $documento) {
    $ejemplarDisponible = null;

    foreach ($documento['ejemplares'] as $ejemplar) {
        if ($ejemplar['estado'] === 'disponible') {
            $ejemplarDisponible = $ejemplar;
            break;
        }
    }

    $libros[] = [
        'titulo' => $documento['titulo'],
        'autor' => $documento['autor'] ?? '',
        'categoria' => $documento['categoria'],
        'descripcion' => $documento['descripcion'] ?? '',
        'portada' => $portadasPorTitulo[$documento['titulo']]
            ?? 'books/covers/la-casa-de-los-espiritus.png',
        'lomo' => $lomosDisponibles[$indice % count($lomosDisponibles)],
        'ejemplar_id' => $ejemplarDisponible['id'] ?? null,
        'estado' => $ejemplarDisponible === null ? 'No disponible' : 'Disponible',
    ];
}
?>

<?php if ($page === 'home'): ?>
    <!-- Página de inicio: tiene una presentación propia, pero comparte navegación. -->
    <div class="home-page">
        <?= $navegacion('home') ?>

        <section class="hero">
            <img class="hero-bg" src="<?= $escapar($recurso('backgrounds/home-reading-room.png')) ?>" alt="">
            <img class="botanical botanical-hero-top" src="<?= $escapar($recurso('illustrations/botanical-vine-transparent.png')) ?>" alt="" aria-hidden="true">
            <img class="botanical botanical-hero-edge" src="<?= $escapar($recurso('illustrations/botanical-vine-transparent.png')) ?>" alt="" aria-hidden="true">
            <div class="hero-copy">
                <span class="hero-eyebrow">BOOKWORM · BIBLIOTECA COMUNITARIA</span>
                <h1>Una biblioteca<br>para compartir<br><em>historias</em></h1>
                <p>Bookworm es una biblioteca digital comunitaria donde puedes añadir tus libros, pedir préstamos y descubrir historias de otros lectores.</p>
                <a class="hero-library-link" href="<?= $escapar($urlsPagina['catalog']) ?>" data-go="catalog" aria-label="Explorar catálogo">
                    <img src="<?= $escapar($recurso('previews/explore-library-button.png')) ?>" alt="Explorar catálogo">
                </a>
            </div>

            <a class="hero-scroll" href="#libros-destacados" aria-label="Descubrir libros destacados"><span></span></a>
        </section>

        <section class="featured-section" id="libros-destacados">
            <div class="section-heading">
                <div>
                    <h2>Libros destacados</h2>
                    <p>Descubre libros de nuestra comunidad, filtra por categorías y encuentra tu próxima lectura.</p>
                </div>
                <a href="<?= $escapar($urlsPagina['catalog']) ?>" data-go="catalog">
                    Ver catálogo completo →
                </a>
            </div>

            <div class="featured-grid">
                <?php foreach (array_slice($libros, 0, 5) as $libro): ?>
                    <button
                        class="featured-card"
                        data-book="<?= $escapar($libro['titulo']) ?>"
                        aria-label="Ver detalles de <?= $escapar($libro['titulo']) ?>"
                    >
                        <img src="<?= $escapar($recurso($libro['portada'])) ?>" alt="">
                        <span class="featured-details">
                            <strong><?= $escapar($libro['titulo']) ?></strong>
                            <span class="featured-author"><?= $escapar($libro['autor']) ?></span>
                            <em><?= $escapar($libro['categoria']) ?></em>
                            <span class="featured-description"><?= $escapar($libro['descripcion']) ?></span>
                            <span class="featured-action" aria-hidden="true">Ver más →</span>
                        </span>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="library-section" id="biblioteca-personal">
            <img class="botanical botanical-library" src="<?= $escapar($recurso('illustrations/botanical-vine-transparent.png')) ?>" alt="" aria-hidden="true">
            <div class="library-art">
                <img class="library-shelf-art" src="<?= $escapar($recurso('illustrations/library-shelf.png')) ?>" alt="Estantería de libros de una biblioteca">
                <button class="library-floating-book" type="button" data-action="open-feature-book" aria-label="Abrir libro destacado">
                    <img src="<?= $escapar($recurso('books/covers/pride-and-prejudice.png')) ?>" alt="">
                    <span class="book-sparkle sparkle-one">✦</span>
                    <span class="book-sparkle sparkle-two">✧</span>
                </button>
            </div>
            <div class="library-copy">
                <span class="section-kicker">TU RINCÓN DE LECTURA</span>
                <h2>Crea tu biblioteca personal</h2>
                <p>Lleva un registro de los libros que estás leyendo, los que has terminado y los que quieres leer.</p>
                <p>Ahora organiza tus lecturas y haz de Bookworm tu espacio de lectura.</p>
                <a class="brown-button" href="<?= $escapar($urlsPagina['loans']) ?>" data-go="loans">
                    Ver mis préstamos →
                </a>
            </div>
        </section>
        <div class="feature-book-popup" id="feature-book-popup" aria-hidden="true">
            <button class="feature-popup-backdrop" type="button" data-action="close-feature-book" aria-label="Cerrar libro"></button>
            <article class="feature-popup-card" role="dialog" aria-modal="true" aria-labelledby="feature-book-title">
                <button class="feature-popup-close" type="button" data-action="close-feature-book" aria-label="Cerrar">×</button>
                <div class="feature-popup-shelf">
                    <img src="<?= $escapar($recurso('books/covers/pride-and-prejudice.png')) ?>" alt="Portada de Orgullo y prejuicio">
                </div>
                <div class="feature-popup-copy">
                    <span class="section-kicker">UN LIBRO TE ESTÁ ESPERANDO</span>
                    <h2 id="feature-book-title">Orgullo y prejuicio</h2>
                    <p class="feature-popup-author">Jane Austen</p>
                    <p>Una historia sobre el amor, la sociedad y los prejuicios, para volver a leer una y otra vez.</p>
                    <a class="brown-button" href="<?= $escapar($urlsPagina['catalog']) ?>" data-go="catalog">Descubrir en el catálogo →</a>
                </div>
            </article>
        </div>

        <section class="newsletter">
            <img class="botanical botanical-newsletter" src="<?= $escapar($recurso('illustrations/botanical-vine-transparent.png')) ?>" alt="" aria-hidden="true">
            <div class="newsletter-copy">
                <span class="section-kicker">UNA CARTA DE NUESTRA BIBLIOTECA</span>
                <h2>Suscríbete a nuestro boletín</h2>
                <p>Recibe recomendaciones de lectura, novedades del catálogo y pequeñas historias de nuestra comunidad.</p>
                <form class="newsletter-form" id="newsletter-form">
                    <label class="sr-only" for="newsletter-email">Tu correo electrónico</label>
                    <span class="newsletter-input-wrap">
                        <span aria-hidden="true">✉</span>
                        <input id="newsletter-email" name="email" type="email" required maxlength="254" autocomplete="email" placeholder="Tu correo electrónico">
                    </span>
                    <button class="newsletter-submit" type="submit">Suscribirme <span aria-hidden="true">→</span></button>
                </form>
                <p class="newsletter-feedback" id="newsletter-feedback" aria-live="polite"></p>
            </div>
            <img src="<?= $escapar($recurso('illustrations/newsletter-reader.png')) ?>" alt="Libros y una taza de té en un rincón de lectura">
        </section>
    </div>

<?php elseif ($page === 'catalog'): ?>
    <!-- Catálogo: muestra las categorías que realmente tienen documentos. -->
    <div class="catalog-page">
        <img class="catalog-bg" src="<?= $escapar($recurso('backgrounds/catalog-library.png')) ?>" alt="">
        <?= $navegacion('catalog') ?>

        <aside class="catalog-panel">
            <h1>Catálogo</h1>
            <p>Encuentra tu próxima historia.</p>
            <small>CATEGORÍAS</small>

            <div class="filter-grid">
                <button class="selected" data-category="Todos">Todos</button>
                <?php foreach (array_values(array_unique(array_column($libros, 'categoria'))) as $categoria): ?>
                    <button data-category="<?= $escapar($categoria) ?>">
                        <?= $escapar($categoria) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <button class="filters-button" data-action="reset-filters">Restablecer filtros</button>
            <p class="selection">
                <b>Selección actual</b>
                <span>Todos</span>
            </p>
        </aside>

        <div class="shelf-books">
            <?php foreach ($libros as $indice => $libro): ?>
                <button
                    style="--i:<?= (int) $indice ?>"
                    class="shelf-book"
                    data-book="<?= $escapar($libro['titulo']) ?>"
                >
                    <img src="<?= $escapar($recurso($libro['lomo'])) ?>" alt="" aria-hidden="true">
                    <span class="book-title-badge"><?= $escapar($libro['titulo']) ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <p class="shelf-hint">Acerca el cursor y extrae un libro de la estantería.</p>
    </div>

<?php elseif ($page === 'login'): ?>
    <div class="auth-page login-page">
        <?= $navegacion('login') ?>
        <main class="auth-stage" aria-label="Iniciar sesión en Bookworm">
            <img class="auth-spread-art" src="<?= $escapar($recurso('illustrations/bookworm-open-book-original.png')) ?>" alt="" aria-hidden="true">
            <div class="auth-left-page">
                <span class="auth-page-kicker">EMPIEZA UNA NUEVA HISTORIA</span>
                <h2>Tu próxima aventura comienza aquí</h2>
                <a class="auth-invite-action" href="<?= $escapar($urlsPagina['signup']) ?>" data-go="signup">Crear mi cuenta <b aria-hidden="true">↗</b></a>
            </div>
            <section class="auth-right-page login-panel">
                <span class="auth-page-kicker">NOS ALEGRA VOLVER A VERTE</span>
                <h1 class="auth-page-title">Iniciar sesión</h1>
                <p class="auth-page-intro">Abre tu biblioteca y continúa donde lo dejaste.</p>
                <form id="login-form">
                    <label class="form-label">Correo electrónico
                        <input class="form-control" name="email" type="email" required autocomplete="email" placeholder="Tu correo electrónico">
                    </label>
                    <label class="form-label">Contraseña
                        <span class="password-wrap">
                            <input class="form-control" name="password" type="password" required autocomplete="current-password" placeholder="Tu contraseña">
                            <button type="button" data-action="toggle-password" aria-label="Mostrar contraseña">
                                <img src="<?= $escapar($recurso('icons/security/eye-outline.svg')) ?>" alt="">
                            </button>
                        </span>
                    </label>
                    <p class="form-error" id="login-error" role="alert"></p>
                    <button class="form-submit auth-submit" type="submit">Iniciar sesión</button>
                </form>
                <a class="back-link" href="<?= $escapar($urlsPagina['home']) ?>" data-go="home">← Volver a inicio</a>
            </section>
        </main>
    </div>

<?php elseif ($page === 'signup'): ?>
    <div class="auth-page signup-page">
        <?= $navegacion() ?>
        <main class="auth-stage signup-stage" aria-label="Crear una cuenta en Bookworm">
            <img class="auth-spread-art" src="<?= $escapar($recurso('illustrations/bookworm-open-book-original.png')) ?>" alt="" aria-hidden="true">
            <div class="auth-left-page">
                <span class="auth-page-kicker">BOOKWORM</span>
                <h2>Las mejores historias empiezan con una página en blanco.</h2>
                <a class="auth-invite-action" href="<?= $escapar($urlsPagina['home']) ?>" data-go="home">Volver a la biblioteca <b aria-hidden="true">↗</b></a>
            </div>
            <form class="auth-right-page signup-form" id="signup-form">
                <span class="auth-page-kicker">TU HISTORIA EMPIEZA AQUÍ</span>
                <h1 class="auth-page-title">Crea tu cuenta</h1>
                <label class="form-label">Nombre
                    <input class="form-control" name="name" required maxlength="80" autocomplete="name" placeholder="Tu nombre">
                </label>
                <label class="form-label">Correo electrónico
                    <input class="form-control" name="email" type="email" required maxlength="254" autocomplete="email" placeholder="Tu correo electrónico">
                </label>
                <label class="form-label">Contraseña
                    <input class="form-control" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Crea una contraseña">
                </label>
                <label class="form-label">Confirmar contraseña
                    <input class="form-control" name="confirm" type="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Repite tu contraseña">
                </label>
                <label class="terms">
                    <input name="accepted" type="checkbox" required>
                    <span>Acepto la <u>Política de Privacidad</u> y los <u>Términos de Uso</u>.</span>
                </label>
                <p class="form-error" id="signup-message" role="alert"></p>
                <button class="form-submit auth-submit" type="submit">Registrarse</button>
                <div class="auth-switch">
                    <span>¿Ya tienes una cuenta?</span>
                    <a href="<?= $escapar($urlsPagina['login']) ?>" data-go="login">Inicia sesión <b aria-hidden="true">→</b></a>
                </div>
            </form>
        </main>
    </div>

<?php elseif ($page === 'loans'): ?>
    <?php
    // Separamos los préstamos activos de los que ya fueron devueltos.
    $prestamos = ControladorPrestamo::listarDeUsuarioActual();
    $prestamosActivos = array_values(array_filter(
        $prestamos,
        static fn (array $prestamo): bool => $prestamo['estado'] === 'activo'
    ));
    $prestamosDevueltos = array_values(array_filter(
        $prestamos,
        static fn (array $prestamo): bool => $prestamo['estado'] === 'devuelto'
    ));
    $proximoPrestamo = $prestamosActivos[0] ?? null;
    ?>

    <!-- Mis préstamos: incluye la lista activa y el historial de devoluciones. -->
    <div class="loans-page">
        <?= $navegacion('loans') ?>

        <section class="loans-content">
            <h1>Mis préstamos</h1>
            <p class="loans-subtitle">Tus lecturas actuales, siempre a mano.</p>

            <div class="stats">
                <button data-action="scroll-loans">
                    <img src="<?= $escapar($recurso('icons/books/book-stack.svg')) ?>" alt="">
                    <span>Préstamos activos<b><?= count($prestamosActivos) ?></b></span>
                </button>
                <button data-action="scroll-loans">
                    <img src="<?= $escapar($recurso('icons/calendar/calendar-outline.svg')) ?>" alt="">
                    <span>Por devolver<b><?= count($prestamosActivos) ?></b></span>
                </button>
                <button data-action="scroll-history">
                    <img src="<?= $escapar($recurso('icons/time/history.svg')) ?>" alt="">
                    <span>Historial<b><?= count($prestamosDevueltos) ?></b></span>
                </button>
            </div>

            <div class="loans-columns">
                <div>
                    <h2>Libros que tienes contigo</h2>
                    <div class="loan-list">
                        <?php if ($prestamosActivos === []): ?>
                            <p>No tienes préstamos activos.</p>
                        <?php else: ?>
                            <?php foreach ($prestamosActivos as $prestamo): ?>
                                <?php
                                $portada = $portadasPorTitulo[$prestamo['titulo']]
                                    ?? 'books/covers/la-casa-de-los-espiritus.png';
                                $fechaLimite = (new DateTimeImmutable((string) $prestamo['fecha_prestamo']))
                                    ->modify('+30 days');
                                ?>

                                <article class="loan-card">
                                    <img
                                        class="loan-cover"
                                        src="<?= $escapar($recurso($portada)) ?>"
                                        alt="Portada de <?= $escapar($prestamo['titulo']) ?>"
                                    >

                                    <div class="loan-info">
                                        <h3><?= $escapar($prestamo['titulo']) ?></h3>
                                        <i><?= $escapar($prestamo['autor'] ?? '') ?></i>
                                        <small>Préstamo activo</small>
                                        <span class="progress-label">Progreso de lectura: <b>0%</b></span>
                                        <div class="progress"><span style="width:0%"></span></div>
                                    </div>

                                    <div class="due">
                                        <img src="<?= $escapar($recurso('icons/calendar/calendar-outline.svg')) ?>" alt="">
                                        <span>Devolver antes del</span>
                                        <b><?= $escapar($fechaLimite->format('d/m/Y')) ?></b>
                                    </div>

                                    <div class="loan-actions">
                                        <button data-return="<?= $escapar($prestamo['id']) ?>">Devolver</button>
                                        <button data-renew="<?= $escapar($prestamo['id']) ?>">Renovar préstamo</button>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="history">
                        <h2>Préstamos anteriores</h2>

                        <?php if ($prestamosDevueltos === []): ?>
                            <p>Aún no hay préstamos anteriores.</p>
                        <?php else: ?>
                            <?php foreach ($prestamosDevueltos as $prestamo): ?>
                                <?php
                                $portada = $portadasPorTitulo[$prestamo['titulo']]
                                    ?? 'books/covers/la-casa-de-los-espiritus.png';
                                ?>
                                <div>
                                    <img
                                        class="history-cover"
                                        src="<?= $escapar($recurso($portada)) ?>"
                                        alt="Portada de <?= $escapar($prestamo['titulo']) ?>"
                                    >
                                    <div class="history-book">
                                        <strong><?= $escapar($prestamo['titulo']) ?></strong>
                                        <i><?= $escapar($prestamo['autor'] ?? '') ?></i>
                                    </div>
                                    <div class="history-date">
                                        <img src="<?= $escapar($recurso('icons/status/check-circle-olive.svg')) ?>" alt="">
                                        <span>Devuelto el <?= $escapar($prestamo['fecha_devolucion'] ?? '') ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <aside class="next-return">
                    <h2>Próxima devolución</h2>

                    <?php if ($proximoPrestamo !== null): ?>
                        <?php
                        $fechaLimite = (new DateTimeImmutable((string) $proximoPrestamo['fecha_prestamo']))
                            ->modify('+30 days');
                        $portada = $portadasPorTitulo[$proximoPrestamo['titulo']]
                            ?? 'books/covers/la-casa-de-los-espiritus.png';
                        ?>

                        <img
                            class="loan-cover large"
                            src="<?= $escapar($recurso($portada)) ?>"
                            alt="Portada de <?= $escapar($proximoPrestamo['titulo']) ?>"
                        >
                        <h3><?= $escapar($proximoPrestamo['titulo']) ?></h3>
                        <i><?= $escapar($proximoPrestamo['autor'] ?? '') ?></i>
                        <strong>Devolución en 30 días</strong>
                        <p class="next-return-date">
                            <img src="<?= $escapar($recurso('icons/calendar/calendar-outline.svg')) ?>" alt="">
                            <span>Devolver antes del<br><b><?= $escapar($fechaLimite->format('d/m/Y')) ?></b></span>
                        </p>
                    <?php else: ?>
                        <p>No tienes devoluciones pendientes.</p>
                    <?php endif; ?>
                </aside>
            </div>
        </section>
    </div>

<?php elseif ($page === 'profile' || $page === 'edit-profile'): ?>
    <!-- Perfil: la misma estructura cambia según si se consulta o se edita. -->
    <?php $estaEditandoPerfil = $page === 'edit-profile'; ?>
    <div class="profile-page">
        <img class="profile-bg" src="<?= $escapar($recurso('backgrounds/profile-open-book.jpg')) ?>" alt="">
        <?= $navegacion('profile') ?>

        <div class="profile-book">
            <div class="profile-left">
                <img src="<?= $escapar($recurso('avatars/reader-profile.png')) ?>" alt="">
                <h1><?= $escapar($perfil['nombre']) ?></h1>
                <u>@<?= $escapar(explode('@', $perfil['correo'])[0]) ?></u>
                <blockquote>“La mente es el lugar al que siempre puedes recurrir para tener grandes ideas”</blockquote>
            </div>

            <div class="profile-right <?= $estaEditandoPerfil ? 'edit' : '' ?>">
                <div class="profile-title">
                    <h1>
                        <img class="profile-heading-icon" src="<?= $escapar($recurso('icons/profile/user-circle.svg')) ?>" alt="">
                        Mi perfil
                    </h1>

                    <?php if (!$estaEditandoPerfil): ?>
                        <a href="<?= $escapar($urlsPagina['edit-profile']) ?>" data-go="edit-profile">
                            <img src="<?= $escapar($recurso('icons/actions/edit-light.svg')) ?>" alt="">
                            Editar perfil
                        </a>
                    <?php endif; ?>
                </div>

                <?php if (!$estaEditandoPerfil): ?>
                    <section>
                        <h2>
                            <img class="profile-heading-icon" src="<?= $escapar($recurso('icons/profile/personal-info.svg')) ?>" alt="">
                            Información personal
                        </h2>
                        <dl>
                            <dt>Nombre:</dt>
                            <dd><?= $escapar($perfil['nombre']) ?></dd>
                            <dt>Correo electrónico:</dt>
                            <dd><?= $escapar($perfil['correo']) ?></dd>
                            <dt>Fecha de registro:</dt>
                            <dd>
                                <?= $escapar(
                                    $perfil['fecha_registro'] !== ''
                                        ? date('d/m/Y', strtotime($perfil['fecha_registro']))
                                        : '—'
                                ) ?>
                            </dd>
                        </dl>
                    </section>

                    <section>
                        <h2>
                            <img class="profile-heading-icon" src="<?= $escapar($recurso('icons/profile/book-open.svg')) ?>" alt="">
                            Preferencias de lectura
                        </h2>
                        <p>Géneros de interés</p>
                        <div class="genre-tags">
                            <?php foreach ($perfil['generos'] as $genero): ?>
                                <span><?= $escapar($genero) ?></span>
                            <?php endforeach; ?>
                            <a class="genre-add" href="<?= $escapar($urlsPagina['edit-profile']) ?>" data-go="edit-profile">
                                <img src="<?= $escapar($recurso('icons/actions/plus.svg')) ?>" alt="">
                                Añadir
                            </a>
                        </div>
                    </section>

                    <section>
                        <h2>
                            <img class="profile-heading-icon" src="<?= $escapar($recurso('icons/profile/settings-gear.svg')) ?>" alt="">
                            Ajustes de cuenta
                        </h2>
                        <button class="settings-row" data-action="logout">
                            <img src="<?= $escapar($recurso('icons/profile/sign-out.svg')) ?>" alt="">
                            <span>Cerrar sesión</span>
                            <span class="settings-arrow" aria-hidden="true">›</span>
                        </button>
                    </section>
                <?php else: ?>
                    <section>
                        <h2>
                            <img class="profile-heading-icon" src="<?= $escapar($recurso('icons/profile/personal-info.svg')) ?>" alt="">
                            Información personal
                        </h2>
                        <label class="form-label">
                            Nombre
                            <input class="form-control" id="profile-name" value="<?= $escapar($perfil['nombre']) ?>" maxlength="80">
                        </label>
                        <label class="form-label">
                            Correo electrónico
                            <input class="form-control" id="profile-email" value="<?= $escapar($perfil['correo']) ?>" readonly>
                        </label>
                    </section>

                    <section>
                        <h2>
                            <img class="profile-heading-icon" src="<?= $escapar($recurso('icons/profile/book-open.svg')) ?>" alt="">
                            Preferencias de lectura
                        </h2>
                        <p>Géneros de interés</p>
                        <div class="genre-tags">
                            <?php foreach ($perfil['generos'] as $indice => $genero): ?>
                                <span>
                                    <?= $escapar($genero) ?>
                                    <button data-remove-genre="<?= (int) $indice ?>">×</button>
                                </span>
                            <?php endforeach; ?>
                            <button data-action="add-genre">＋ Añadir</button>
                        </div>
                    </section>

                    <div class="edit-actions">
                        <button data-action="save-profile">Guardar cambios</button>
                        <a href="<?= $escapar($urlsPagina['profile']) ?>" data-go="profile">Cancelar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php elseif ($page === 'not-found'): ?>
    <?= $navegacion() ?>
    <main class="loans-content">
        <h1>Página no encontrada</h1>
        <p>La ruta que buscas no existe.</p>
        <a class="brown-button" href="<?= $escapar($urlsPagina['home']) ?>" data-go="home">Volver al inicio</a>
    </main>
<?php endif; ?>

<footer class="site-footer">
    © <?= date('Y') ?> Bookworm. Todos los derechos reservados.
</footer>
