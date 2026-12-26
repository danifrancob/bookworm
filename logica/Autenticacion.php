<?php
class Autenticacion
{
    public static function iniciarSesion(string $correo, string $contrasena): array
    {
        $correo = ValidadorDatos::validarCorreo($correo);
        $usuarios = ClienteSupabaseREST::get('usuarios', [
            'select' => 'id,nombre,correo,contrasena_hash,generos',
            'correo' => 'eq.' . $correo,
            'limit' => 1,
        ]);
        $usuario = $usuarios[0] ?? null;

        if ($usuario === null || !password_verify($contrasena, (string) $usuario['contrasena_hash'])) {
            throw new RuntimeException('El correo o la contraseña no son correctos.');
        }

        return ['id' => (string) $usuario['id'], 'nombre' => (string) $usuario['nombre'], 'correo' => (string) $usuario['correo'], 'generos' => $usuario['generos'] ?? []];
    }

    public static function registrar(string $nombre, string $correo, string $contrasena): array
    {
        $nombre = ValidadorDatos::validarNombre($nombre);
        $correo = ValidadorDatos::validarCorreo($correo);
        $contrasena = ValidadorDatos::validarContrasena($contrasena);

        $existentes = ClienteSupabaseREST::get('usuarios', [
            'select' => 'id',
            'correo' => 'eq.' . $correo,
            'limit' => 1,
        ]);
        if ($existentes !== []) {
            throw new RuntimeException('Ya existe una cuenta con ese correo. Prueba a iniciar sesión.');
        }

        try {
            $usuarios = ClienteSupabaseREST::post('usuarios', [
                'nombre' => $nombre,
                'correo' => $correo,
                'contrasena_hash' => password_hash($contrasena, PASSWORD_DEFAULT),
                'generos' => [],
            ], ['select' => 'id,nombre,correo']);
            return $usuarios[0] ?? [];
        } catch (RuntimeException $error) {
            if ($error->getCode() === 409) {
                throw new RuntimeException('Ya existe una cuenta con ese correo. Prueba a iniciar sesión.');
            }
            throw $error;
        }
    }
}
