<?php
class DAOCategoria
{
    public function __construct(private readonly PDO $conexion) {}

    public function listar(): array
    {
        $consulta = $this->conexion->query('SELECT id, nombre, descripcion FROM public.categorias ORDER BY nombre');
        return $consulta->fetchAll();
    }
}
