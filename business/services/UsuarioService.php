<?php
declare(strict_types=1);

final class UsuarioService
{
    public static function obtenerPerfil(string $id): ?UsuarioDTO
    {
        return (new UsuarioDAO(SupabaseClient::pdo()))->obtenerPorId($id);
    }

    public static function actualizarPerfil(string $id, string $nombre): void
    {
        (new UsuarioDAO(SupabaseClient::pdo()))->actualizarNombre(
            $id,
            DataValidator::validarNombre($nombre)
        );
    }
}
