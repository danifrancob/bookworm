<?php
declare(strict_types=1);

final class PrestamoController
{
    /** @return PrestamoDTO[] */
    public static function listarDeUsuarioActual(): array
    {
        UsuarioController::exigirSesion();
        return PrestamoService::listarDeUsuario((string) $_SESSION['usuario']['id']);
    }

    public static function procesarCreacion(): void
    {
        try {
            verificarCsrf();
            UsuarioController::exigirSesion();
            $idEjemplar = filter_var($_POST['ejemplar_id'] ?? null, FILTER_VALIDATE_INT);
            PrestamoService::crear((string) $_SESSION['usuario']['id'], is_int($idEjemplar) ? $idEjemplar : 0);
            $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'El préstamo se ha creado.'];
        } catch (Throwable $error) {
            $_SESSION['aviso'] = ['tipo' => 'error', 'texto' => $error->getMessage()];
        }
        header('Location: ' . url('prestamos'));
        exit;
    }
}
