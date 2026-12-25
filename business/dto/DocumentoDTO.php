<?php
declare(strict_types=1);

final class DocumentoDTO
{
    /** @param EjemplarDTO[] $ejemplares */
    public function __construct(
        public readonly int $id,
        public readonly int $categoriaId,
        public readonly string $titulo,
        public readonly ?string $autor,
        public readonly ?string $descripcion,
        public readonly ?string $portadaUrl,
        public readonly ?CategoriaDTO $categoria,
        public readonly array $ejemplares = []
    ) {}
}
