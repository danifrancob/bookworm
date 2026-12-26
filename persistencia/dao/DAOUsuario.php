<?php
class DAOUsuario
{
    public function __construct(private readonly PDO $conexion) {}

    public function obtenerPorCorreo(string $correo): ?array
    {
        $consulta = $this->conexion->prepare(
            'SELECT id, nombre, correo, contrasena_hash FROM public.usuarios WHERE correo = :correo'
        );
        $consulta->execute(['correo' => $correo]);
        $fila = $consulta->fetch();
        return is_array($fila) ? $fila : null;
    }

    public function crear(string $nombre, string $correo, string $contrasenaHash): array
    {
        $consulta = $this->conexion->prepare(
            'INSERT INTO public.usuarios (nombre, correo, contrasena_hash)
             VALUES (:nombre, :correo, :contrasena_hash) RETURNING id, nombre, correo'
        );
        $consulta->execute([
            'nombre' => $nombre,
            'correo' => $correo,
            'contrasena_hash' => $contrasenaHash,
        ]);
        return $consulta->fetch();
    }

    public function obtenerPorId(string $id): ?array
    {
        $consulta = $this->conexion->prepare('SELECT id, nombre, correo FROM public.usuarios WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $fila = $consulta->fetch();
        return is_array($fila) ? $fila : null;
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
