<?php
declare(strict_types=1);

final class SessionLibraryRepository implements LibraryRepository
{
    public function listAvailableCopies(): array
    {
        $availableBooks = [];
        foreach ($this->catalog() as $book) {
            $availableCopies = array_values(array_filter(
                $book['ejemplares'],
                static fn(array $copy): bool => $copy['status'] === 'available'
            ));
            if ($availableCopies !== []) {
                $book['ejemplares'] = $availableCopies;
                $availableBooks[] = $book;
            }
        }
        return $availableBooks;
    }

    public function listLoans(string $userId): array
    {
        $loans = $this->loansForUser($userId);
        usort(
            $loans,
            static fn(array $first, array $second): int => strcmp($second['borrowed_at'], $first['borrowed_at'])
        );
        return $loans;
    }

    public function requestLoan(string $userId, string $copyId): array
    {
        $catalog = $this->catalog();
        foreach ($catalog as $bookIndex => $book) {
            foreach ($book['ejemplares'] as $copyIndex => $copy) {
                if ($copy['id'] !== $copyId) {
                    continue;
                }
                if ($copy['status'] !== 'available') {
                    throw new DomainException('Este ejemplar ya no está disponible.');
                }

                $catalog[$bookIndex]['ejemplares'][$copyIndex]['status'] = 'loaned';
                $_SESSION['mock_catalog'] = $catalog;
                $today = new DateTimeImmutable('today');
                $loan = [
                    'id' => MockDataProvider::uuid(),
                    'borrower_id' => $userId,
                    'borrowed_at' => $today->format('Y-m-d'),
                    'due_at' => $today->modify('+14 days')->format('Y-m-d'),
                    'returned_at' => null,
                    'status' => 'active',
                    'progress' => 0,
                    'ejemplares' => [
                        'id' => $copyId,
                        'documentos' => [
                            'title' => $book['title'],
                            'author' => $book['author'],
                            'cover_url' => $book['cover_url'],
                        ],
                    ],
                ];
                $loans = $this->loansForUser($userId);
                array_unshift($loans, $loan);
                $this->storeLoans($userId, $loans);
                return $loan;
            }
        }
        throw new InvalidArgumentException('No se encontró el ejemplar seleccionado.');
    }

    public function returnLoan(string $userId, string $loanId): array
    {
        $loans = $this->loansForUser($userId);
        foreach ($loans as $index => $loan) {
            if ($loan['id'] !== $loanId) {
                continue;
            }
            if ($loan['status'] !== 'active') {
                throw new DomainException('Este préstamo ya fue devuelto.');
            }

            $loans[$index]['status'] = 'returned';
            $loans[$index]['returned_at'] = (new DateTimeImmutable('today'))->format('Y-m-d');
            $this->makeCopyAvailable((string) ($loan['ejemplares']['id'] ?? ''));
            $this->storeLoans($userId, $loans);
            return $loans[$index];
        }
        throw new InvalidArgumentException('No se encontró el préstamo seleccionado.');
    }

    private function catalog(): array
    {
        if (!isset($_SESSION['mock_catalog'])) {
            $_SESSION['mock_catalog'] = MockDataProvider::catalog();
        }
        if (!is_array($_SESSION['mock_catalog'])) {
            throw new RuntimeException('El catálogo de sesión no es válido.');
        }

        $catalog = $_SESSION['mock_catalog'];
        $knownBookIds = array_column($catalog, 'id');
        foreach (MockDataProvider::catalog() as $seedBook) {
            if (!in_array($seedBook['id'], $knownBookIds, true)) {
                $catalog[] = $seedBook;
                $knownBookIds[] = $seedBook['id'];
            }
        }
        $_SESSION['mock_catalog'] = $catalog;
        return $catalog;
    }

    private function loansForUser(string $userId): array
    {
        if (!isset($_SESSION['mock_loans'][$userId])) {
            $_SESSION['mock_loans'][$userId] = MockDataProvider::loans($userId);
        }
        if (!is_array($_SESSION['mock_loans'][$userId])) {
            throw new RuntimeException('Los préstamos de sesión no son válidos.');
        }
        return $_SESSION['mock_loans'][$userId];
    }

    private function storeLoans(string $userId, array $loans): void
    {
        $_SESSION['mock_loans'][$userId] = $loans;
    }

    private function makeCopyAvailable(string $copyId): void
    {
        $catalog = $this->catalog();
        foreach ($catalog as $bookIndex => $book) {
            foreach ($book['ejemplares'] as $copyIndex => $copy) {
                if ($copy['id'] === $copyId) {
                    $catalog[$bookIndex]['ejemplares'][$copyIndex]['status'] = 'available';
                    $_SESSION['mock_catalog'] = $catalog;
                    return;
                }
            }
        }
    }
}
