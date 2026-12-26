# Bookworm

Aplicación monolítica PHP con páginas SSR y tres capas: presentación, lógica y persistencia. PostgreSQL se usa como base de datos normal mediante PDO y consultas preparadas. La autenticación guarda contraseñas con `password_hash` y mantiene al usuario en `$_SESSION`.

## Configuración

1. La cadena PostgreSQL se configura directamente en `persistencia/configuracion/ConexionBD.php`.
2. Asegúrate de tener habilitadas las extensiones PHP `pdo` y `pdo_pgsql`.
3. En una base de datos vacía, ejecuta `php guiones/configurar_bd.php nueva`. Si ya tienes las tablas anteriores, ejecuta `php guiones/configurar_bd.php migrar` para conservar los perfiles y préstamos.
4. Carga el catálogo y las cuentas de prueba con `php guiones/cargar_datos_mock.php`.

Las tres cuentas demo usan la contraseña `BookwormDemo2026!`: `demo@bookworm.test`, `ana@bookworm.test` y `marco@bookworm.test`.

La migración conserva cuentas existentes, pero esas cuentas no tienen un hash local de contraseña. Tendrás que asignarles uno con PHP `password_hash()` antes de permitirles iniciar sesión.

## Ejecución

Desde la raíz: `php -S 127.0.0.1:8000 publico/entrada.php` y abre `http://127.0.0.1:8000/entrada.php`.

## Capas

- `presentacion/`: páginas SSR, JavaScript, CSS y assets.
- `logica/`: controladores, validación y reglas de negocio.
- `persistencia/dao/`: consultas SQL parametrizadas con PDO.
