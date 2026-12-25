<?php
declare(strict_types=1);

final class UsuarioDAO
{
    public function __construct(private readonly PDO $conexion) {}

    public function obtenerPorId(string $id): ?UsuarioDTO
    {
        $consulta = $this->conexion->prepare('SELECT id, nombre, correo FROM public.usuarios WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $fila = $consulta->fetch();
        return is_array($fila) ? UsuarioDTO::desdeFila($fila) : null;
    }

    public function actualizarNombre(string $id, string $nombre): void
    {
        $consulta = $this->conexion->prepare('UPDATE public.usuarios SET nombre = :nombre WHERE id = :id');
        $consulta->execute(['nombre' => $nombre, 'id' => $id]);
        if ($consulta->rowCount() !== 1) {
            throw new RuntimeException('No se encontró el perfil que quieres actualizar.');
        }
    }
}
