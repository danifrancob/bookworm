<?php
declare(strict_types=1);

final class AuthController
{
    public static function procesarFormulario(string $ruta): void
    {
        try {
            verificarCsrf();
            match ($ruta) {
                'login' => self::iniciarSesion(),
                'registro' => self::registrar(),
                'logout' => self::cerrarSesion(),
                default => throw new RuntimeException('La operación solicitada no está disponible.'),
            };
        } catch (Throwable $error) {
            $_SESSION['aviso'] = ['tipo' => 'error', 'texto' => $error->getMessage()];
            $destino = in_array($ruta, ['login', 'registro'], true) ? $ruta : 'dashboard';
            header('Location: ' . url($destino));
            exit;
        }
    }

    private static function iniciarSesion(): void
    {
        $respuesta = AuthService::iniciarSesion(
            (string) ($_POST['correo'] ?? ''),
            (string) ($_POST['contrasena'] ?? '')
        );
        if (empty($respuesta['access_token']) || empty($respuesta['user']['id'])) {
            throw new RuntimeException('No se pudo validar la cuenta.');
        }
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id' => (string) $respuesta['user']['id'],
            'correo' => (string) ($respuesta['user']['email'] ?? ''),
        ];
        $_SESSION['token_supabase'] = (string) $respuesta['access_token'];
        $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'Has iniciado sesión correctamente.'];
        header('Location: ' . url('dashboard'));
        exit;
    }

    private static function registrar(): void
    {
        AuthService::registrar(
            (string) ($_POST['nombre'] ?? ''),
            (string) ($_POST['correo'] ?? ''),
            (string) ($_POST['contrasena'] ?? '')
        );
        $_SESSION['aviso'] = [
            'tipo' => 'correcto',
            'texto' => 'Cuenta creada. Revisa tu correo si Supabase solicita confirmación.',
        ];
        header('Location: ' . url('login'));
        exit;
    }

    private static function cerrarSesion(): void
    {
        try {
            AuthService::cerrarSesion((string) ($_SESSION['token_supabase'] ?? ''));
        } catch (Throwable $error) {
            error_log($error->getMessage());
        }
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'Has cerrado la sesión.'];
        header('Location: ' . url('dashboard'));
        exit;
    }
}
