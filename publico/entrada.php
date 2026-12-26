<?php
// El servidor integrado de PHP debe servir CSS, JavaScript e imágenes como
// archivos estáticos en lugar de volver a ejecutar este controlador.
if (PHP_SAPI === 'cli-server') {
    $rutaSolicitada = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    $raizProyecto = realpath(__DIR__ . '/..');
    $archivoSolicitado = is_string($rutaSolicitada)
        ? realpath(__DIR__ . '/..' . rawurldecode($rutaSolicitada))
        : false;

    if (
        $raizProyecto !== false
        && $archivoSolicitado !== false
        && str_starts_with($archivoSolicitado, $raizProyecto . DIRECTORY_SEPARATOR)
        && is_file($archivoSolicitado)
    ) {
        return false;
    }
}

require_once __DIR__ . '/../persistencia/configuracion/ConexionBD.php';

session_name('biblioteca_sesion');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/../logica/ValidadorDatos.php';
require_once __DIR__ . '/../logica/Autenticacion.php';
require_once __DIR__ . '/../persistencia/dao/DAOCategoria.php';
require_once __DIR__ . '/../persistencia/dao/DAODocumento.php';
require_once __DIR__ . '/../persistencia/dao/DAOEjemplar.php';
require_once __DIR__ . '/../persistencia/dao/DAOUsuario.php';
require_once __DIR__ . '/../persistencia/dao/DAOPrestamo.php';
require_once __DIR__ . '/../logica/ControladorAutenticacion.php';
require_once __DIR__ . '/../logica/ControladorUsuario.php';
require_once __DIR__ . '/../logica/ControladorDocumento.php';
require_once __DIR__ . '/../logica/ControladorPrestamo.php';

function url(string $pagina = 'inicio'): string
{
    $base = rtrim(dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/entrada.php')), '/.');

    return $base . '/entrada.php?pagina=' . rawurlencode($pagina);
}

function url_recurso(string $ruta): string
{
    $base = rtrim(dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/entrada.php')), '/.');

    if (str_ends_with($base, '/publico')) {
        $base = substr($base, 0, -strlen('/publico'));
    }

    return $base . '/' . ltrim($ruta, '/');
}

function escapar(string|int|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function token_csrf(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function verificarCsrf(): void
{
    $token = $_POST['csrf'] ?? '';

    if (!is_string($token) || !hash_equals(token_csrf(), $token)) {
        throw new RuntimeException('El formulario caducó. Recarga la página e inténtalo de nuevo.');
    }
}

function aviso_actual(): ?array
{
    $aviso = $_SESSION['aviso'] ?? null;
    unset($_SESSION['aviso']);

    return is_array($aviso) ? $aviso : null;
}

$pagina = $_GET['pagina'] ?? 'inicio';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rutaFormulario = is_string($pagina) ? $pagina : '';
    if (in_array($rutaFormulario, ['inicio_sesion', 'registro', 'cerrar_sesion'], true)) {
        ControladorAutenticacion::procesarFormulario($rutaFormulario);
    }
    if ($rutaFormulario === 'prestamo') {
        ControladorPrestamo::procesarCreacion();
    }
    ControladorUsuario::procesarFormulario($rutaFormulario);
}

$paginas = [
    'inicio' => __DIR__ . '/../presentacion/paginas/inicio.php',
    'inicio_sesion' => __DIR__ . '/../presentacion/paginas/inicio_sesion.php',
    'registro' => __DIR__ . '/../presentacion/paginas/registro.php',
    'usuarios' => __DIR__ . '/../presentacion/paginas/usuarios.php',
    'documentos' => __DIR__ . '/../presentacion/paginas/documentos.php',
    'ejemplares' => __DIR__ . '/../presentacion/paginas/ejemplares.php',
    'prestamos' => __DIR__ . '/../presentacion/paginas/prestamos.php',
];

if (!is_string($pagina) || !array_key_exists($pagina, $paginas)) {
    http_response_code(404);
    require __DIR__ . '/../presentacion/paginas/no_encontrado.php';
    exit;
}

require $paginas[$pagina];
