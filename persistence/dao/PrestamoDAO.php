<?php
declare(strict_types=1);

final class PrestamoDAO
{
    public function __construct(private readonly PDO $conexion) {}

    /** @return PrestamoDTO[] */
    public function listarDeUsuario(string $usuarioId): array
    {
        $sql = <<<'SQL'
            SELECT p.id, p.usuario_id, p.ejemplar_id, p.fecha_prestamo, p.fecha_devolucion, p.estado,
                   d.titulo, d.portada_url
            FROM public.prestamos AS p
            JOIN public.ejemplares AS e ON e.id = p.ejemplar_id
            JOIN public.documentos AS d ON d.id = e.documento_id
            WHERE p.usuario_id = :usuario_id
            ORDER BY p.fecha_prestamo DESC
            SQL;
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute(['usuario_id' => $usuarioId]);
        return array_map(PrestamoDTO::desdeFila(...), $consulta->fetchAll());
    }

    public function crear(string $usuarioId, int $ejemplarId): PrestamoDTO
    {
        $gestionaTransaccion = !$this->conexion->inTransaction();
        if ($gestionaTransaccion) {
            $this->conexion->beginTransaction();
        }
        try {
            $bloqueo = $this->conexion->prepare(
                'SELECT id, estado FROM public.ejemplares WHERE id = :id FOR UPDATE'
            );
            $bloqueo->execute(['id' => $ejemplarId]);
            $ejemplar = $bloqueo->fetch();
            if (!is_array($ejemplar)) {
                throw new RuntimeException('No se encontró el ejemplar seleccionado.');
            }
            if ($ejemplar['estado'] !== 'disponible') {
                throw new RuntimeException('Ese ejemplar ya no está disponible.');
            }

            $actualizar = $this->conexion->prepare(
                "UPDATE public.ejemplares SET estado = 'prestado' WHERE id = :id"
            );
            $actualizar->execute(['id' => $ejemplarId]);
            $insertar = $this->conexion->prepare(
                "INSERT INTO public.prestamos (usuario_id, ejemplar_id, estado)
                 VALUES (:usuario_id, :ejemplar_id, 'activo')
                 RETURNING id, usuario_id, ejemplar_id, fecha_prestamo, fecha_devolucion, estado"
            );
            $insertar->execute(['usuario_id' => $usuarioId, 'ejemplar_id' => $ejemplarId]);
            $fila = $insertar->fetch();
            if (!is_array($fila)) {
                throw new RuntimeException('No se pudo crear el préstamo.');
            }
            if ($gestionaTransaccion) {
                $this->conexion->commit();
            }
            return PrestamoDTO::desdeFila($fila);
        } catch (Throwable $error) {
            if ($gestionaTransaccion && $this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }
            throw $error;
        }
    }
}
