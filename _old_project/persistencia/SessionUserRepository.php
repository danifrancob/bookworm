<?php
declare(strict_types=1);

final class SessionUserRepository implements UserRepository
{
    public function findByEmail(string $email): ?array
    {
        $email = strtolower(trim($email));
        foreach ($this->users() as $user) {
            if (strtolower((string) ($user['email'] ?? '')) === $email) {
                return $user;
            }
        }
        return null;
    }

    public function create(string $name, string $email, string $passwordHash): array
    {
        if ($this->findByEmail($email) !== null) {
            throw new DomainException('Ya existe una cuenta con ese correo electrónico.');
        }

        $user = [
            'id' => bin2hex(random_bytes(16)),
            'name' => $name,
            'email' => strtolower(trim($email)),
            'password_hash' => $passwordHash,
            'created_at' => date(DATE_ATOM),
            'preferencias_lectura' => [],
        ];
        $users = $this->users();
        $users[$user['id']] = $user;
        $_SESSION['mock_users'] = $users;

        return $user;
    }

    public function updateProfile(string $userId, string $name): array
    {
        $users = $this->users();
        if (!isset($users[$userId])) {
            throw new RuntimeException('No se encontró el usuario de la sesión.');
        }

        $users[$userId]['name'] = $name;
        $_SESSION['mock_users'] = $users;
        return $users[$userId];
    }

    public function savePreferences(string $userId, array $categoryNames): array
    {
        $users = $this->users();
        if (!isset($users[$userId])) {
            throw new RuntimeException('No se encontró el usuario de la sesión.');
        }

        $users[$userId]['preferencias_lectura'] = array_map(
            static fn(string $name): array => ['categorias' => ['name' => $name]],
            array_values($categoryNames)
        );
        $_SESSION['mock_users'] = $users;
        return array_values($categoryNames);
    }

    private function users(): array
    {
        if (!isset($_SESSION['mock_users'])) {
            $_SESSION['mock_users'] = [];
        }
        if (!is_array($_SESSION['mock_users'])) {
            throw new RuntimeException('El almacén de usuarios de sesión no es válido.');
        }
        return $_SESSION['mock_users'];
    }
}
