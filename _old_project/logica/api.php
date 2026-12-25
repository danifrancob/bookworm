<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        send_json(['error' => 'Método no permitido.'], 405);
    }
    verify_csrf_token();
    $request = request_json();
    $action = $request['action'] ?? '';

    switch ($action) {
        case 'register':
            $user = ServiceFactory::auth()->register(
                (string) ($request['name'] ?? ''),
                (string) ($request['email'] ?? ''),
                (string) ($request['password'] ?? '')
            );
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['user'] = $user;
            send_json(['user' => $user, 'csrfToken' => request_csrf_token()], 201);

        case 'login':
            $user = ServiceFactory::auth()->authenticate(
                (string) ($request['email'] ?? ''),
                (string) ($request['password'] ?? '')
            );
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['user'] = $user;
            send_json(['user' => $user, 'csrfToken' => request_csrf_token()]);

        case 'logout':
            unset($_SESSION['user']);
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            send_json(['message' => 'Sesión cerrada.', 'csrfToken' => request_csrf_token()]);

        case 'catalog':
            send_json(['items' => ServiceFactory::library()->catalog()]);

        case 'loans':
            $user = require_authenticated_user();
            send_json(['items' => ServiceFactory::library()->loans((string) $user['id'])]);

        case 'request-loan':
            $user = require_authenticated_user();
            send_json(['loan' => ServiceFactory::library()->requestLoan((string) $user['id'], (string) ($request['copyId'] ?? ''))], 201);

        case 'return-loan':
            $user = require_authenticated_user();
            send_json(['loan' => ServiceFactory::library()->returnLoan((string) $user['id'], (string) ($request['loanId'] ?? ''))]);

        case 'update-profile':
            $user = require_authenticated_user();
            $name = trim((string) ($request['name'] ?? ''));
            if ($name === '' || mb_strlen($name) > 100) {
                throw new InvalidArgumentException('El nombre es obligatorio y no puede superar 100 caracteres.');
            }
            $updated = ServiceFactory::users()->updateProfile((string) $user['id'], $name);
            $_SESSION['user']['name'] = (string) $updated['name'];
            send_json(['user' => $_SESSION['user']]);

        case 'update-preferences':
            $user = require_authenticated_user();
            $genres = $request['genres'] ?? null;
            if (!is_array($genres)) {
                throw new InvalidArgumentException('Las preferencias deben enviarse como una lista.');
            }
            $_SESSION['user']['genres'] = ServiceFactory::profile()->savePreferences((string) $user['id'], $genres);
            send_json(['user' => $_SESSION['user']]);

        default:
            send_json(['error' => 'La operación solicitada no existe.'], 404);
    }
} catch (InvalidArgumentException | DomainException $error) {
    send_json(['error' => $error->getMessage()], 400);
} catch (SupabaseRequestException $error) {
    if ($error->statusCode === 400) {
        send_json(['error' => 'No se pudo completar la operación. Verifica los datos o la disponibilidad y vuelve a intentarlo.'], 400);
    }
    if ($error->statusCode === 409) {
        send_json(['error' => 'El registro ya existe o cambió. Recarga la página y vuelve a intentarlo.'], 409);
    }
    error_log('Supabase request failed with HTTP status ' . $error->statusCode . '.');
    send_json(['error' => 'No se pudo completar la operación. Inténtalo más tarde.'], 503);
} catch (RuntimeException $error) {
    $status = str_contains($error->getMessage(), 'iniciar sesión') ? 401 : 503;
    if ($status === 503) {
        error_log('Bookworm service failure: ' . $error->getMessage());
    }
    send_json(['error' => $status === 401 ? $error->getMessage() : 'No se pudo conectar con el servicio. Inténtalo más tarde.'], $status);
} catch (Throwable $error) {
    error_log('Bookworm API error: ' . $error->getMessage());
    send_json(['error' => 'Se produjo un error inesperado. Inténtalo más tarde.'], 500);
}
