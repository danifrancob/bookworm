<?php
class Autenticacion
{
    public static function iniciarSesion(string $correo, string $contrasena): array
    {
        $correo = ValidadorDatos::validarCorreo($correo);
        $usuario = (new DAOUsuario(ConexionBD::conexionBaseDatos()))->obtenerPorCorreo($correo);

        if ($usuario === null || !password_verify($contrasena, (string) $usuario['contrasena_hash'])) {
            throw new RuntimeException('El correo o la contraseña no son correctos.');
        }

        return ['id' => (string) $usuario['id'], 'nombre' => (string) $usuario['nombre'], 'correo' => (string) $usuario['correo']];
    }

    public static function registrar(string $nombre, string $correo, string $contrasena): array
    {
        $nombre = ValidadorDatos::validarNombre($nombre);
        $correo = ValidadorDatos::validarCorreo($correo);
        $contrasena = ValidadorDatos::validarContrasena($contrasena);

        try {
            return (new DAOUsuario(ConexionBD::conexionBaseDatos()))->crear(
                $nombre,
                $correo,
                password_hash($contrasena, PASSWORD_DEFAULT)
            );
        } catch (PDOException $error) {
            if ($error->getCode() === '23505') {
                throw new RuntimeException('Ya existe una cuenta con ese correo.');
            }
            throw $error;
        }
    }
}
