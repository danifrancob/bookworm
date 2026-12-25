<?php
declare(strict_types=1);

final class CategoriaDAO
{
    public function __construct(private readonly PDO $conexion) {}

    /** @return CategoriaDTO[] */
    public function listar(): array
    {
        $consulta = $this->conexion->query('SELECT id, nombre, descripcion FROM public.categorias ORDER BY nombre');
        return array_map(CategoriaDTO::desdeFila(...), $consulta->fetchAll());
    }
}
