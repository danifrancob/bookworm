<?php
declare(strict_types=1);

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

require_once __DIR__ . '/../persistence/config/SupabaseClient.php';
SupabaseClient::cargarEntorno(__DIR__ . '/../.env');
$configuracionSupabase = SupabaseClient::configuracion();

session_name('biblioteca_sesion');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/../persistence/SupabaseAuth.php';
require_once __DIR__ . '/../business/validators/DataValidator.php';
require_once __DIR__ . '/../business/dto/CategoriaDTO.php';
require_once __DIR__ . '/../business/dto/EjemplarDTO.php';
require_once __DIR__ . '/../business/dto/DocumentoDTO.php';
require_once __DIR__ . '/../business/dto/UsuarioDTO.php';
require_once __DIR__ . '/../business/dto/PrestamoDTO.php';
require_once __DIR__ . '/../persistence/dao/CategoriaDAO.php';
require_once __DIR__ . '/../persistence/dao/DocumentoDAO.php';
require_once __DIR__ . '/../persistence/dao/EjemplarDAO.php';
require_once __DIR__ . '/../persistence/dao/UsuarioDAO.php';
require_once __DIR__ . '/../persistence/dao/PrestamoDAO.php';
require_once __DIR__ . '/../business/services/AuthService.php';
require_once __DIR__ . '/../business/services/UsuarioService.php';
require_once __DIR__ . '/../business/services/DocumentoService.php';
require_once __DIR__ . '/../business/services/PrestamoService.php';
require_once __DIR__ . '/../business/controllers/AuthController.php';
require_once __DIR__ . '/../business/controllers/UsuarioController.php';
require_once __DIR__ . '/../business/controllers/DocumentoController.php';
require_once __DIR__ . '/../business/controllers/PrestamoController.php';

function url(string $pagina = 'dashboard'): string
{
    $base = rtrim(dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/.');

    return $base . '/index.php?pagina=' . rawurlencode($pagina);
}

function url_recurso(string $ruta): string
{
    $base = rtrim(dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/.');

    if (str_ends_with($base, '/public')) {
        $base = substr($base, 0, -7);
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

$pagina = $_GET['pagina'] ?? 'dashboard';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rutaFormulario = is_string($pagina) ? $pagina : '';
    if (in_array($rutaFormulario, ['login', 'registro', 'logout'], true)) {
        AuthController::procesarFormulario($rutaFormulario);
    }
    if ($rutaFormulario === 'prestamo') {
        PrestamoController::procesarCreacion();
    }
    UsuarioController::procesarFormulario($rutaFormulario);
}

$paginas = [
    'dashboard' => __DIR__ . '/../presentation/pages/dashboard.php',
    'login' => __DIR__ . '/../presentation/pages/login.php',
    'registro' => __DIR__ . '/../presentation/pages/registro.php',
    'usuarios' => __DIR__ . '/../presentation/pages/usuarios.php',
    'documentos' => __DIR__ . '/../presentation/pages/documentos.php',
    'ejemplares' => __DIR__ . '/../presentation/pages/ejemplares.php',
    'prestamos' => __DIR__ . '/../presentation/pages/prestamos.php',
];

if (!is_string($pagina) || !array_key_exists($pagina, $paginas)) {
    http_response_code(404);
    require __DIR__ . '/../presentation/pages/no_encontrado.php';
    exit;
}

require $paginas[$pagina];
