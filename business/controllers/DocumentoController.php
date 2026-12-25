<?php
declare(strict_types=1);

final class DocumentoController
{
    /** @return DocumentoDTO[] */
    public static function listar(): array
    {
        return DocumentoService::listarDocumentos();
    }

    /** @return CategoriaDTO[] */
    public static function listarCategorias(): array
    {
        return DocumentoService::listarCategorias();
    }
}
