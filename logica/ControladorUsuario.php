<?php
class ControladorUsuario
{
    public static function obtenerPerfilActual(): ?array
    {
        self::exigirSesion();
        return (new DAOUsuario(ConexionBD::conexionBaseDatos()))->obtenerPorId((string) $_SESSION['usuario']['id']);
    }

    public static function procesarFormulario(string $ruta): void
    {
        try {
            verificarCsrf();
            self::exigirSesion();
            if ($ruta !== 'usuarios') {
                throw new RuntimeException('La operación solicitada no está disponible.');
            }
            $nombre = ValidadorDatos::validarNombre((string) ($_POST['nombre'] ?? ''));
            (new DAOUsuario(ConexionBD::conexionBaseDatos()))->actualizarNombre((string) $_SESSION['usuario']['id'], $nombre);
            $_SESSION['usuario']['nombre'] = $nombre;
            $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'El perfil se ha actualizado.'];
        } catch (Throwable $error) {
            if ($error instanceof PDOException) {
                error_log($error->getMessage());
            }
            $_SESSION['aviso'] = [
                'tipo' => 'error',
                'texto' => $error instanceof PDOException ? 'No se pudo actualizar el perfil.' : $error->getMessage(),
            ];
        }
        header('Location: ' . url('usuarios'));
        exit;
    }

    public static function exigirSesion(): void
    {
        if (empty($_SESSION['usuario']['id'])) {
            $_SESSION['aviso'] = ['tipo' => 'error', 'texto' => 'Inicia sesión para ver esta página.'];
            header('Location: ' . url('inicio_sesion'));
            exit;
        }
    }
}
