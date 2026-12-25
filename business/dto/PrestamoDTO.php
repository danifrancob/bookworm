<?php
declare(strict_types=1);

final class PrestamoDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $usuarioId,
        public readonly int $ejemplarId,
        public readonly string $fechaPrestamo,
        public readonly ?string $fechaDevolucion,
        public readonly string $estado,
        public readonly ?string $titulo = null,
        public readonly ?string $portadaUrl = null
    ) {}

    public static function desdeFila(array $fila): self
    {
        return new self(
            (int) $fila['id'],
            (string) $fila['usuario_id'],
            (int) $fila['ejemplar_id'],
            (string) $fila['fecha_prestamo'],
            isset($fila['fecha_devolucion']) ? (string) $fila['fecha_devolucion'] : null,
            (string) $fila['estado'],
            isset($fila['titulo']) ? (string) $fila['titulo'] : null,
            isset($fila['portada_url']) ? (string) $fila['portada_url'] : null
        );
    }
}
