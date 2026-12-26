INSERT INTO public.categorias (nombre, descripcion) VALUES
    ('Ficción', 'Narrativa de ficción'),
    ('Romance', 'Historias románticas'),
    ('Clásicos', 'Obras clásicas'),
    ('Fantasía', 'Mundos imaginarios'),
    ('Misterio', 'Intriga y misterio'),
    ('No ficción', 'Ensayo y divulgación')
ON CONFLICT (nombre) DO NOTHING;

INSERT INTO public.documentos (categoria_id, titulo, autor, descripcion, portada_url)
SELECT c.id, datos.titulo, datos.autor, datos.descripcion, datos.portada_url
FROM (VALUES
    ('Ficción','La casa de los espíritus','Isabel Allende','Una saga familiar atravesada por la memoria y lo extraordinario.','assets/books/covers/la-casa-de-los-espiritus.png'),
    ('Ficción','Las hermanas Blue','Coco Mellors','Tres hermanas reconstruyen sus vínculos y sus vidas.','assets/books/covers/blue-sisters.png'),
    ('Ficción','Gente normal','Sally Rooney','Una relación que cambia con el tiempo y las circunstancias.','assets/books/covers/normal-people.png'),
    ('No ficción','Todo lo que sé sobre el amor','Dolly Alderton','Memorias sobre amistad, crecimiento y afectos.','assets/books/covers/todo-lo-que-se-del-amor.png'),
    ('No ficción','Vamos a morir todos','Emily Austin','Una exploración íntima de la ansiedad y la vida cotidiana.','assets/books/covers/vamos-a-morir-todos.png'),
    ('Clásicos','Orgullo y prejuicio','Jane Austen','Una novela sobre primeras impresiones y relaciones.','assets/books/covers/pride-and-prejudice.png')
) AS datos(categoria,titulo,autor,descripcion,portada_url)
JOIN public.categorias c ON c.nombre = datos.categoria
WHERE NOT EXISTS (SELECT 1 FROM public.documentos d WHERE d.titulo = datos.titulo);

INSERT INTO public.ejemplares (documento_id)
SELECT d.id FROM public.documentos d
WHERE NOT EXISTS (SELECT 1 FROM public.ejemplares e WHERE e.documento_id = d.id);
