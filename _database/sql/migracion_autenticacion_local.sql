-- Ejecutar una vez en la base existente antes de usar el login PHP.
-- Conserva perfiles y préstamos; cuentas antiguas necesitan definir contraseña.

ALTER TABLE public.usuarios
    DROP CONSTRAINT IF EXISTS usuarios_id_fkey,
    ALTER COLUMN id SET DEFAULT gen_random_uuid(),
    ADD COLUMN IF NOT EXISTS contrasena_hash text;

ALTER TABLE public.usuarios
    DROP CONSTRAINT IF EXISTS usuarios_correo_check;
ALTER TABLE public.usuarios
    DROP CONSTRAINT IF EXISTS usuarios_correo_minusculas;
ALTER TABLE public.usuarios
    ADD CONSTRAINT usuarios_correo_minusculas CHECK (
        correo = lower(btrim(correo))
        AND correo ~ '^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$'
    );

ALTER TABLE public.prestamos
    DROP CONSTRAINT IF EXISTS prestamos_fecha_devolucion_valida;
ALTER TABLE public.prestamos
    ADD CONSTRAINT prestamos_fecha_devolucion_valida
    CHECK (fecha_devolucion IS NULL OR fecha_devolucion >= fecha_prestamo);

DO $bloque$
BEGIN
    IF to_regclass('auth.users') IS NOT NULL THEN
        EXECUTE 'DROP TRIGGER IF EXISTS al_crear_usuario_auth ON auth.users';
    END IF;
END;
$bloque$;

DROP FUNCTION IF EXISTS public.crear_perfil_usuario();

CREATE INDEX IF NOT EXISTS documentos_categoria_id_idx ON public.documentos (categoria_id);
CREATE INDEX IF NOT EXISTS ejemplares_documento_id_idx ON public.ejemplares (documento_id);
CREATE INDEX IF NOT EXISTS prestamos_usuario_fecha_idx ON public.prestamos (usuario_id, fecha_prestamo DESC);
CREATE UNIQUE INDEX IF NOT EXISTS prestamos_un_ejemplar_activo_idx
    ON public.prestamos (ejemplar_id) WHERE estado = 'activo';

-- La aplicación usa una conexión PostgreSQL privada, así que las políticas RLS
-- del diseño anterior no forman parte del modelo de acceso.
ALTER TABLE public.usuarios DISABLE ROW LEVEL SECURITY;
ALTER TABLE public.categorias DISABLE ROW LEVEL SECURITY;
ALTER TABLE public.documentos DISABLE ROW LEVEL SECURITY;
ALTER TABLE public.ejemplares DISABLE ROW LEVEL SECURITY;
ALTER TABLE public.prestamos DISABLE ROW LEVEL SECURITY;

DO $bloque$
DECLARE
    politica record;
BEGIN
    FOR politica IN
        SELECT schemaname, tablename, policyname
        FROM pg_policies
        WHERE schemaname = 'public'
          AND tablename IN ('usuarios', 'categorias', 'documentos', 'ejemplares', 'prestamos')
    LOOP
        EXECUTE format('DROP POLICY %I ON %I.%I', politica.policyname, politica.schemaname, politica.tablename);
    END LOOP;
END;
$bloque$;

-- Los usuarios existentes conservan perfil e historial, pero no pueden iniciar
-- sesión hasta que se les asigne un hash generado con password_hash() en PHP.
