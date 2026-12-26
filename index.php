<?php

if (PHP_SAPI === 'cli-server') {
    $ruta = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    $raiz = realpath(__DIR__);
    $archivo = is_string($ruta) ? realpath(__DIR__ . rawurldecode($ruta)) : false;
    if ($raiz !== false && $archivo !== false && str_starts_with($archivo, $raiz . DIRECTORY_SEPARATOR) && is_file($archivo)) {
        return false;
    }
}

require_once __DIR__ . '/persistencia/ClienteSupabaseREST.php';
require_once __DIR__ . '/logica/ValidadorDatos.php';
require_once __DIR__ . '/logica/Autenticacion.php';
require_once __DIR__ . '/logica/ControladorDocumento.php';
require_once __DIR__ . '/logica/ControladorPrestamo.php';
require_once __DIR__ . '/logica/ControladorUsuario.php';

session_name('biblioteca_sesion');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function token_csrf(): string
{
    return (string) $_SESSION['csrf'];
}

function enviar_json(array $datos, int $estado = 200): never
{
    http_response_code($estado);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function url_pagina(string $pagina): string
{
    global $baseRutaAplicacion;
    $rutas = ['inicio' => '/', 'documentos' => '/catalogo', 'inicio_sesion' => '/inicio-sesion', 'registro' => '/registro', 'prestamos' => '/prestamos', 'usuarios' => '/perfil', 'editar_perfil' => '/perfil/editar'];
    return $baseRutaAplicacion . ($rutas[$pagina] ?? '');
}

$ruta = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?? '/');
$posIndex = strpos($ruta, '/index.php');
if ($posIndex !== false) {
    $baseRutaAplicacion = substr($ruta, 0, $posIndex);
} else {
    $baseRutaAplicacion = '';
}
$rutaRelativa = substr($ruta, strlen($baseRutaAplicacion));
$rutaRelativa = preg_replace('#^/index\.php#', '', $rutaRelativa) ?? $rutaRelativa;
$rutaRelativa = $rutaRelativa === '/' ? '' : $rutaRelativa;
if ($rutaRelativa === '/api') {
    require __DIR__ . '/logica/api.php';
    exit;
}

$paginas = [
    '' => 'home',
    '/catalogo' => 'catalog',
    '/inicio-sesion' => 'login',
    '/registro' => 'signup',
    '/prestamos' => 'loans',
    '/perfil' => 'profile',
    '/perfil/editar' => 'edit-profile',
];
$page = $paginas[$rutaRelativa] ?? 'not-found';
$usuario = $_SESSION['usuario'] ?? null;

if (in_array($page, ['loans', 'profile', 'edit-profile'], true) && empty($usuario['id'])) {
    header('Location: ' . url_pagina('inicio_sesion') . '?return=' . rawurlencode($page === 'loans' ? 'loans' : 'profile'));
    exit;
}
if (in_array($page, ['login', 'signup'], true) && !empty($usuario['id'])) {
    header('Location: ' . url_pagina('inicio'));
    exit;
}

$baseUrl = $baseRutaAplicacion;
$entryUrl = url_pagina('inicio');
$csrfToken = token_csrf();
$isAuthenticated = !empty($usuario['id']);
$userName = (string) ($usuario['nombre'] ?? 'Usuario');
$userEmail = (string) ($usuario['correo'] ?? '');
$userRegisteredAt = (string) ($usuario['fecha_registro'] ?? '');
$userGenres = json_encode($usuario['generos'] ?? [], JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT);

require __DIR__ . '/presentacion/vistas/layout.php';
