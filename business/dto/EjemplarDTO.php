<?php
declare(strict_types=1);

final class EjemplarDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $documentoId,
        public readonly string $codigo,
        public readonly string $estado
    ) {}

    public static function desdeFila(array $fila): self
    {
        return new self((int) $fila['id'], (int) $fila['documento_id'], (string) $fila['codigo'], (string) $fila['estado']);
    }
}
