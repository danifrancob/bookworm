<?php
declare(strict_types=1);

function configuracion(): array { static $config; return $config ??= require __DIR__ . '/../config/configuracion.php'; }

/** Petición HTTP a Supabase REST. Todas las rutas y operaciones se construyen internamente. */
function supabase_peticion(string $metodo, string $recurso, ?array $datos = null, ?string $token = null, array $cabeceras = []): array {
    $config = configuracion();
    if ($config['supabase_url'] === '' || $config['clave_publica'] === '') throw new RuntimeException('Falta configurar la conexión con Supabase.');
    $url = rtrim($config['supabase_url'], '/') . $recurso;
    $cabecerasHttp = ['apikey: ' . $config['clave_publica'], 'Accept: application/json', 'Content-Type: application/json'];
    $cabecerasHttp[] = 'Authorization: Bearer ' . ($token ?: $config['clave_publica']);
    foreach ($cabeceras as $cabecera) $cabecerasHttp[] = $cabecera;
    $opciones = ['http' => ['method' => $metodo, 'header' => implode("\r\n", $cabecerasHttp), 'ignore_errors' => true, 'timeout' => 12]];
    if ($datos !== null) $opciones['http']['content'] = json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $respuesta = @file_get_contents($url, false, stream_context_create($opciones));
    if ($respuesta === false) throw new RuntimeException('No se pudo conectar con Supabase. Inténtalo más tarde.');
    $estado = 0;
    foreach ($http_response_header ?? [] as $cabecera) if (preg_match('/^HTTP\/\S+\s+(\d+)/', $cabecera, $coincidencia)) $estado = (int) $coincidencia[1];
    $resultado = $respuesta === '' ? [] : json_decode($respuesta, true);
    if ($estado < 200 || $estado >= 300) {
        $mensaje = is_array($resultado) ? ($resultado['message'] ?? $resultado['msg'] ?? '') : '';
        error_log('Supabase HTTP ' . $estado . ': ' . substr((string) $respuesta, 0, 500));
        throw new RuntimeException($mensaje !== '' ? 'No se pudo completar la operación solicitada.' : 'Supabase devolvió un error.');
    }
    return is_array($resultado) ? $resultado : [];
}

function listar_documentos(): array {
    return supabase_peticion('GET', '/rest/v1/documentos?select=*,categorias(nombre),ejemplares(id,estado)&order=titulo.asc');
}
function listar_prestamos_usuario(int $idUsuario, string $token): array {
    return supabase_peticion('GET', '/rest/v1/prestamos?select=*,ejemplares(documentos(titulo))&usuario_id=eq.' . rawurlencode((string) $idUsuario) . '&order=fecha_prestamo.desc', null, $token);
}
