<?php
declare(strict_types=1);

require __DIR__ . '/logica/bootstrap.php';

$ruta = $_GET['ruta'] ?? '';
if (!is_string($ruta) || $ruta === '') {
    $solicitada = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
    $base = ruta_base();
    if ($base !== '' && str_starts_with($solicitada, $base)) {
        $solicitada = substr($solicitada, strlen($base));
    }
    $ruta = trim($solicitada, '/');
    if ($ruta === 'index.php') $ruta = '';
}

$rutas = ['' => 'inicio', 'catalogo' => 'catalogo', 'prestamos' => 'prestamos', 'acceso' => 'acceso', 'registro' => 'registro', 'salir' => 'salir'];
if (!isset($rutas[$ruta])) {
    http_response_code(404);
    $vista = 'no-encontrado';
} else {
    $vista = $rutas[$ruta];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    procesar_formulario($vista);
}
mostrar_pagina($vista);
