# Bookworm

Aplicación MVC de biblioteca comunitaria con PHP, JavaScript vanilla y una capa de datos intercambiable.

## Arquitectura MVC

- **Enrutador:** `index.php` selecciona la vista según el parámetro `route` (`index.php?route=catalog`, etc.); `/index.php?route=api` procesa operaciones JSON. `.htaccess` ofrece además rutas limpias como `/catalog` y `/api`.
- **Lógica:** `logica/` contiene los servicios de negocio, la factoría de servicios, el inicio de sesión y el controlador de API.
- **Presentación:** `presentacion/vistas/` contiene la plantilla; `presentacion/css/`, `presentacion/js/` y `presentacion/assets/` contienen los recursos de interfaz.
- **Persistencia:** `persistencia/` contiene los contratos, repositorios de sesión, DAO y cliente REST para Supabase.
- **Configuración y esquema:** `config/` y `database/sql/` permanecen separados de las tres capas.

Apache usa `.htaccess` para dirigir las rutas limpias a `index.php`, servir directamente los recursos estáticos y bloquear el acceso web a las capas de servidor. Las rutas `index.php?route=...` funcionan también cuando el servidor no tiene `mod_rewrite` habilitado. Para rutas limpias, Apache debe permitir `mod_rewrite` y `AllowOverride`.

PHP sirve la plantilla y los datos iniciales; JavaScript renderiza los componentes y coordina las interacciones con `/api`.

La aplicación selecciona el proveedor `supabase` cuando existe una clave privada de servidor; sin ella, conserva `session` como fallback. En este workspace, `config/local.php` lee `secret_key` desde `secrets.txt`, que está ignorado por Git y bloqueado por Apache. La clave publicable no se utiliza en el servidor. La secret key actúa como `service_role`, omite RLS y debe permanecer únicamente en el backend PHP. Para desplegar, configura `SUPABASE_URL` y `SUPABASE_SECRET_KEY` como variables de entorno, y selecciona `BOOKWORM_DATA_PROVIDER=supabase` si se necesita sobrescribir el proveedor. Las secret keys omiten el encabezado Bearer de JWT; las claves `service_role` legadas siguen siendo compatibles.

El endpoint base del proyecto es `https://icgqpkkkxzigmqzqcfks.supabase.co/rest/v1/`. Los recursos del PDF son `/usuarios`, `/categorias`, `/documentos`, `/ejemplares` y `/prestamos`. Los DAO consultan relaciones entre esas tablas y también llaman a `/rpc/request_loan`, `/rpc/return_loan` y `/rpc/save_reading_preferences`, definidas en la migración SQL.

### Recursos visuales

`presentacion/assets/` agrupa los archivos por uso: `backgrounds/`, `illustrations/`, `logos/`, `avatars/`, `books/covers/`, `books/spines/`, `icons/`, `decorations/`, `textures/` y `previews/`. Las imágenes JPEG usan extensión `.jpg`; JavaScript y CSS apuntan a las rutas descriptivas dentro de estas carpetas.

### Relaciones principales

- `categorias` 1:N `documentos`; cada documento puede tener varios `ejemplares`.
- `usuarios` 1:N `ejemplares` como persona propietaria, y 1:N `prestamos` como persona prestataria.
- `usuarios` N:M `categorias` para preferencias, mediante `preferencias_lectura`.
- `ejemplares` 1:N `prestamos` para conservar el historial; solo puede haber un préstamo activo por ejemplar.

## Preparar el esquema de Supabase

Cuando haya acceso a Supabase, en su SQL Editor revisa y ejecuta manualmente:

1. `database/sql/001_create_library_schema.sql`: seis tablas relacionadas, RLS, índices y operaciones transaccionales para solicitar/devolver ejemplares y guardar preferencias.
2. `database/sql/002_seed_catalog.sql`: categorías y documentos iniciales con portadas de `presentacion/assets/`; hace falta para que el catálogo tenga registros y se puedan seleccionar géneros.

Las contraseñas se guardan como hashes `password_hash()` de PHP, nunca en texto plano. En el proveedor actual, tanto la autenticación como los datos de prueba se manejan en el servidor mediante sesiones PHP; no se utiliza Supabase para renderizar datos.

## Ejecutar con XAMPP

Requisitos: PHP 8.1 o superior con la extensión `mbstring` y Apache. La extensión `curl` y las credenciales de Supabase solo hacen falta al cambiar al proveedor `supabase`.

1. Coloca la carpeta dentro de `htdocs` y arranca Apache en XAMPP.
2. Abre `http://localhost/Bookworm-HTML-CSS-JS/`.
3. Registra una cuenta de prueba y úsala durante la sesión actual.

`config/local.php` y `secrets.txt` son archivos locales y no deben añadirse al repositorio ni al ZIP de entrega. En un hosting, almacena la secret key en la configuración privada del servidor como `SUPABASE_SECRET_KEY`; no la expongas al navegador ni la incluyas en el código público. `SUPABASE_SERVICE_ROLE_KEY` se admite únicamente como compatibilidad con el formato legado.

## Seguridad y reglas

- Cookies de sesión `HttpOnly`, `SameSite=Lax`, sesión estricta y renovación del identificador tras autenticar.
- Token CSRF en las operaciones POST.
- Hash de contraseñas con `PASSWORD_DEFAULT` y verificación con `password_verify`, también en el proveedor de sesión.
- Los datos de sesión son solo para demostración y se pierden al expirar la sesión; no deben usarse como almacenamiento de producción.
- En el proveedor Supabase, el acceso a datos se realiza exclusivamente en el servidor con el secreto privado y las migraciones habilitan RLS.
- Una solicitud bloquea el ejemplar y crea el préstamo dentro de una función SQL; la base de datos impide préstamos activos duplicados cuando se use Supabase.

## Estructura principal

```text
index.php          Enrutador de páginas y API
logica/            Servicios, bootstrap y controlador API
presentacion/
  vistas/          Plantilla compartida
  css/ js/ assets/ Interfaz y recursos visuales
persistencia/      Repositorios, DAO y cliente de datos
config/            Configuración local privada
database/sql/      SQL para ejecutar manualmente
```
