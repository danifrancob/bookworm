ALTER TABLE public.usuarios ADD COLUMN IF NOT EXISTS contrasena_hash text;
ALTER TABLE public.usuarios ADD COLUMN IF NOT EXISTS generos jsonb NOT NULL DEFAULT '[]'::jsonb;
ALTER TABLE public.usuarios ADD COLUMN IF NOT EXISTS fecha_registro timestamptz NOT NULL DEFAULT now();
