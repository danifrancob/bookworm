<?php
declare(strict_types=1);

final class UsuarioDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $nombre,
        public readonly string $correo
    ) {}

    public static function desdeFila(array $fila): self
    {
        return new self((string) $fila['id'], (string) $fila['nombre'], (string) $fila['correo']);
    }
}
