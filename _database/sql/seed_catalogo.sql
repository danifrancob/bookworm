-- Carga idempotente del catálogo visible en presentacion/assets/libros/portadas.
-- Ejecutar en PostgreSQL después de cargar esquema.sql.

ALTER TABLE public.documentos
    ADD COLUMN IF NOT EXISTS portada_url text;

INSERT INTO public.categorias (nombre, descripcion) VALUES
    ('Ficción', 'Novela y narrativa'),
    ('Romance', 'Relaciones y vida afectiva'),
    ('No ficción', 'Memorias y ensayo'),
    ('Clásicos', 'Obras clásicas de la literatura')
ON CONFLICT (nombre) DO NOTHING;

INSERT INTO public.documentos (categoria_id, titulo, autor, descripcion, portada_url)
SELECT categoria.id, libro.titulo, libro.autor, libro.descripcion, libro.portada_url
FROM (VALUES
    ('La casa de los espíritus', 'Isabel Allende', 'Ficción', 'Historia de la familia Trueba a través de varias generaciones, entre memoria, amor y cambios sociales.', 'presentacion/assets/libros/portadas/casa-de-los-espiritus.png'),
    ('Las hermanas Blue', 'Coco Mellors', 'Ficción', 'Tres hermanas afrontan el duelo, sus vínculos familiares y la búsqueda de un nuevo comienzo.', 'presentacion/assets/libros/portadas/hermanas-blue.png'),
    ('Gente normal', 'Sally Rooney', 'Romance', 'Marianne y Connell exploran su relación a lo largo de los años y sus diferencias sociales.', 'presentacion/assets/libros/portadas/gente-normal.png'),
    ('Todo lo que sé sobre el amor', 'Dolly Alderton', 'No ficción', 'Memorias y reflexiones sobre la amistad, el amor y la vida adulta.', 'presentacion/assets/libros/portadas/todo-lo-que-se-del-amor.png'),
    ('Vamos a morir todos', 'Emily Austin', 'Ficción', 'Una novela sobre la ansiedad, las relaciones y la búsqueda de un lugar en el mundo.', 'presentacion/assets/libros/portadas/vamos-a-morir-todos.png'),
    ('Orgullo y prejuicio', 'Jane Austen', 'Clásicos', 'Elizabeth Bennet y Fitzwilliam Darcy superan malentendidos, expectativas y prejuicios.', 'presentacion/assets/libros/portadas/orgullo-y-prejuicio.png')
) AS libro(titulo, autor, categoria, descripcion, portada_url)
JOIN public.categorias AS categoria ON categoria.nombre = libro.categoria
WHERE NOT EXISTS (
    SELECT 1 FROM public.documentos AS existente WHERE existente.titulo = libro.titulo
);

UPDATE public.documentos AS documento
SET portada_url = libro.portada_url
FROM (VALUES
    ('La casa de los espíritus', 'presentacion/assets/libros/portadas/casa-de-los-espiritus.png'),
    ('Las hermanas Blue', 'presentacion/assets/libros/portadas/hermanas-blue.png'),
    ('Gente normal', 'presentacion/assets/libros/portadas/gente-normal.png'),
    ('Todo lo que sé sobre el amor', 'presentacion/assets/libros/portadas/todo-lo-que-se-del-amor.png'),
    ('Vamos a morir todos', 'presentacion/assets/libros/portadas/vamos-a-morir-todos.png'),
    ('Orgullo y prejuicio', 'presentacion/assets/libros/portadas/orgullo-y-prejuicio.png')
) AS libro(titulo, portada_url)
WHERE documento.titulo = libro.titulo
  AND documento.portada_url IS DISTINCT FROM libro.portada_url;

INSERT INTO public.ejemplares (documento_id, codigo, estado)
SELECT documento.id, 'BW-' || documento.id::text, 'disponible'
FROM public.documentos AS documento
WHERE documento.titulo IN (
    'La casa de los espíritus',
    'Las hermanas Blue',
    'Gente normal',
    'Todo lo que sé sobre el amor',
    'Vamos a morir todos',
    'Orgullo y prejuicio'
)
AND NOT EXISTS (
    SELECT 1 FROM public.ejemplares AS ejemplar
    WHERE ejemplar.documento_id = documento.id
);
