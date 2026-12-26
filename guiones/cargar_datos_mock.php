<?php

require_once __DIR__ . '/../persistencia/configuracion/ConexionBD.php';

$conexion = ConexionBD::conexionBaseDatos();
$archivoCatalogo = __DIR__ . '/../_database/sql/seed_catalogo.sql';
$sqlCatalogo = file_get_contents($archivoCatalogo);

if ($sqlCatalogo === false) {
    fwrite(STDERR, "No se pudo leer el SQL de catálogo.\n");
    exit(1);
}

$cuentas = [
    ['nombre' => 'Lectora Demo', 'correo' => 'demo@bookworm.test'],
    ['nombre' => 'Ana García', 'correo' => 'ana@bookworm.test'],
    ['nombre' => 'Marco Ruiz', 'correo' => 'marco@bookworm.test'],
];
$contrasenaDemo = 'BookwormDemo2026!';

try {
    $conexion->beginTransaction();
    $conexion->exec($sqlCatalogo);

    $guardarUsuario = $conexion->prepare(
        'INSERT INTO public.usuarios (nombre, correo, contrasena_hash)
         VALUES (:nombre, :correo, :contrasena_hash)
         ON CONFLICT (correo) DO UPDATE
         SET nombre = EXCLUDED.nombre, contrasena_hash = EXCLUDED.contrasena_hash
         RETURNING id'
    );
    $usuarios = [];
    foreach ($cuentas as $cuenta) {
        $guardarUsuario->execute([
            'nombre' => $cuenta['nombre'],
            'correo' => $cuenta['correo'],
            'contrasena_hash' => password_hash($contrasenaDemo, PASSWORD_DEFAULT),
        ]);
        $usuarios[$cuenta['correo']] = $guardarUsuario->fetchColumn();
    }

    $buscarEjemplar = $conexion->prepare(
        'SELECT e.id
         FROM public.ejemplares AS e
         JOIN public.documentos AS d ON d.id = e.documento_id
         WHERE d.titulo = :titulo
           AND e.estado = :estado
           AND NOT EXISTS (
               SELECT 1 FROM public.prestamos AS p
               WHERE p.ejemplar_id = e.id AND p.estado = :estado_prestamo
           )
         ORDER BY e.id
         LIMIT 1
         FOR UPDATE OF e'
    );
    $crearPrestamo = $conexion->prepare(
        'INSERT INTO public.prestamos (usuario_id, ejemplar_id, fecha_prestamo, estado)
         VALUES (:usuario_id, :ejemplar_id, now(), :estado)'
    );
    $marcarPrestado = $conexion->prepare(
        'UPDATE public.ejemplares SET estado = :estado WHERE id = :id'
    );

    foreach ([
        ['correo' => 'demo@bookworm.test', 'titulo' => 'La casa de los espíritus'],
        ['correo' => 'ana@bookworm.test', 'titulo' => 'Gente normal'],
    ] as $solicitud) {
        $buscarEjemplar->execute([
            'titulo' => $solicitud['titulo'],
            'estado' => 'disponible',
            'estado_prestamo' => 'activo',
        ]);
        $ejemplarId = $buscarEjemplar->fetchColumn();
        if ($ejemplarId === false) {
            continue;
        }

        $crearPrestamo->execute([
            'usuario_id' => $usuarios[$solicitud['correo']],
            'ejemplar_id' => $ejemplarId,
            'estado' => 'activo',
        ]);
        $marcarPrestado->execute(['estado' => 'prestado', 'id' => $ejemplarId]);
    }

    $conexion->commit();
    echo "Datos de demostración cargados.\n";
    echo "Cuentas: demo@bookworm.test, ana@bookworm.test, marco@bookworm.test\n";
    echo "Contraseña de las cuentas: {$contrasenaDemo}\n";
} catch (Throwable $error) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    fwrite(STDERR, 'No se pudieron cargar los datos de demostración: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
