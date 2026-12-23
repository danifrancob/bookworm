<?php
declare(strict_types=1);
require __DIR__ . '/logica/bootstrap.php';

$route = $_GET['route'] ?? '';
if (!is_string($route) || $route === '') {
    $requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
    $basePath = app_base_path();
    if ($basePath !== '' && ($requestPath === $basePath || str_starts_with($requestPath, $basePath . '/'))) {
        $requestPath = substr($requestPath, strlen($basePath));
    }
    $route = trim($requestPath, '/');
    if ($route === 'index.php') {
        $route = '';
    }
}

if ($route === 'api') {
    require __DIR__ . '/logica/api.php';
    exit;
}

$routes = [
    '' => 'home',
    'catalog' => 'catalog',
    'login' => 'login',
    'signup' => 'signup',
    'loans' => 'loans',
    'profile' => 'profile',
    'edit-profile' => 'edit-profile',
];

if (!isset($routes[$route])) {
    http_response_code(404);
    $page = 'home';
} else {
    $page = $routes[$route];
}

render_page($page);
