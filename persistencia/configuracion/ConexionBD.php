<?php
class ConexionBD
{
    private static ?PDO $conexionBaseDatos = null;

    public static function conexionBaseDatos(): PDO
    {
        if (self::$conexionBaseDatos instanceof PDO) {
            return self::$conexionBaseDatos;
        }

        $cadena = trim((string) getenv('SUPABASE_DB_URL'));
        if ($cadena === '') {
            $archivo = __DIR__ . '/ClavesLocales.php';
            if (is_file($archivo)) {
                $configuracion = require $archivo;
                $cadena = trim((string) ($configuracion['cadena_conexion'] ?? ''));
            }
        }
        if (str_starts_with($cadena, 'DATABASE_URL=')) {
            $cadena = trim(substr($cadena, strlen('DATABASE_URL=')), "\"'");
        }
        $partes = $cadena === '' ? false : parse_url($cadena);
        if (!is_array($partes) || empty($partes['host']) || empty($partes['user']) || !isset($partes['pass'])) {
            throw new RuntimeException('La cadena de conexión PostgreSQL no es válida.');
        }

        $baseDatos = ltrim((string) ($partes['path'] ?? '/postgres'), '/');
        $cadenaConexionPDO = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
            $partes['host'],
            (int) ($partes['port'] ?? 5432),
            $baseDatos !== '' ? $baseDatos : 'postgres'
        );

        try {
            self::$conexionBaseDatos = new PDO(
                $cadenaConexionPDO,
                rawurldecode((string) $partes['user']),
                rawurldecode((string) $partes['pass']),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_TIMEOUT => 10,
                ]
            );
        } catch (PDOException $error) {
            error_log('Error de conexión PostgreSQL: ' . $error->getMessage());
            throw new RuntimeException('No se pudo conectar con PostgreSQL. Revisa el host, el puerto y las credenciales.');
        }
        return self::$conexionBaseDatos;
    }
}
