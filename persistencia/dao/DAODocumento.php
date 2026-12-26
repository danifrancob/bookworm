<?php
class DAODocumento
{
    public function __construct(private readonly PDO $conexion) {}

    public function listar(): array
    {
        $sql = <<<'SQL'
            SELECT d.id, d.titulo, d.autor, d.descripcion, d.portada_url,
                   c.nombre AS categoria_nombre, e.id AS ejemplar_id, e.estado AS ejemplar_estado
            FROM public.documentos AS d
            JOIN public.categorias AS c ON c.id = d.categoria_id
            LEFT JOIN public.ejemplares AS e ON e.documento_id = d.id
            ORDER BY d.titulo, e.id
            SQL;
        $filas = $this->conexion->query($sql)->fetchAll();
        $documentos = [];

        foreach ($filas as $fila) {
            $id = (int) $fila['id'];
            if (!isset($documentos[$id])) {
                $documentos[$id] = [
                    'id' => $id,
                    'titulo' => $fila['titulo'],
                    'autor' => $fila['autor'],
                    'descripcion' => $fila['descripcion'],
                    'portada_url' => $fila['portada_url'],
                    'categoria' => $fila['categoria_nombre'],
                    'ejemplares' => [],
                ];
            }
            if ($fila['ejemplar_id'] !== null) {
                $documentos[$id]['ejemplares'][] = [
                    'id' => $fila['ejemplar_id'],
                    'estado' => $fila['ejemplar_estado'],
                ];
            }
        }
        return array_values($documentos);
    }
}
