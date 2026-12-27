<?php

function usuario_publico(array $usuario): array
{
    return [
        'id' => (string) $usuario['id'],
        'name' => (string) ($usuario['nombre'] ?? 'Usuario'),
        'email' => (string) ($usuario['correo'] ?? ''),
        'registeredAt' => $usuario['fecha_registro'] ?? null,
        'genres' => array_values($usuario['generos'] ?? []),
    ];
}

function usuario_actual_api(): array
{
    if (empty($_SESSION['usuario']['id'])) {
        throw new RuntimeException('Debes iniciar sesión para continuar.', 401);
    }
    return $_SESSION['usuario'];
}

function fecha_vencimiento(string $fechaPrestamo): string
{
    return (new DateTimeImmutable($fechaPrestamo))->modify('+30 days')->format('Y-m-d');
}

function generos_validos(array $generos): array
{
    $permitidos = ['Ficción', 'Romance', 'Clásicos', 'Fantasía', 'Misterio', 'No ficción'];
    $valores = array_values(array_unique(array_filter(array_map('strval', $generos), static fn (string $g): bool => trim($g) !== '')));
    foreach ($valores as $genero) {
        if (!in_array($genero, $permitidos, true)) {
            throw new InvalidArgumentException('Selecciona géneros válidos.');
        }
    }
    return $valores;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    enviar_json(['error' => 'Método no permitido.'], 405);
}

$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!is_string($token) || !hash_equals(token_csrf(), $token)) {
    enviar_json(['error' => 'La solicitud caducó. Recarga la página e inténtalo de nuevo.'], 400);
}

$cuerpo = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($cuerpo)) {
    enviar_json(['error' => 'La solicitud no tiene un formato válido.'], 400);
}

$accion = (string) ($cuerpo['action'] ?? '');

try {
    switch ($accion) {
        case 'login':
            $usuario = Autenticacion::iniciarSesion(
                (string) ($cuerpo['email'] ?? ''),
                (string) ($cuerpo['password'] ?? '')
            );
            $usuario['generos'] = [];
            session_regenerate_id(true);
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            $_SESSION['usuario'] = $usuario;
            enviar_json(['user' => usuario_publico($usuario), 'csrfToken' => token_csrf()]);

        case 'register':
            $usuario = Autenticacion::registrar(
                (string) ($cuerpo['name'] ?? ''),
                (string) ($cuerpo['email'] ?? ''),
                (string) ($cuerpo['password'] ?? '')
            );
            $usuario['generos'] = [];
            session_regenerate_id(true);
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            $_SESSION['usuario'] = $usuario;
            enviar_json(['user' => usuario_publico($usuario), 'csrfToken' => token_csrf()], 201);

        case 'logout':
            unset($_SESSION['usuario']);
            session_regenerate_id(true);
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            enviar_json(['message' => 'Sesión cerrada.', 'csrfToken' => token_csrf()]);

        case 'catalog':
            $documentos = ControladorDocumento::listar();
            $items = array_map(static function (array $documento): array {
                return [
                    'id' => $documento['id'],
                    'title' => $documento['titulo'],
                    'author' => $documento['autor'],
                    'description' => $documento['descripcion'] ?? '',
                    'cover_url' => $documento['portada_url'],
                    'categorias' => ['name' => $documento['categoria']],
                    'ejemplares' => $documento['ejemplares'],
                ];
            }, $documentos);
            enviar_json(['items' => $items]);

        case 'loans':
            $usuario = usuario_actual_api();
            $prestamos = ClienteSupabaseREST::get('prestamos', [
                'select' => 'id,usuario_id,ejemplar_id,fecha_prestamo,fecha_devolucion,estado,ejemplar:ejemplares(documento:documentos(titulo,autor,portada_url))',
                'usuario_id' => 'eq.' . (string) $usuario['id'],
                'order' => 'fecha_prestamo.desc',
            ]);
            $items = array_map(static function (array $prestamo): array {
                $documento = $prestamo['ejemplar']['documento'] ?? [];
                return [
                    'id' => $prestamo['id'],
                    'status' => $prestamo['estado'] === 'devuelto' ? 'returned' : 'active',
                    'due_at' => fecha_vencimiento((string) $prestamo['fecha_prestamo']),
                    'returned_at' => $prestamo['fecha_devolucion'],
                    'progress' => 0,
                    'ejemplares' => [
                        'documentos' => [
                            'title' => $documento['titulo'] ?? 'Documento',
                            'author' => $documento['autor'] ?? '',
                            'cover_url' => $documento['portada_url'] ?? null,
                        ],
                    ],
                ];
            }, $prestamos);
            enviar_json(['items' => $items]);

        case 'request-loan':
            $usuario = usuario_actual_api();
            $idEjemplar = filter_var($cuerpo['copyId'] ?? null, FILTER_VALIDATE_INT);
            if (!is_int($idEjemplar) || $idEjemplar < 1) {
                throw new InvalidArgumentException('El ejemplar seleccionado no es válido.');
            }
            $solicitud = ClienteSupabaseREST::rpc('bookworm_solicitar_prestamo', [
                'p_id_ejemplar' => $idEjemplar,
                'p_id_usuario' => (string) $usuario['id'],
            ]);
            if (isset($solicitud[0]) && is_array($solicitud[0])) {
                $solicitud = $solicitud[0];
            }
            if (!is_array($solicitud) || empty($solicitud['loanId'])) {
                throw new RuntimeException('Supabase no ha confirmado el préstamo.');
            }
            enviar_json(['message' => 'Préstamo solicitado.', 'loanId' => $solicitud['loanId']], 201);

        case 'return-loan':
            $usuario = usuario_actual_api();
            $idPrestamo = filter_var($cuerpo['loanId'] ?? null, FILTER_VALIDATE_INT);
            if (!is_int($idPrestamo) || $idPrestamo < 1) {
                throw new InvalidArgumentException('El préstamo seleccionado no es válido.');
            }
            $devolucion = ControladorPrestamo::devolver(
                $idPrestamo,
                (string) $usuario['id']
            );
            enviar_json([
                'message' => 'Préstamo devuelto.',
                'loanId' => $devolucion['loanId'],
                'copyId' => $devolucion['copyId'],
                'returnedAt' => $devolucion['returnedAt'],
            ]);

        case 'renew-loan':
            $usuario = usuario_actual_api();
            $idPrestamo = filter_var($cuerpo['loanId'] ?? null, FILTER_VALIDATE_INT);
            if (!is_int($idPrestamo) || $idPrestamo < 1) {
                throw new InvalidArgumentException('El préstamo seleccionado no es válido.');
            }
            $renovacion = ClienteSupabaseREST::rpc('bookworm_renovar_prestamo', [
                'p_id_prestamo' => $idPrestamo,
                'p_id_usuario' => (string) $usuario['id'],
            ]);
            if (isset($renovacion[0]) && is_array($renovacion[0])) {
                $renovacion = $renovacion[0];
            }
            if (!is_array($renovacion) || empty($renovacion['loanId'])) {
                throw new RuntimeException('Supabase no ha confirmado la renovación.');
            }
            enviar_json(['message' => 'Préstamo renovado por 30 días.']);

        case 'update-profile':
            $usuario = usuario_actual_api();
            $nombre = ValidadorDatos::validarNombre((string) ($cuerpo['name'] ?? ''));
            $actualizado = ClienteSupabaseREST::patch(
                'usuarios',
                ['id' => 'eq.' . (string) $usuario['id']],
                ['nombre' => $nombre]
            );
            if ($actualizado === []) {
                throw new RuntimeException('No se encontró el perfil.');
            }
            $_SESSION['usuario']['nombre'] = $nombre;
            enviar_json(['user' => usuario_publico($_SESSION['usuario'])]);

        case 'update-preferences':
            $usuario = usuario_actual_api();
            $generos = $cuerpo['genres'] ?? null;
            if (!is_array($generos)) {
                throw new InvalidArgumentException('Las preferencias no tienen un formato válido.');
            }
            $_SESSION['usuario']['generos'] = generos_validos($generos);
            ClienteSupabaseREST::patch('usuarios', ['id' => 'eq.' . (string) $usuario['id']], ['generos' => $_SESSION['usuario']['generos']]);
            enviar_json(['user' => usuario_publico($_SESSION['usuario'])]);

        default:
            enviar_json(['error' => 'La operación solicitada no existe.'], 404);
    }
} catch (InvalidArgumentException $error) {
    enviar_json(['error' => $error->getMessage()], 400);
} catch (RuntimeException $error) {
    if ($error->getCode() === 401) {
        enviar_json(['error' => $error->getMessage()], 401);
    }
    if ($error->getCode() === 409) {
        enviar_json(['error' => 'El ejemplar ya no está disponible.'], 409);
    }
    if ($error->getCode() >= 400) {
        error_log('Bookworm API HTTP failure: ' . $error->getCode());
    }
    enviar_json(['error' => $error->getCode() >= 400
        ? 'El servicio de la biblioteca está fallando. Inténtalo de nuevo en unos momentos.'
        : $error->getMessage()], $error->getCode() >= 400 ? 503 : 400);
} catch (Throwable $error) {
    error_log('Bookworm API error: ' . $error->getMessage());
    enviar_json(['error' => 'El servicio de la biblioteca ha fallado. Inténtalo de nuevo más tarde.'], 500);
}
