<?php
class ControladorAutenticacion
{
    public static function procesarFormulario(string $ruta): void
    {
        try {
            verificarCsrf();
            match ($ruta) {
                'inicio_sesion' => self::iniciarSesion(),
                'registro' => self::registrar(),
                'cerrar_sesion' => self::cerrarSesion(),
                default => throw new RuntimeException('La operación solicitada no está disponible.'),
            };
        } catch (Throwable $error) {
            if ($error instanceof PDOException || (!$error instanceof InvalidArgumentException && !$error instanceof RuntimeException)) {
                error_log($error->getMessage());
            }
            $mensaje = !$error instanceof PDOException && ($error instanceof InvalidArgumentException || $error instanceof RuntimeException)
                ? $error->getMessage()
                : 'No se pudo completar la operación. Inténtalo más tarde.';
            $_SESSION['aviso'] = ['tipo' => 'error', 'texto' => $mensaje];
            $destino = in_array($ruta, ['inicio_sesion', 'registro'], true) ? $ruta : 'inicio';
            header('Location: ' . url($destino));
            exit;
        }
    }

    private static function iniciarSesion(): void
    {
        $usuario = Autenticacion::iniciarSesion(
            (string) ($_POST['correo'] ?? ''),
            (string) ($_POST['contrasena'] ?? '')
        );
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'Has iniciado sesión correctamente.'];
        header('Location: ' . url('inicio'));
        exit;
    }

    private static function registrar(): void
    {
        Autenticacion::registrar(
            (string) ($_POST['nombre'] ?? ''),
            (string) ($_POST['correo'] ?? ''),
            (string) ($_POST['contrasena'] ?? '')
        );
        $_SESSION['aviso'] = [
            'tipo' => 'correcto',
            'texto' => 'Cuenta creada. Ya puedes iniciar sesión.',
        ];
        header('Location: ' . url('inicio_sesion'));
        exit;
    }

    private static function cerrarSesion(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'Has cerrado la sesión.'];
        header('Location: ' . url('inicio'));
        exit;
    }
}
