<?php
class MockDataProvider
{
    public static function catalog(): array
    {
        $books = [
            [
                'id' => '20000000-0000-4000-8000-000000000001',
                'copy_id' => '30000000-0000-4000-8000-000000000001',
                'title' => 'La casa de los espíritus',
                'author' => 'Isabel Allende',
                'genre' => 'Ficción',
                'description' => 'La historia de la familia Trueba a través de varias generaciones, entre recuerdos, amores y cambios sociales.',
                'cover_url' => 'recursos/libros/portadas/casa-de-los-espiritus.png',
            ],
            [
                'id' => '20000000-0000-4000-8000-000000000002',
                'copy_id' => '30000000-0000-4000-8000-000000000002',
                'title' => 'Las hermanas Blue',
                'author' => 'Coco Mellors',
                'genre' => 'Ficción',
                'description' => 'Tres hermanas afrontan el duelo, los vínculos familiares y la búsqueda de un nuevo comienzo.',
                'cover_url' => 'recursos/libros/portadas/hermanas-blue.png',
            ],
            [
                'id' => '20000000-0000-4000-8000-000000000003',
                'copy_id' => '30000000-0000-4000-8000-000000000003',
                'title' => 'Gente normal',
                'author' => 'Sally Rooney',
                'genre' => 'Romance',
                'description' => 'Una historia sobre la relación entre Marianne y Connell, sus encuentros y sus diferencias.',
                'cover_url' => 'recursos/libros/portadas/gente-normal.png',
            ],
            [
                'id' => '20000000-0000-4000-8000-000000000004',
                'copy_id' => '30000000-0000-4000-8000-000000000004',
                'title' => 'Todo lo que sé sobre el amor',
                'author' => 'Dolly Alderton',
                'genre' => 'No ficción',
                'description' => 'Recuerdos y reflexiones sobre la amistad, el amor y la llegada a la vida adulta.',
                'cover_url' => 'recursos/libros/portadas/todo-lo-que-se-del-amor.png',
            ],
            [
                'id' => '20000000-0000-4000-8000-000000000005',
                'copy_id' => '30000000-0000-4000-8000-000000000005',
                'title' => 'Vamos a morir todos',
                'author' => 'Emily Austin',
                'genre' => 'Ficción',
                'description' => 'Una novela sobre la ansiedad, las relaciones y la búsqueda de un lugar en el mundo.',
                'cover_url' => 'recursos/libros/portadas/vamos-a-morir-todos.png',
            ],
            [
                'id' => '20000000-0000-4000-8000-000000000006',
                'copy_id' => '30000000-0000-4000-8000-000000000006',
                'title' => 'Orgullo y prejuicio',
                'author' => 'Jane Austen',
                'genre' => 'Clásicos',
                'description' => 'Elizabeth Bennet y Fitzwilliam Darcy superan malentendidos, expectativas sociales y prejuicios.',
                'cover_url' => 'recursos/libros/portadas/orgullo-y-prejuicio.png',
            ],
        ];

        return array_map(
            static fn(array $book): array => [
                'id' => $book['id'],
                'title' => $book['title'],
                'author' => $book['author'],
                'description' => $book['description'],
                'cover_url' => $book['cover_url'],
                'categorias' => ['name' => $book['genre']],
                'ejemplares' => [['id' => $book['copy_id'], 'status' => 'available']],
            ],
            $books
        );
    }

    public static function loans(string $userId): array
    {
        $today = new DateTimeImmutable('today');
        $loans = [
            [
                'id' => '40000000-0000-4000-8000-000000000001',
                'title' => 'La biblioteca de la medianoche',
                'author' => 'Matt Haig',
                'cover_url' => 'recursos/libros/portadas/hermanas-blue.png',
                'borrowed_days_ago' => 8,
                'days_until_due' => 4,
                'status' => 'active',
                'progress' => 68,
            ],
            [
                'id' => '40000000-0000-4000-8000-000000000002',
                'title' => 'El jardín de los secretos',
                'author' => 'Clara Martín',
                'cover_url' => 'recursos/libros/portadas/gente-normal.png',
                'borrowed_days_ago' => 5,
                'days_until_due' => 9,
                'status' => 'active',
                'progress' => 41,
            ],
            [
                'id' => '40000000-0000-4000-8000-000000000003',
                'title' => 'Pequeñas cosas bellas',
                'author' => 'Cheryl Strayed',
                'cover_url' => 'recursos/libros/portadas/todo-lo-que-se-del-amor.png',
                'borrowed_days_ago' => 40,
                'days_until_due' => -12,
                'returned_days_ago' => 16,
                'status' => 'returned',
                'progress' => 100,
            ],
            [
                'id' => '40000000-0000-4000-8000-000000000004',
                'title' => 'La casa en la colina',
                'author' => 'Emma Donoghue',
                'cover_url' => 'recursos/libros/portadas/casa-de-los-espiritus.png',
                'borrowed_days_ago' => 80,
                'days_until_due' => -52,
                'returned_days_ago' => 56,
                'status' => 'returned',
                'progress' => 100,
            ],
        ];

        return array_map(
            static fn(array $loan): array => [
                'id' => $loan['id'],
                'borrower_id' => $userId,
                'borrowed_at' => $today->modify('-' . $loan['borrowed_days_ago'] . ' days')->format('Y-m-d'),
                'due_at' => $today->modify($loan['days_until_due'] . ' days')->format('Y-m-d'),
                'returned_at' => isset($loan['returned_days_ago'])
                    ? $today->modify('-' . $loan['returned_days_ago'] . ' days')->format('Y-m-d')
                    : null,
                'status' => $loan['status'],
                'progress' => $loan['progress'],
                'ejemplares' => [
                    'id' => '50000000-0000-4000-8000-' . substr($loan['id'], -12),
                    'documentos' => [
                        'title' => $loan['title'],
                        'author' => $loan['author'],
                        'cover_url' => $loan['cover_url'],
                    ],
                ],
            ],
            $loans
        );
    }

    public static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        $hex = bin2hex($bytes);
        return substr($hex, 0, 8) . '-' . substr($hex, 8, 4) . '-' . substr($hex, 12, 4) . '-' . substr($hex, 16, 4) . '-' . substr($hex, 20);
    }
}
