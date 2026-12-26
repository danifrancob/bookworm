<?php
class ControladorPrestamo
{
    public static function listarDeUsuarioActual(): array
    {
        ControladorUsuario::exigirSesion();
        return (new DAOPrestamo(ConexionBD::conexionBaseDatos()))->listarDeUsuario((string) $_SESSION['usuario']['id']);
    }

    public static function procesarCreacion(): void
    {
        try {
            verificarCsrf();
            ControladorUsuario::exigirSesion();
            $idEjemplar = filter_var($_POST['ejemplar_id'] ?? null, FILTER_VALIDATE_INT);
            if (!is_int($idEjemplar) || $idEjemplar < 1) {
                throw new InvalidArgumentException('Selecciona un ejemplar válido.');
            }
            (new DAOPrestamo(ConexionBD::conexionBaseDatos()))->crear((string) $_SESSION['usuario']['id'], $idEjemplar);
            $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'El préstamo se ha creado.'];
        } catch (Throwable $error) {
            if ($error instanceof PDOException) {
                error_log($error->getMessage());
            }
            $_SESSION['aviso'] = [
                'tipo' => 'error',
                'texto' => $error instanceof PDOException ? 'No se pudo crear el préstamo.' : $error->getMessage(),
            ];
        }
        header('Location: ' . url('prestamos'));
        exit;
    }
}
