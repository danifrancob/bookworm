<?php
declare(strict_types=1);

session_name('bookworm_sesion');
session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']), 'samesite' => 'Lax']);
session_start();
require_once __DIR__ . '/../persistencia/cliente_supabase.php';
require_once __DIR__ . '/servicios.php';
require_once __DIR__ . '/../presentacion/vistas.php';

function ruta_base(): string {
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    return rtrim(dirname($script), '/.');
}
function url(string $ruta = ''): string { return ruta_base() . '/index.php' . ($ruta !== '' ? '?ruta=' . rawurlencode($ruta) : ''); }
function escapar(string|int|null $valor): string { return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function token_csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function comprobar_csrf(): void {
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(token_csrf(), $enviado)) throw new RuntimeException('La sesión del formulario ha caducado. Recarga la página e inténtalo de nuevo.');
}
function usuario_actual(): ?array { return isset($_SESSION['usuario']) && is_array($_SESSION['usuario']) ? $_SESSION['usuario'] : null; }
function exigir_usuario(): void { if (!usuario_actual()) { $_SESSION['aviso'] = ['tipo' => 'error', 'texto' => 'Inicia sesión para consultar tus préstamos.']; header('Location: ' . url('acceso')); exit; } }
function aviso_actual(): ?array { $aviso = $_SESSION['aviso'] ?? null; unset($_SESSION['aviso']); return is_array($aviso) ? $aviso : null; }
