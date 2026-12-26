<?php
$esc = static fn ($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$asset = static fn (string $ruta): string => $presentacion . '/assets/' . $ruta;
$pageUrls = [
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

$nav = static function (string $activo = '') use ($pageUrls, $asset, $isAuthenticated, $esc): string {
    ob_start();
    ?>
    <header class="brand-nav">
        <a class="brand" href="<?= $esc($pageUrls['home']) ?>" data-go="home"><img src="<?= $esc($asset('logos/bookworm-quill-mark-brown.png')) ?>" alt=""><span>Bookworm</span></a>
        <button class="menu-toggle" type="button" data-action="toggle-menu" aria-label="Abrir menú" aria-expanded="false" aria-controls="site-menu"><span></span><span></span><span></span></button>
        <nav id="site-menu" aria-label="Menú principal">
            <a class="<?= $activo === 'home' ? 'active' : '' ?>" href="<?= $esc($pageUrls['home']) ?>" data-go="home"><img src="<?= $esc($asset('icons/navigation/home-light.svg')) ?>" alt="">Inicio</a>
            <a class="<?= $activo === 'catalog' ? 'active' : '' ?>" href="<?= $esc($pageUrls['catalog']) ?>" data-go="catalog"><img src="<?= $esc($asset('icons/books/open-book-light.svg')) ?>" alt="">Catálogo</a>
            <a class="<?= $activo === 'loans' ? 'active' : '' ?>" href="<?= $esc($pageUrls['loans']) ?>" data-go="loans"><img src="<?= $esc($asset('icons/books/open-book-light.svg')) ?>" alt="">Mis libros</a>
            <button type="button" class="nav-search" data-action="open-search"><img src="<?= $esc($asset('icons/actions/search-light.svg')) ?>" alt=""><span>Buscar libros…</span></button>
            <?php if ($isAuthenticated): ?>
                <a class="avatar-button <?= $activo === 'profile' ? 'active' : '' ?>" href="<?= $esc($pageUrls['profile']) ?>" data-go="profile" aria-label="Perfil"><img src="<?= $esc($asset('icons/account/user-outline-brown.svg')) ?>" alt=""><span>Perfil</span></a>
            <?php else: ?>
                <a class="nav-login <?= $activo === 'login' ? 'active' : '' ?>" href="<?= $esc($pageUrls['login']) ?>" data-go="login">Iniciar sesión</a>
                <?php endif; ?>
        </nav>
    </header>
    <?php
    return (string) ob_get_clean();
};

$documentos = in_array($page, ['home', 'catalog'], true) ? ControladorDocumento::listar() : [];
$portadas = [
    'La casa de los espíritus' => 'books/covers/la-casa-de-los-espiritus.png',
    'Las hermanas Blue' => 'books/covers/blue-sisters.png',
    'Gente normal' => 'books/covers/normal-people.png',
    'Todo lo que sé sobre el amor' => 'books/covers/todo-lo-que-se-del-amor.png',
    'Vamos a morir todos' => 'books/covers/vamos-a-morir-todos.png',
    'Orgullo y prejuicio' => 'books/covers/pride-and-prejudice.png',
];
$lomitos = [
    'books/spines/gold-embossed-leather.png',
    'books/spines/olive-lily-leather.png',
    'books/spines/burgundy-rose.png',
    'books/spines/dusty-rose-victorian.png',
    'books/spines/ivory-leather.png',
];
$libros = [];
foreach ($documentos as $indice => $documento) {
    $disponible = null;
    foreach ($documento['ejemplares'] as $ejemplar) {
        if ($ejemplar['estado'] === 'disponible') {
            $disponible = $ejemplar;
            break;
        }
    }
    $libros[] = [
        'titulo' => $documento['titulo'],
        'autor' => $documento['autor'] ?? '',
        'categoria' => $documento['categoria'],
        'descripcion' => $documento['descripcion'] ?? '',
        'portada' => $portadas[$documento['titulo']] ?? 'books/covers/la-casa-de-los-espiritus.png',
        'lomo' => $lomitos[$indice % count($lomitos)],
        'ejemplar_id' => $disponible['id'] ?? null,
        'estado' => $disponible === null ? 'No disponible' : 'Disponible',
    ];
}
?>

<?php if ($page === 'home'): ?>
    <div class="home-page">
        <?= $nav('home') ?>
        <section class="hero">
            <img class="hero-bg" src="<?= $esc($asset('backgrounds/home-warm-gradient.png')) ?>" alt="">
            <img class="hero-books" src="<?= $esc($asset('illustrations/hero-bookshelf.png')) ?>" alt="">
            <img class="hero-window" src="<?= $esc($asset('illustrations/library-window.png')) ?>" alt="">
            <div class="hero-copy"><h1>Una biblioteca<br>para compartir<br>historias</h1><p>Bookworm es una biblioteca digital comunitaria donde puedes descubrir historias, consultar ejemplares disponibles y solicitar préstamos.</p><a class="hero-library-link" href="<?= $esc($pageUrls['catalog']) ?>" data-go="catalog" aria-label="Explorar biblioteca"><img src="<?= $esc($asset('previews/explore-library-button.png')) ?>" alt=""></a></div>
        </section>
        <section class="featured-section"><div class="section-heading"><div><h2>Libros destacados</h2><p>Descubre libros de nuestra comunidad, filtra por categorías y encuentra tu próxima lectura.</p></div><a href="<?= $esc($pageUrls['catalog']) ?>" data-go="catalog">Ver catálogo completo →</a></div>
            <div class="featured-grid">
                <?php foreach (array_slice($libros, 0, 5) as $libro): ?>
                    <button class="featured-card" data-book="<?= $esc($libro['titulo']) ?>" aria-label="Ver detalles de <?= $esc($libro['titulo']) ?>"><img src="<?= $esc($asset($libro['portada'])) ?>" alt=""><span class="featured-details"><strong><?= $esc($libro['titulo']) ?></strong><span class="featured-author"><?= $esc($libro['autor']) ?></span><em><?= $esc($libro['categoria']) ?></em><span class="featured-description"><?= $esc($libro['descripcion']) ?></span><span class="featured-action" aria-hidden="true">Ver más →</span></span></button>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="library-section"><img src="<?= $esc($asset('illustrations/library-shelf.png')) ?>" alt=""><div><h2>Crea tu biblioteca personal</h2><p>Lleva un registro de los libros que estás leyendo, los que has terminado y los que quieres leer.</p><p>Ahora organiza tus lecturas y haz de Bookworm tu espacio de lectura.</p><a class="brown-button" href="<?= $esc($pageUrls['loans']) ?>" data-go="loans">Ver mis préstamos →</a></div></section>
        <section class="newsletter"><div><h2>Descubre tu próxima lectura</h2><p>Explora el catálogo comunitario, encuentra libros disponibles y solicita tus préstamos desde Bookworm.</p><a class="form-submit" href="<?= $esc($pageUrls['catalog']) ?>" data-go="catalog">Explorar catálogo →</a></div><img src="<?= $esc($asset('illustrations/newsletter-reader.png')) ?>" alt=""></section>
    </div>
<?php elseif ($page === 'catalog'): ?>
    <div class="catalog-page"><img class="catalog-bg" src="<?= $esc($asset('backgrounds/catalog-library.png')) ?>" alt=""><?= $nav('catalog') ?>
        <aside class="catalog-panel"><h1>Catálogo</h1><p>Encuentra tu próxima historia.</p><small>CATEGORÍAS</small><div class="filter-grid"><button class="selected" data-category="Todos">Todos</button><?php foreach (array_values(array_unique(array_column($libros, 'categoria'))) as $categoria): ?><button data-category="<?= $esc($categoria) ?>"><?= $esc($categoria) ?></button><?php endforeach; ?></div><button class="filters-button" data-action="reset-filters">Restablecer filtros</button><p class="selection"><b>Selección actual</b><span>Todos</span></p></aside>
        <div class="shelf-books"><?php foreach ($libros as $indice => $libro): ?><button style="--i:<?= (int) $indice ?>" class="shelf-book" data-book="<?= $esc($libro['titulo']) ?>"><img src="<?= $esc($asset($libro['lomo'])) ?>" alt="" aria-hidden="true"><span class="book-title-badge"><?= $esc($libro['titulo']) ?></span></button><?php endforeach; ?></div><p class="shelf-hint">Acerca el cursor y extrae un libro de la estantería.</p><?php if (!$isAuthenticated): ?><a class="catalog-login" href="<?= $esc($pageUrls['login']) ?>" data-go="login">Iniciar sesión</a><?php endif; ?></div>
<?php elseif ($page === 'login'): ?>
    <div class="auth-page login-page"><?= $nav('login') ?><img class="auth-bg" src="<?= $esc($asset('backgrounds/login-library.png')) ?>" alt=""><div class="auth-panel login-panel"><a class="auth-logo" href="<?= $esc($pageUrls['home']) ?>" data-go="home"><img src="<?= $esc($asset('logos/bookworm-quill-mark-brown.png')) ?>" alt=""><h1>Bookworm</h1></a><form id="login-form"><label class="form-label">Correo electrónico<input class="form-control" name="email" type="email" required autocomplete="email" placeholder="Tu correo electrónico"></label><label class="form-label">Contraseña<span class="password-wrap"><input class="form-control" name="password" type="password" required autocomplete="current-password" placeholder="Tu contraseña"><button type="button" data-action="toggle-password"><img src="<?= $esc($asset('icons/security/eye-outline.svg')) ?>" alt="Mostrar contraseña"></button></span></label><p class="form-error" id="login-error"></p><button class="form-submit auth-submit">Iniciar sesión</button></form><p>¿Aún no tienes cuenta? <a href="<?= $esc($pageUrls['signup']) ?>" data-go="signup">Regístrate</a></p><a class="back-link" href="<?= $esc($pageUrls['home']) ?>" data-go="home">← Volver a inicio</a></div></div>
<?php elseif ($page === 'signup'): ?>
    <div class="auth-page signup-page"><?= $nav() ?><img class="auth-bg" src="<?= $esc($asset('backgrounds/signup-reading-desk.png')) ?>" alt=""><img class="signup-book-background" src="<?= $esc($asset('illustrations/signup-open-book.png')) ?>" alt="" aria-hidden="true"><a class="signup-brand" href="<?= $esc($pageUrls['home']) ?>" data-go="home"><img src="<?= $esc($asset('logos/bookworm-quill-mark-sepia.png')) ?>" alt=""><b>Bookworm</b></a><form class="signup-form" id="signup-form"><label class="form-label">Nombre<input class="form-control" name="name" required maxlength="80" autocomplete="name"></label><label class="form-label">Correo electrónico<input class="form-control" name="email" type="email" required maxlength="254" autocomplete="email"></label><label class="form-label">Contraseña<input class="form-control" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password"></label><label class="form-label">Confirmar contraseña<input class="form-control" name="confirm" type="password" required minlength="8" maxlength="72" autocomplete="new-password"></label><label class="terms"><input name="accepted" type="checkbox">Acepto la <u>Política de Privacidad</u> y los <u>Términos de Uso</u>.</label><p class="form-error" id="signup-message"></p><button class="form-submit auth-submit">Registrarse</button><p>¿Ya tienes una cuenta? <a href="<?= $esc($pageUrls['login']) ?>" data-go="login">Inicia sesión</a></p></form><a class="signup-back" href="<?= $esc($pageUrls['home']) ?>" data-go="home">← Volver a inicio</a></div>
<?php elseif ($page === 'loans'): ?>
    <?php $prestamos = ControladorPrestamo::listarDeUsuarioActual(); $activos = array_values(array_filter($prestamos, static fn (array $p): bool => $p['estado'] === 'activo')); $devueltos = array_values(array_filter($prestamos, static fn (array $p): bool => $p['estado'] === 'devuelto')); $proximo = $activos[0] ?? null; ?>
    <div class="loans-page"><?= $nav('loans') ?><section class="loans-content"><h1>Mis préstamos</h1><p class="loans-subtitle">Tus lecturas actuales, siempre a mano.</p><div class="stats"><button data-action="scroll-loans"><img src="<?= $esc($asset('icons/books/book-stack.svg')) ?>" alt=""><span>Préstamos activos<b><?= count($activos) ?></b></span></button><button data-action="scroll-loans"><img src="<?= $esc($asset('icons/calendar/calendar-outline.svg')) ?>" alt=""><span>Por devolver<b><?= count($activos) ?></b></span></button><button data-action="scroll-history"><img src="<?= $esc($asset('icons/time/history.svg')) ?>" alt=""><span>Historial<b><?= count($devueltos) ?></b></span></button></div><div class="loans-columns"><div><h2>Libros que tienes contigo</h2><div class="loan-list"><?php if ($activos === []): ?><p>No tienes préstamos activos.</p><?php else: foreach ($activos as $prestamo): $portada = $portadas[$prestamo['titulo']] ?? 'books/covers/la-casa-de-los-espiritus.png'; $vence = (new DateTimeImmutable((string) $prestamo['fecha_prestamo']))->modify('+30 days'); ?><article class="loan-card"><img class="loan-cover" src="<?= $esc($asset($portada)) ?>" alt="Portada de <?= $esc($prestamo['titulo']) ?>"><div class="loan-info"><h3><?= $esc($prestamo['titulo']) ?></h3><i><?= $esc($prestamo['autor'] ?? '') ?></i><small>Préstamo activo</small><span class="progress-label">Progreso de lectura: <b>0%</b></span><div class="progress"><span style="width:0%"></span></div></div><div class="due"><img src="<?= $esc($asset('icons/calendar/calendar-outline.svg')) ?>" alt=""><span>Devolver antes del</span><b><?= $esc($vence->format('d/m/Y')) ?></b></div><div class="loan-actions"><button data-return="<?= $esc($prestamo['id']) ?>">Devolver</button><button data-renew="<?= $esc($prestamo['id']) ?>">Renovar préstamo</button></div></article><?php endforeach; endif; ?></div><div class="history"><h2>Préstamos anteriores</h2><?php if ($devueltos === []): ?><p>Aún no hay préstamos anteriores.</p><?php else: foreach ($devueltos as $prestamo): ?><div><img class="history-cover" src="<?= $esc($asset($portadas[$prestamo['titulo']] ?? 'books/covers/la-casa-de-los-espiritus.png')) ?>" alt="Portada de <?= $esc($prestamo['titulo']) ?>"><div class="history-book"><strong><?= $esc($prestamo['titulo']) ?></strong><i><?= $esc($prestamo['autor'] ?? '') ?></i></div><div class="history-date"><img src="<?= $esc($asset('icons/status/check-circle-olive.svg')) ?>" alt=""><span>Devuelto el <?= $esc($prestamo['fecha_devolucion'] ?? '') ?></span></div></div><?php endforeach; endif; ?></div></div><aside class="next-return"><h2>Próxima devolución</h2><?php if ($proximo): $vence = (new DateTimeImmutable((string) $proximo['fecha_prestamo']))->modify('+30 days'); ?><img class="loan-cover large" src="<?= $esc($asset($portadas[$proximo['titulo']] ?? 'books/covers/la-casa-de-los-espiritus.png')) ?>" alt="Portada de <?= $esc($proximo['titulo']) ?>"><h3><?= $esc($proximo['titulo']) ?></h3><i><?= $esc($proximo['autor'] ?? '') ?></i><strong>Devolución en 30 días</strong><p class="next-return-date"><img src="<?= $esc($asset('icons/calendar/calendar-outline.svg')) ?>" alt=""><span>Devolver antes del<br><b><?= $esc($vence->format('d/m/Y')) ?></b></span></p><?php else: ?><p>No tienes devoluciones pendientes.</p><?php endif; ?></aside></div></section></div>
<?php elseif ($page === 'profile' || $page === 'edit-profile'): ?>
    <div class="profile-page"><img class="profile-bg" src="<?= $esc($asset('backgrounds/profile-open-book.jpg')) ?>" alt=""><?= $nav('profile') ?><div class="profile-book"><div class="profile-left"><img src="<?= $esc($asset('avatars/reader-profile.png')) ?>" alt=""><h1><?= $esc($perfil['nombre']) ?></h1><u>@<?= $esc(explode('@', $perfil['correo'])[0]) ?></u><blockquote>“La mente es el lugar al que siempre puedes recurrir para tener grandes ideas”</blockquote></div><div class="profile-right <?= $page === 'edit-profile' ? 'edit' : '' ?>"><div class="profile-title"><h1><img class="profile-heading-icon" src="<?= $esc($asset('icons/account/user-outline-brown.svg')) ?>" alt="">Mi perfil</h1><?php if ($page === 'profile'): ?><a href="<?= $esc($pageUrls['edit-profile']) ?>" data-go="edit-profile"><img src="<?= $esc($asset('icons/actions/edit-light.svg')) ?>" alt="">Editar perfil</a><?php endif; ?></div><?php if ($page === 'profile'): ?><section><h2><img class="profile-heading-icon" src="<?= $esc($asset('icons/account/user-outline-brown.svg')) ?>" alt="">Información personal</h2><dl><dt>Nombre:</dt><dd><?= $esc($perfil['nombre']) ?></dd><dt>Correo electrónico:</dt><dd><?= $esc($perfil['correo']) ?></dd><dt>Fecha de registro:</dt><dd><?= $esc($perfil['fecha_registro'] !== '' ? date('d/m/Y', strtotime($perfil['fecha_registro'])) : '—') ?></dd></dl></section><section><h2><img class="profile-heading-icon" src="<?= $esc($asset('icons/books/open-book-brown.svg')) ?>" alt="">Preferencias de lectura</h2><p>Géneros de interés</p><div class="genre-tags"><?php foreach ($perfil['generos'] as $genero): ?><span><?= $esc($genero) ?></span><?php endforeach; ?><a class="genre-add" href="<?= $esc($pageUrls['edit-profile']) ?>" data-go="edit-profile"><img src="<?= $esc($asset('icons/actions/plus.svg')) ?>" alt="">Añadir</a></div></section><section><h2><img class="profile-heading-icon" src="<?= $esc($asset('icons/actions/settings.svg')) ?>" alt="">Ajustes de cuenta</h2><button class="settings-row" data-action="logout"><img src="<?= $esc($asset('icons/account/sign-out-brown.svg')) ?>" alt=""><span>Cerrar sesión</span><span class="settings-arrow" aria-hidden="true">›</span></button></section><?php else: ?><section><h2><img class="profile-heading-icon" src="<?= $esc($asset('icons/account/user-outline-brown.svg')) ?>" alt="">Información personal</h2><label class="form-label">Nombre<input class="form-control" id="profile-name" value="<?= $esc($perfil['nombre']) ?>" maxlength="80"></label><label class="form-label">Correo electrónico<input class="form-control" id="profile-email" value="<?= $esc($perfil['correo']) ?>" readonly></label></section><section><h2><img class="profile-heading-icon" src="<?= $esc($asset('icons/books/open-book-brown.svg')) ?>" alt="">Preferencias de lectura</h2><p>Géneros de interés</p><div class="genre-tags"><?php foreach ($perfil['generos'] as $indice => $genero): ?><span><?= $esc($genero) ?> <button data-remove-genre="<?= (int) $indice ?>">×</button></span><?php endforeach; ?><button data-action="add-genre">＋ Añadir</button></div></section><div class="edit-actions"><button data-action="save-profile">Guardar cambios</button><a href="<?= $esc($pageUrls['profile']) ?>" data-go="profile">Cancelar</a></div><?php endif; ?></div></div></div>
<?php elseif ($page === 'not-found'): ?>
    <?= $nav() ?><main class="loans-content"><h1>Página no encontrada</h1><p>La ruta que buscas no existe.</p><a class="brown-button" href="<?= $esc($pageUrls['home']) ?>" data-go="home">Volver al inicio</a></main>
<?php endif; ?>
<footer class="site-footer">© <?= date('Y') ?> Bookworm. Todos los derechos reservados.</footer>
