<?php
define('PROJECT_ROOT', dirname(__DIR__));

spl_autoload_register(static function (string $className): void {
    $directories = [
        PROJECT_ROOT . '/persistencia/',
        PROJECT_ROOT . '/logica/',
    ];

    foreach ($directories as $directory) {
        $file = $directory . $className . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

$configuration = require PROJECT_ROOT . '/configuracion/app.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    session_name($configuration['session_name']);
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $configuration['session_secure'],
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function app_configuration(): array
{
    global $configuration;
    return $configuration;
}

function app_base_path(): string
{
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/entrada.php'));
    $directory = dirname($scriptName);
    return $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');
}

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user'])
        ? $_SESSION['user']
        : null;
}

function require_authenticated_user(): array
{
    $user = current_user();
    if ($user === null) {
        http_response_code(401);
        throw new RuntimeException('Debes iniciar sesión para continuar.');
    }
    return $user;
}

function request_csrf_token(): string
{
    return (string) ($_SESSION['csrf_token'] ?? '');
}

function send_json(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function request_json(): array
{
    $body = file_get_contents('php://input');
    $decoded = json_decode($body === false ? '' : $body, true);
    if (!is_array($decoded)) {
        throw new InvalidArgumentException('El cuerpo de la solicitud debe ser JSON válido.');
    }
    return $decoded;
}

function verify_csrf_token(): void
{
    $submittedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if ($submittedToken === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $name => $value) {
            if (strtolower($name) === 'x-csrf-token') {
                $submittedToken = $value;
                break;
            }
        }
    }
    if (!is_string($submittedToken) || !hash_equals(request_csrf_token(), $submittedToken)) {
        throw new InvalidArgumentException('La solicitud ha caducado. Recarga la página y vuelve a intentarlo.');
    }
}

function render_page(string $page): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Cache-Control: no-store');
    $allowedPages = ['home', 'catalog', 'inicio_sesion', 'signup', 'loans', 'profile', 'edit-profile'];
    if (!in_array($page, $allowedPages, true)) {
        http_response_code(404);
        $page = 'home';
    }
    if (in_array($page, ['loans', 'profile', 'edit-profile'], true) && current_user() === null) {
        header('Location: ' . app_base_path() . '/entrada.php?route=login&return=' . rawurlencode($page === 'loans' ? 'loans' : 'profile'));
        exit;
    }
    if (in_array($page, ['inicio_sesion', 'signup'], true) && current_user() !== null) {
        header('Location: ' . app_base_path() . '/entrada.php');
        exit;
    }
    $user = current_user();
    $isAuthenticated = $user !== null;
    $csrfToken = htmlspecialchars(request_csrf_token(), ENT_QUOTES, 'UTF-8');
    $pageName = htmlspecialchars($page, ENT_QUOTES, 'UTF-8');
    $userName = htmlspecialchars((string) ($user['name'] ?? 'Usuario'), ENT_QUOTES, 'UTF-8');
    $userEmail = htmlspecialchars((string) ($user['email'] ?? ''), ENT_QUOTES, 'UTF-8');
    $userRegisteredAt = htmlspecialchars((string) ($user['registeredAt'] ?? ''), ENT_QUOTES, 'UTF-8');
    $userGenres = htmlspecialchars(json_encode($user['genres'] ?? [], JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8');
    require PROJECT_ROOT . '/presentacion/vistas/layout.php';
}
