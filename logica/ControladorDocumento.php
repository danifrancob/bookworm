<?php
class ControladorDocumento
{
    public static function listar(): array
    {
        $documentos = ClienteSupabaseREST::get('documentos', [
            'select' => 'id,categoria_id,titulo,autor,descripcion,portada_url',
            'order' => 'titulo.asc',
        ]);
        $categorias = ClienteSupabaseREST::get('categorias', ['select' => 'id,nombre']);
        $ejemplares = ClienteSupabaseREST::get('ejemplares', ['select' => 'id,documento_id,estado']);
        $prestamosActivos = ClienteSupabaseREST::get('prestamos', [
            'select' => 'ejemplar_id',
            'estado' => 'eq.activo',
        ]);

        $nombresCategorias = [];
        foreach ($categorias as $categoria) {
            $nombresCategorias[(string) $categoria['id']] = $categoria['nombre'];
        }
        $idsPrestados = [];
        foreach ($prestamosActivos as $prestamo) {
            $idsPrestados[(string) $prestamo['ejemplar_id']] = true;
        }
        $ejemplaresPorDocumento = [];
        foreach ($ejemplares as $ejemplar) {
            $ejemplar['estado'] = isset($idsPrestados[(string) $ejemplar['id']]) ? 'prestado' : $ejemplar['estado'];
            $ejemplaresPorDocumento[(string) $ejemplar['documento_id']][] = [
                'id' => $ejemplar['id'],
                'estado' => $ejemplar['estado'],
            ];
        }

        foreach ($documentos as &$documento) {
            $documento['categoria'] = $nombresCategorias[(string) $documento['categoria_id']] ?? 'Lecturas';
            $documento['ejemplares'] = $ejemplaresPorDocumento[(string) $documento['id']] ?? [];
            unset($documento['categoria_id']);
        }
        unset($documento);
        return $documentos;
    }

    public static function listarCategorias(): array
    {
        return ClienteSupabaseREST::get('categorias', [
            'select' => 'id,nombre,descripcion',
            'order' => 'nombre.asc',
        ]);
    }
}
