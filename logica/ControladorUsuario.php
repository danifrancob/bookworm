<?php
class ControladorUsuario
{
    public static function obtenerPerfilActual(): ?array
    {
        self::exigirSesion();
        $usuarios = ClienteSupabaseREST::get('usuarios', [
            'select' => 'id,nombre,correo',
            'id' => 'eq.' . (string) $_SESSION['usuario']['id'],
            'limit' => 1,
        ]);
        return $usuarios[0] ?? null;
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
            $usuarios = ClienteSupabaseREST::patch(
                'usuarios',
                ['id' => 'eq.' . (string) $_SESSION['usuario']['id']],
                ['nombre' => $nombre]
            );
            if ($usuarios === []) {
                throw new RuntimeException('No se encontró el perfil que quieres actualizar.');
            }
            $_SESSION['usuario']['nombre'] = $nombre;
            $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'El perfil se ha actualizado.'];
        } catch (Throwable $error) {
            if ($error instanceof RuntimeException && $error->getCode() >= 400) {
                error_log($error->getMessage());
            }
            $_SESSION['aviso'] = [
                'tipo' => 'error',
                'texto' => $error instanceof RuntimeException && $error->getCode() >= 400
                    ? 'No se pudo actualizar el perfil.'
                    : $error->getMessage(),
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
