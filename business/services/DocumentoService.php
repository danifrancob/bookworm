<?php
declare(strict_types=1);

final class DocumentoService
{
    /** @return CategoriaDTO[] */
    public static function listarCategorias(): array
    {
        return (new CategoriaDAO(SupabaseClient::pdo()))->listar();
    }

    /** @return DocumentoDTO[] */
    public static function listarDocumentos(): array
    {
        return (new DocumentoDAO(SupabaseClient::pdo()))->listar();
    }
}
