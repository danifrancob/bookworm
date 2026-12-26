<?php
class ValidadorDatos
{
    public static function validarCorreo(string $correo): string
    {
        $correo = strtolower(trim($correo));

        if (preg_match('/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i', $correo) !== 1) {
            throw new InvalidArgumentException('Introduce un correo electrónico válido.');
        }

        return $correo;
    }

    public static function validarNombre(string $nombre): string
    {
        $nombre = trim($nombre);

        if (preg_match('/^[\p{L}\p{M}][\p{L}\p{M} .\x27’\x2D]{1,79}$/u', $nombre) !== 1) {
            throw new InvalidArgumentException('El nombre debe tener entre 2 y 80 caracteres.');
        }

        return $nombre;
    }

    public static function validarContrasena(string $contrasena): string
    {
        if (strlen($contrasena) < 8 || strlen($contrasena) > 200) {
            throw new InvalidArgumentException('La contraseña debe tener entre 8 y 200 caracteres.');
        }

        return $contrasena;
    }
}
