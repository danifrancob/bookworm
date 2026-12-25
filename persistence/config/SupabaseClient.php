<?php
declare(strict_types=1);

final class SupabaseClient
{
    private static ?PDO $pdo = null;
    private static ?array $configuracion = null;

    public static function cargarEntorno(string $archivo): void
    {
        if (!is_file($archivo) || !is_readable($archivo)) {
            return;
        }
        foreach (file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $linea) {
            $linea = trim($linea);
            if ($linea === '' || str_starts_with($linea, '#') || !str_contains($linea, '=')) {
                continue;
            }
            [$clave, $valor] = explode('=', $linea, 2);
            $clave = trim($clave);
            $valor = trim($valor);
            if ($clave !== '' && getenv($clave) === false) {
                $valor = trim($valor, "\"'");
                putenv($clave . '=' . $valor);
                $_ENV[$clave] = $valor;
            }
        }
    }

    public static function configuracion(): array
    {
        if (self::$configuracion === null) {
            self::$configuracion = [
                'conn_string' => (string) (getenv('SUPABASE_DB_URL') ?: ''),
                'url' => (string) (getenv('SUPABASE_URL') ?: ''),
                'clave_publica' => (string) (getenv('SUPABASE_ANON_KEY') ?: ''),
            ];
        }
        return self::$configuracion;
    }

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $cadena = trim(self::configuracion()['conn_string']);
        $partes = $cadena === '' ? false : parse_url($cadena);
        if (!is_array($partes) || empty($partes['host']) || empty($partes['user']) || !isset($partes['pass'])) {
            throw new RuntimeException('Configura SUPABASE_DB_URL con la cadena PostgreSQL de Supabase.');
        }

        $baseDatos = ltrim((string) ($partes['path'] ?? '/postgres'), '/');
        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
            $partes['host'],
            (int) ($partes['port'] ?? 5432),
            $baseDatos !== '' ? $baseDatos : 'postgres'
        );

        try {
            self::$pdo = new PDO(
                $dsn,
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
            error_log('PostgreSQL connection error: ' . $error->getMessage());
            throw new RuntimeException('No se pudo conectar con PostgreSQL. Revisa el host, el puerto y las credenciales.');
        }
        return self::$pdo;
    }
}
