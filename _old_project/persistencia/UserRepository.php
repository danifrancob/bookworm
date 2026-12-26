<?php
interface UserRepository
{
    public function findByEmail(string $email): ?array;

    public function create(string $name, string $email, string $passwordHash): array;

    public function updateProfile(string $userId, string $name): array;

    public function savePreferences(string $userId, array $categoryNames): array;
}
