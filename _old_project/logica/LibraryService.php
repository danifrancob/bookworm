<?php
declare(strict_types=1);

final class LibraryService
{
    public function __construct(private LibraryRepository $library)
    {
    }

    public function catalog(): array
    {
        return $this->library->listAvailableCopies();
    }

    public function loans(string $userId): array
    {
        return $this->library->listLoans($userId);
    }

    public function requestLoan(string $userId, string $copyId): array
    {
        if (!self::isUuid($copyId)) {
            throw new InvalidArgumentException('El ejemplar seleccionado no es válido.');
        }
        return $this->library->requestLoan($userId, $copyId);
    }

    public function returnLoan(string $userId, string $loanId): array
    {
        if (!self::isUuid($loanId)) {
            throw new InvalidArgumentException('El préstamo seleccionado no es válido.');
        }
        return $this->library->returnLoan($userId, $loanId);
    }

    private static function isUuid(string $value): bool
    {
        return (bool) preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $value);
    }
}
