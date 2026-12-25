<?php
declare(strict_types=1);

final class DocumentoDAO
{
    public function __construct(private readonly PDO $conexion) {}

    /** @return DocumentoDTO[] */
    public function listar(): array
    {
        $sql = <<<'SQL'
            SELECT d.id, d.categoria_id, d.titulo, d.autor, d.descripcion, d.portada_url,
                   c.id AS categoria_id_rel, c.nombre AS categoria_nombre, c.descripcion AS categoria_descripcion,
                   e.id AS ejemplar_id, e.documento_id AS ejemplar_documento_id,
                   e.codigo AS ejemplar_codigo, e.estado AS ejemplar_estado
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
                $categoria = CategoriaDTO::desdeFila([
                    'id' => $fila['categoria_id_rel'],
                    'nombre' => $fila['categoria_nombre'],
                    'descripcion' => $fila['categoria_descripcion'],
                ]);
                $documentos[$id] = [
                    'base' => new DocumentoDTO(
                        $id,
                        (int) $fila['categoria_id'],
                        (string) $fila['titulo'],
                        isset($fila['autor']) ? (string) $fila['autor'] : null,
                        isset($fila['descripcion']) ? (string) $fila['descripcion'] : null,
                        isset($fila['portada_url']) ? (string) $fila['portada_url'] : null,
                        $categoria
                    ),
                    'ejemplares' => [],
                ];
            }
            if ($fila['ejemplar_id'] !== null) {
                $documentos[$id]['ejemplares'][] = EjemplarDTO::desdeFila([
                    'id' => $fila['ejemplar_id'],
                    'documento_id' => $fila['ejemplar_documento_id'],
                    'codigo' => $fila['ejemplar_codigo'],
                    'estado' => $fila['ejemplar_estado'],
                ]);
            }
        }

        $resultado = [];
        foreach ($documentos as $elemento) {
            $base = $elemento['base'];
            $resultado[] = new DocumentoDTO(
                $base->id,
                $base->categoriaId,
                $base->titulo,
                $base->autor,
                $base->descripcion,
                $base->portadaUrl,
                $base->categoria,
                $elemento['ejemplares']
            );
        }
        return $resultado;
    }
}
