<?php
declare(strict_types=1);

final class AuthService
{
    public function __construct(private UserRepository $users)
    {
    }

    public function register(string $name, string $email, string $password): array
    {
        $name = trim($name);
        $email = strtolower(trim($email));
        if ($name === '' || mb_strlen($name) > 100) {
            throw new InvalidArgumentException('El nombre es obligatorio y no puede superar 100 caracteres.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
            throw new InvalidArgumentException('Introduce un correo electrónico válido.');
        }
        if (strlen($password) < 10 || strlen($password) > 72) {
            throw new InvalidArgumentException('La contraseña debe tener entre 10 y 72 caracteres.');
        }
        if ($this->users->findByEmail($email) !== null) {
            throw new DomainException('Ya existe una cuenta con ese correo electrónico.');
        }

        $user = $this->users->create($name, $email, password_hash($password, PASSWORD_DEFAULT));
        return $this->publicUser($user);
    }

    public function authenticate(string $email, string $password): array
    {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            throw new InvalidArgumentException('Introduce tu correo electrónico y tu contraseña.');
        }
        $user = $this->users->findByEmail($email);
        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            throw new DomainException('El correo o la contraseña no son correctos.');
        }
        return $this->publicUser($user);
    }

    private function publicUser(array $user): array
    {
        return [
            'id' => (string) $user['id'],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
            'registeredAt' => $user['created_at'] ?? null,
            'genres' => array_values(array_filter(array_map(
                static fn(array $preference): ?string => $preference['categorias']['name'] ?? null,
                $user['preferencias_lectura'] ?? []
            ))),
        ];
    }
}
