<?php
declare(strict_types=1);

/** Supabase Auth conserva su API para registro, inicio y cierre de sesión. */
function supabase_auth_peticion(string $metodo, string $recurso, ?array $datos = null, ?string $token = null): array
{
    global $configuracionSupabase;
    $urlBase = rtrim((string) ($configuracionSupabase['url'] ?? ''), '/');
    $clave = (string) ($configuracionSupabase['clave_publica'] ?? '');

    if ($urlBase === '' || $clave === '') {
        throw new RuntimeException('Configura la URL y la clave pública de Supabase Auth.');
    }
    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP necesita la extensión cURL para conectar con Supabase Auth.');
    }

    $cabeceras = [
        'apikey: ' . $clave,
        'Authorization: Bearer ' . ($token ?: $clave),
        'Accept: application/json',
        'Content-Type: application/json',
    ];
    $opciones = [
        CURLOPT_URL => $urlBase . $recurso,
        CURLOPT_CUSTOMREQUEST => $metodo,
        CURLOPT_HTTPHEADER => $cabeceras,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
    ];
    if ($datos !== null) {
        $opciones[CURLOPT_POSTFIELDS] = json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    $conexion = curl_init();
    curl_setopt_array($conexion, $opciones);
    $respuesta = curl_exec($conexion);
    $estado = (int) curl_getinfo($conexion, CURLINFO_HTTP_CODE);
    if ($respuesta === false) {
        error_log('Error de red con Supabase Auth: ' . curl_error($conexion));
        curl_close($conexion);
        throw new RuntimeException('No se pudo conectar con Supabase Auth.');
    }
    curl_close($conexion);

    if ($estado < 200 || $estado >= 300) {
        error_log('Supabase Auth HTTP ' . $estado . ': ' . substr($respuesta, 0, 500));
        throw new RuntimeException('Supabase Auth no pudo completar la operación. Revisa los datos o permisos.');
    }
    if ($respuesta === '') {
        return [];
    }

    $resultado = json_decode($respuesta, true);
    if (!is_array($resultado)) {
        throw new RuntimeException('Supabase Auth devolvió una respuesta no válida.');
    }
    return $resultado;
}
