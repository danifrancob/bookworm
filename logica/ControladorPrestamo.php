<?php
class ControladorPrestamo
{
    public static function listarDeUsuarioActual(): array
    {
        ControladorUsuario::exigirSesion();
        $prestamos = ClienteSupabaseREST::get('prestamos', [
            'select' => 'id,usuario_id,ejemplar_id,fecha_prestamo,fecha_devolucion,estado,ejemplar:ejemplares(documento:documentos(titulo,portada_url))',
            'usuario_id' => 'eq.' . (string) $_SESSION['usuario']['id'],
            'order' => 'fecha_prestamo.desc',
        ]);
        foreach ($prestamos as &$prestamo) {
            $documento = $prestamo['ejemplar']['documento'] ?? [];
            $prestamo['titulo'] = $documento['titulo'] ?? 'Documento';
            $prestamo['portada_url'] = $documento['portada_url'] ?? null;
            unset($prestamo['ejemplar']);
        }
        unset($prestamo);
        return $prestamos;
    }


    /**
     * Ejecuta la devolución como una única transacción en PostgreSQL.
     * El préstamo y su ejemplar cambian juntos o no cambia ninguno.
     */
    public static function devolver(int $idPrestamo, string $idUsuario): array
    {
        if ($idPrestamo < 1 || trim($idUsuario) === '') {
            throw new InvalidArgumentException('El préstamo seleccionado no es válido.');
        }

        $resultado = ClienteSupabaseREST::rpc('bookworm_devolver_prestamo', [
            'p_id_prestamo' => $idPrestamo,
            'p_id_usuario' => $idUsuario,
        ]);

        // PostgREST devuelve el jsonb de la función como objeto/array JSON.
        if (isset($resultado[0]) && is_array($resultado[0])) {
            $resultado = $resultado[0];
        }
        if (!is_array($resultado)
            || (int) ($resultado['loanId'] ?? 0) !== $idPrestamo
            || empty($resultado['copyId'])
            || empty($resultado['returnedAt'])) {
            throw new RuntimeException('Supabase no ha confirmado la devolución del préstamo.');
        }

        return $resultado;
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
            $ejemplares = ClienteSupabaseREST::get('ejemplares', [
                'select' => 'id,estado',
                'id' => 'eq.' . $idEjemplar,
                'limit' => 1,
            ]);
            if (($ejemplares[0]['estado'] ?? null) !== 'disponible') {
                throw new RuntimeException('Ese ejemplar ya no está disponible.');
            }
            ClienteSupabaseREST::post('prestamos', [
                'usuario_id' => (string) $_SESSION['usuario']['id'],
                'ejemplar_id' => $idEjemplar,
                'estado' => 'activo',
            ]);
            $_SESSION['aviso'] = ['tipo' => 'correcto', 'texto' => 'El préstamo se ha creado.'];
        } catch (Throwable $error) {
            if ($error instanceof RuntimeException && $error->getCode() === 409) {
                $error = new RuntimeException('Ese ejemplar ya no está disponible.');
            } elseif ($error instanceof RuntimeException && $error->getCode() >= 400) {
                error_log($error->getMessage());
            }
            $_SESSION['aviso'] = [
                'tipo' => 'error',
                'texto' => $error instanceof RuntimeException && $error->getCode() >= 400
                    ? 'No se pudo crear el préstamo.'
                    : $error->getMessage(),
            ];
        }
        header('Location: ' . url('prestamos'));
        exit;
    }
}
