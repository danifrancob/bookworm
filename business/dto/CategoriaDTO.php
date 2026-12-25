<?php
declare(strict_types=1);

final class CategoriaDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly ?string $descripcion = null
    ) {}

    public static function desdeFila(array $fila): self
    {
        return new self((int) $fila['id'], (string) $fila['nombre'], isset($fila['descripcion']) ? (string) $fila['descripcion'] : null);
    }
}
