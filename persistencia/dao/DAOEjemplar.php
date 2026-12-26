<?php
class DAOEjemplar
{
    public function __construct(private readonly PDO $conexion) {}

    public function listarDisponibles(): array
    {
        $consulta = $this->conexion->query(
            "SELECT id, documento_id, codigo, estado FROM public.ejemplares WHERE estado = 'disponible' ORDER BY id"
        );
        return $consulta->fetchAll();
    }
}
