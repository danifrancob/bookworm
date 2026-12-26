<?php
declare(strict_types=1);

final class LibraryDao implements LibraryRepository
{
    public function __construct(private SupabaseRestClient $client)
    {
    }

    public function listAvailableCopies(): array
    {
        return $this->client->request('GET', 'documentos', [
            'select' => 'id,title,author,description,cover_url,categorias(name),ejemplares!inner(id,status)',
            'ejemplares.status' => 'eq.available',
            'order' => 'created_at.desc',
        ]);
    }

    public function listLoans(string $userId): array
    {
        return $this->client->request('GET', 'prestamos', [
            'select' => 'id,borrowed_at,due_at,returned_at,status,ejemplares(id,documentos(title,author,cover_url))',
            'borrower_id' => 'eq.' . $userId,
            'order' => 'borrowed_at.desc',
        ]);
    }

    public function requestLoan(string $userId, string $copyId): array
    {
        return $this->client->request('POST', 'rpc/request_loan', [], [
            'p_user_id' => $userId,
            'p_copy_id' => $copyId,
        ]);
    }

    public function returnLoan(string $userId, string $loanId): array
    {
        return $this->client->request('POST', 'rpc/return_loan', [], [
            'p_user_id' => $userId,
            'p_loan_id' => $loanId,
        ]);
    }
}
