<?php
declare(strict_types=1);

class DataValidator
{
    public static function validarCorreo(string $correo): string
    {
        $correo = strtolower(trim($correo));

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Introduce un correo electrónico válido.');
        }

        return $correo;
    }

    public static function validarNombre(string $nombre): string
    {
        $nombre = trim($nombre);

        if (strlen($nombre) < 2 || strlen($nombre) > 80) {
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
