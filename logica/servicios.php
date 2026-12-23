<?php
declare(strict_types=1);

function iniciar_sesion(string $correo, string $contrasena): void {
    $correo = mb_strtolower(trim($correo));
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $contrasena === '' || strlen($contrasena) > 200) throw new InvalidArgumentException('Introduce un correo válido y tu contraseña.');
    $respuesta = supabase_peticion('POST', '/auth/v1/token?grant_type=password', ['email' => $correo, 'password' => $contrasena]);
    if (empty($respuesta['access_token']) || empty($respuesta['user']['id'])) throw new RuntimeException('No se pudo validar la cuenta.');
    session_regenerate_id(true);
    $_SESSION['usuario'] = ['id' => (string) $respuesta['user']['id'], 'correo' => $respuesta['user']['email'] ?? $correo];
    $_SESSION['token_supabase'] = $respuesta['access_token'];
    $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'Has iniciado sesión correctamente.'];
}
function registrar_usuario(string $nombre, string $correo, string $contrasena): void {
    $nombre = trim($nombre); $correo = mb_strtolower(trim($correo));
    if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 80) throw new InvalidArgumentException('El nombre debe tener entre 2 y 80 caracteres.');
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Introduce un correo electrónico válido.');
    if (strlen($contrasena) < 8 || strlen($contrasena) > 200) throw new InvalidArgumentException('La contraseña debe tener al menos 8 caracteres.');
    supabase_peticion('POST', '/auth/v1/signup', ['email' => $correo, 'password' => $contrasena, 'data' => ['nombre' => $nombre]]);
    $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'Cuenta creada. Si la verificación por correo está activada, confirma tu dirección antes de iniciar sesión.'];
}
function procesar_formulario(string $vista): void {
    try {
        comprobar_csrf();
        if ($vista === 'acceso') iniciar_sesion((string) ($_POST['correo'] ?? ''), (string) ($_POST['contrasena'] ?? ''));
        elseif ($vista === 'registro') registrar_usuario((string) ($_POST['nombre'] ?? ''), (string) ($_POST['correo'] ?? ''), (string) ($_POST['contrasena'] ?? ''));
        elseif ($vista === 'salir') { if (!empty($_SESSION['token_supabase'])) { try { supabase_peticion('POST', '/auth/v1/logout', [], (string) $_SESSION['token_supabase']); } catch (Throwable $e) { error_log($e->getMessage()); } } $_SESSION = []; session_regenerate_id(true); $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'Has cerrado la sesión.']; }
        else throw new RuntimeException('La operación solicitada no está disponible.');
        header('Location: ' . url($vista === 'acceso' ? 'catalogo' : ($vista === 'salir' ? '' : $vista))); exit;
    } catch (Throwable $error) { $_SESSION['aviso'] = ['tipo' => 'error', 'texto' => $error instanceof InvalidArgumentException ? $error->getMessage() : $error->getMessage()]; header('Location: ' . url($vista)); exit; }
}
