<?php
declare(strict_types=1);

final class SupabaseRequestException extends RuntimeException
{
    public function __construct(public readonly int $statusCode)
    {
        parent::__construct('Supabase rejected the request.');
    }
}
