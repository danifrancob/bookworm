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

    /**
     * Ejecuta una función PostgreSQL expuesta por Supabase RPC.
     * Se utiliza para operaciones que deben ser atómicas en una transacción.
     */
    public static function rpc(string $funcion, array $argumentos = []): array
    {
        if (!preg_match('/^[a-z_]+$/', $funcion)) {
            throw new InvalidArgumentException('El nombre de la función RPC no es válido.');
        }
        return self::solicitud('POST', 'rpc/' . $funcion, [], $argumentos);
    }

    private static function solicitud(string $metodo, string $recurso, array $parametros = [], ?array $datos = null): array
    {
        if (!preg_match('/^(?:rpc\\/)?[a-z_]+$/', $recurso)) {
            throw new InvalidArgumentException('El nombre del recurso REST no es válido.');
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

        $cuerpoSolicitud = $datos !== null
            ? json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
            : null;

        if (function_exists('curl_init')) {
            $conexion = curl_init($url);
            curl_setopt_array($conexion, [
                CURLOPT_CUSTOMREQUEST => $metodo,
                CURLOPT_HTTPHEADER => $cabeceras,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 20,
            ]);
            if ($cuerpoSolicitud !== null) {
                curl_setopt($conexion, CURLOPT_POSTFIELDS, $cuerpoSolicitud);
            }

            $respuesta = curl_exec($conexion);
            $estado = (int) curl_getinfo($conexion, CURLINFO_HTTP_CODE);
            if ($respuesta === false) {
                $error = curl_error($conexion);
                curl_close($conexion);
                error_log('Error de conexión con Supabase REST: ' . $error);
                throw new RuntimeException('El servicio de la biblioteca está fallando. Inténtalo de nuevo más tarde.');
            }
            curl_close($conexion);
        } else {
            // Alternativa nativa para servidores PHP sin la extensión cURL.
            $opcionesHttp = [
                'method' => $metodo,
                'header' => implode("\r\n", $cabeceras),
                'timeout' => 20,
                'ignore_errors' => true,
                'protocol_version' => 1.1,
            ];
            if ($cuerpoSolicitud !== null) {
                $opcionesHttp['content'] = $cuerpoSolicitud;
            }
            $contexto = stream_context_create(['http' => $opcionesHttp]);
            $respuesta = @file_get_contents($url, false, $contexto);
            $estado = 0;
            foreach (($http_response_header ?? []) as $cabeceraRespuesta) {
                if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $cabeceraRespuesta, $coincidencia)) {
                    $estado = (int) $coincidencia[1];
                    break;
                }
            }
            if ($respuesta === false && $estado === 0) {
                $error = error_get_last();
                error_log('Error de conexión con Supabase REST: ' . (string) ($error['message'] ?? 'sin detalle'));
                throw new RuntimeException('El servicio de la biblioteca está fallando. Inténtalo de nuevo más tarde.');
            }
            $respuesta = $respuesta === false ? '' : $respuesta;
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
            // Prefer environment variables so production secrets never need to live in the ZIP.
            $urlEntorno = trim((string) getenv('SUPABASE_URL'));
            $claveEntorno = trim((string) getenv('SUPABASE_SECRET_KEY'));
            if ($urlEntorno !== '' && $claveEntorno !== '') {
                $configuracion = ['url' => $urlEntorno, 'clave_secreta' => $claveEntorno];
            } else {
                $archivo = __DIR__ . '/configuracion/ClavesLocales.php';
                if (!is_file($archivo)) {
                    throw new RuntimeException('Falta configurar SUPABASE_URL y SUPABASE_SECRET_KEY en el servidor.');
                }
                $configuracion = require $archivo;
            }

            if (!is_array($configuracion)
                || empty($configuracion['url'])
                || empty($configuracion['clave_secreta'])
                || !filter_var($configuracion['url'], FILTER_VALIDATE_URL)) {
                throw new RuntimeException('La configuración de Supabase no es válida.');
            }
            self::$configuracion = $configuracion;
        }
        return self::$configuracion;
    }
}
