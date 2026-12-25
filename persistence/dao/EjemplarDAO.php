<?php
declare(strict_types=1);

final class EjemplarDAO
{
    public function __construct(private readonly PDO $conexion) {}

    /** @return EjemplarDTO[] */
    public function listarDisponibles(): array
    {
        $consulta = $this->conexion->query(
            "SELECT id, documento_id, codigo, estado FROM public.ejemplares WHERE estado = 'disponible' ORDER BY id"
        );
        return array_map(EjemplarDTO::desdeFila(...), $consulta->fetchAll());
    }
}
