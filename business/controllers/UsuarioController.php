<?php
declare(strict_types=1);

final class UsuarioController
{
    public static function procesarFormulario(string $ruta): void
    {
        try {
            verificarCsrf();
            self::exigirSesion();
            if ($ruta !== 'usuarios') {
                throw new RuntimeException('La operación solicitada no está disponible.');
            }
            UsuarioService::actualizarPerfil(
                (string) $_SESSION['usuario']['id'],
                (string) ($_POST['nombre'] ?? '')
            );
            $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'El perfil se ha actualizado.'];
        } catch (Throwable $error) {
            $_SESSION['aviso'] = ['tipo' => 'error', 'texto' => $error->getMessage()];
        }
        header('Location: ' . url('usuarios'));
        exit;
    }

    public static function exigirSesion(): void
    {
        if (empty($_SESSION['usuario']['id'])) {
            $_SESSION['aviso'] = ['tipo' => 'error', 'texto' => 'Inicia sesión para ver esta página.'];
            header('Location: ' . url('login'));
            exit;
        }
    }
}
