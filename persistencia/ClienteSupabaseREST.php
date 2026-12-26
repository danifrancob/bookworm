<?php

class ClienteSupabaseREST
{
    private static ?array $configuracion = null;

    public static function get(string $tabla, array $parametros = []): array
    {
        return self::solicitud('GET', $tabla, $parametros);
    }

    public static function post(string $tabla, array $datos, array $parametros = []): array
    {
        return self::solicitud('POST', $tabla, $parametros, $datos);
    }

    public static function patch(string $tabla, array $filtros, array $datos): array
    {
        return self::solicitud('PATCH', $tabla, $filtros, $datos);
    }

    private static function solicitud(string $metodo, string $recurso, array $parametros = [], ?array $datos = null): array
    {
        if (!preg_match('/^[a-z_]+$/', $recurso)) {
            throw new InvalidArgumentException('El nombre del recurso REST no es válido.');
        }
        if (!function_exists('curl_init')) {
            throw new RuntimeException('El servicio de la biblioteca está fallando. Inténtalo de nuevo más tarde.');
        }

        $configuracion = self::configuracion();
        $url = rtrim($configuracion['url'], '/') . '/rest/v1/' . $recurso;
        if ($parametros !== []) {
            $url .= '?' . http_build_query($parametros, '', '&', PHP_QUERY_RFC3986);
        }

        $cabeceras = [
            'apikey: ' . $configuracion['clave_secreta'],
            'Accept: application/json',
            'Content-Type: application/json',
        ];
        if ($datos !== null) {
            $cabeceras[] = 'Prefer: return=representation';
        }

        $conexion = curl_init($url);
        curl_setopt_array($conexion, [
            CURLOPT_CUSTOMREQUEST => $metodo,
            CURLOPT_HTTPHEADER => $cabeceras,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 20,
        ]);
        if ($datos !== null) {
            curl_setopt($conexion, CURLOPT_POSTFIELDS, json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        }

        $respuesta = curl_exec($conexion);
        $estado = (int) curl_getinfo($conexion, CURLINFO_HTTP_CODE);
        if ($respuesta === false) {
            $error = curl_error($conexion);
            error_log('Error de conexión con Supabase REST: ' . $error);
            throw new RuntimeException('El servicio de la biblioteca está fallando. Inténtalo de nuevo más tarde.');
        }

        if ($estado < 200 || $estado >= 300) {
            error_log('Supabase REST respondió HTTP ' . $estado . ': ' . substr($respuesta, 0, 1000));
            if ($estado === 409) {
                throw new RuntimeException('El registro ya existe o el ejemplar ya está prestado.', 409);
            }
            throw new RuntimeException('La API de datos respondió con el estado HTTP ' . $estado . '.', $estado);
        }
        if ($respuesta === '') {
            return [];
        }

        $resultado = json_decode($respuesta, true);
        if (!is_array($resultado)) {
            throw new RuntimeException('El servicio de la biblioteca ha fallado al enviar la información. Inténtalo de nuevo más tarde.');
        }
        return $resultado;
    }

    private static function configuracion(): array
    {
        if (self::$configuracion === null) {
            $archivo = __DIR__ . '/configuracion/ClavesLocales.php';
            if (!is_file($archivo)) {
                throw new RuntimeException('El servicio de la biblioteca está fallando. Inténtalo de nuevo más tarde.');
            }

            $configuracion = require $archivo;
            if (!is_array($configuracion) || empty($configuracion['url']) || empty($configuracion['clave_secreta'])) {
                throw new RuntimeException('El servicio de la biblioteca está fallando. Inténtalo de nuevo más tarde.');
            }
            self::$configuracion = $configuracion;
        }
        return self::$configuracion;
    }
}
