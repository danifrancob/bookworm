-- Optional catalog seed. Creates six available library copies using the local covers.
insert into public.categorias (id, name) values
    ('10000000-0000-4000-8000-000000000001', 'Ficción'),
    ('10000000-0000-4000-8000-000000000002', 'Romance'),
    ('10000000-0000-4000-8000-000000000003', 'No ficción'),
    ('10000000-0000-4000-8000-000000000004', 'Clásicos'),
    ('10000000-0000-4000-8000-000000000005', 'Fantasía'),
    ('10000000-0000-4000-8000-000000000006', 'Misterio')
on conflict (name) do nothing;

insert into public.documentos (id, category_id, title, author, description, cover_url) values
    ('20000000-0000-4000-8000-000000000001', '10000000-0000-4000-8000-000000000001', 'La casa de los espíritus', 'Isabel Allende', 'La historia de la familia Trueba a través de varias generaciones, entre recuerdos, amores y cambios sociales.', 'recursos/libros/portadas/casa-de-los-espiritus.png'),
    ('20000000-0000-4000-8000-000000000002', '10000000-0000-4000-8000-000000000001', 'Las hermanas Blue', 'Coco Mellors', 'Tres hermanas afrontan el duelo, los vínculos familiares y la búsqueda de un nuevo comienzo.', 'recursos/libros/portadas/hermanas-blue.png'),
    ('20000000-0000-4000-8000-000000000003', '10000000-0000-4000-8000-000000000002', 'Gente normal', 'Sally Rooney', 'Una historia sobre la relación entre Marianne y Connell, sus encuentros y sus diferencias.', 'recursos/libros/portadas/gente-normal.png'),
    ('20000000-0000-4000-8000-000000000004', '10000000-0000-4000-8000-000000000003', 'Todo lo que sé sobre el amor', 'Dolly Alderton', 'Recuerdos y reflexiones sobre la amistad, el amor y la llegada a la vida adulta.', 'recursos/libros/portadas/todo-lo-que-se-del-amor.png'),
    ('20000000-0000-4000-8000-000000000005', '10000000-0000-4000-8000-000000000001', 'Vamos a morir todos', 'Emily Austin', 'Una novela sobre la ansiedad, las relaciones y la búsqueda de un lugar en el mundo.', 'recursos/libros/portadas/vamos-a-morir-todos.png'),
    ('20000000-0000-4000-8000-000000000006', '10000000-0000-4000-8000-000000000004', 'Orgullo y prejuicio', 'Jane Austen', 'Elizabeth Bennet y Fitzwilliam Darcy superan malentendidos, expectativas sociales y prejuicios.', 'recursos/libros/portadas/orgullo-y-prejuicio.png')
on conflict (id) do nothing;

insert into public.ejemplares (id, document_id, owner_id, status) values
    ('30000000-0000-4000-8000-000000000001', '20000000-0000-4000-8000-000000000001', null, 'available'),
    ('30000000-0000-4000-8000-000000000002', '20000000-0000-4000-8000-000000000002', null, 'available'),
    ('30000000-0000-4000-8000-000000000003', '20000000-0000-4000-8000-000000000003', null, 'available'),
    ('30000000-0000-4000-8000-000000000004', '20000000-0000-4000-8000-000000000004', null, 'available'),
    ('30000000-0000-4000-8000-000000000005', '20000000-0000-4000-8000-000000000005', null, 'available'),
    ('30000000-0000-4000-8000-000000000006', '20000000-0000-4000-8000-000000000006', null, 'available')
on conflict (id) do nothing;
