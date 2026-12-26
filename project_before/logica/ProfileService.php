<?php
declare(strict_types=1);

final class ProfileService
{
    private const ALLOWED_CATEGORIES = ['Ficción', 'Romance', 'Clásicos', 'Fantasía', 'Misterio', 'No ficción'];

    public function __construct(private UserRepository $users)
    {
    }

    public function savePreferences(string $userId, array $categoryNames): array
    {
        if (count($categoryNames) > count(self::ALLOWED_CATEGORIES)) {
            throw new InvalidArgumentException('Puedes elegir hasta seis géneros.');
        }
        foreach ($categoryNames as $categoryName) {
            if (!is_string($categoryName) || !in_array($categoryName, self::ALLOWED_CATEGORIES, true)) {
                throw new InvalidArgumentException('Una o más preferencias no son válidas.');
            }
        }
        if (count(array_unique($categoryNames)) !== count($categoryNames)) {
            throw new InvalidArgumentException('No puedes repetir un género.');
        }
        return $this->users->savePreferences($userId, $categoryNames);
    }
}
