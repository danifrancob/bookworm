<?php
declare(strict_types=1);

interface LibraryRepository
{
    public function listAvailableCopies(): array;

    public function listLoans(string $userId): array;

    public function requestLoan(string $userId, string $copyId): array;

    public function returnLoan(string $userId, string $loanId): array;
}
