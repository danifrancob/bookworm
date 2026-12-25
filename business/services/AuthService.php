<?php
declare(strict_types=1);

final class AuthService
{
    public static function iniciarSesion(string $correo, string $contrasena): array
    {
        $correo = DataValidator::validarCorreo($correo);
        if ($contrasena === '' || strlen($contrasena) > 200) {
            throw new InvalidArgumentException('Introduce tu contraseña.');
        }
        return supabase_auth_peticion('POST', '/auth/v1/token?grant_type=password', [
            'email' => $correo,
            'password' => $contrasena,
        ]);
    }

    public static function registrar(string $nombre, string $correo, string $contrasena): void
    {
        $nombre = DataValidator::validarNombre($nombre);
        $correo = DataValidator::validarCorreo($correo);
        $contrasena = DataValidator::validarContrasena($contrasena);
        supabase_auth_peticion('POST', '/auth/v1/signup', [
            'email' => $correo,
            'password' => $contrasena,
            'data' => ['nombre' => $nombre],
        ]);
    }

    public static function cerrarSesion(string $token): void
    {
        if ($token !== '') {
            supabase_auth_peticion('POST', '/auth/v1/logout', [], $token);
        }
    }
}
