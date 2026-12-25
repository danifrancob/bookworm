# Bookworm

Aplicación PHP SSR con separación entre presentación, negocio y persistencia. Los datos se leen y escriben en PostgreSQL mediante PDO; Supabase Auth gestiona el alta y el inicio de sesión.

## Configuración

1. Copia `.env.example` como `.env`.
2. En Supabase, abre **Connect → Direct → Connection string → Session pooler** y copia el host, usuario, puerto y base de datos indicados. Usa esa cadena como `SUPABASE_DB_URL` y codifica en URL los caracteres reservados de la contraseña.
3. Completa `SUPABASE_URL` y `SUPABASE_ANON_KEY` con los datos del proyecto.
4. Verifica que PHP tenga `pdo_pgsql`, `pdo` y `curl` habilitados.

No guardes `.env` en el control de versiones.

## Ejecución

Desde la raíz del proyecto:

```bash
php -S 127.0.0.1:8000 public/index.php
```

Abre `http://127.0.0.1:8000/index.php`.

## Capas

- `presentation/`: páginas SSR, componentes, estilos, JavaScript y recursos.
- `business/`: controladores, servicios, validaciones y DTOs.
- `persistence/dao/`: consultas parametrizadas PostgreSQL y transacciones.
- `persistence/config/SupabaseClient.php`: carga de entorno y conexión PDO.
- `persistence/SupabaseAuth.php`: integración de Supabase Auth.
