<?php
declare(strict_types=1);

final class PrestamoService
{
    /** @return PrestamoDTO[] */
    public static function listarDeUsuario(string $idUsuario): array
    {
        return (new PrestamoDAO(SupabaseClient::pdo()))->listarDeUsuario($idUsuario);
    }

    public static function crear(string $idUsuario, int $idEjemplar): PrestamoDTO
    {
        if ($idEjemplar < 1) {
            throw new InvalidArgumentException('Selecciona un ejemplar válido.');
        }
        return (new PrestamoDAO(SupabaseClient::pdo()))->crear($idUsuario, $idEjemplar);
    }
}
