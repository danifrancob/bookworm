<?php
declare(strict_types=1);

final class UserDao implements UserRepository
{
    public function __construct(private SupabaseRestClient $client)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $rows = $this->client->request('GET', 'usuarios', [
            'select' => 'id,name,email,password_hash,created_at,preferencias_lectura(categorias(name))',
            'email' => 'eq.' . $email,
            'limit' => '1',
        ]);
        return $rows[0] ?? null;
    }

    public function create(string $name, string $email, string $passwordHash): array
    {
        $rows = $this->client->request('POST', 'usuarios', [], [
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
        ], 'return=representation');
        if (!isset($rows[0])) {
            throw new RuntimeException('No se pudo crear el usuario.');
        }
        return $rows[0];
    }

    public function updateProfile(string $userId, string $name): array
    {
        $rows = $this->client->request('PATCH', 'usuarios', [
            'id' => 'eq.' . $userId,
        ], ['name' => $name], 'return=representation');
        if (!isset($rows[0])) {
            throw new RuntimeException('No se pudo actualizar el perfil.');
        }
        return $rows[0];
    }

    public function savePreferences(string $userId, array $categoryNames): array
    {
        $result = $this->client->request('POST', 'rpc/save_reading_preferences', [], [
            'p_user_id' => $userId,
            'p_category_names' => $categoryNames,
        ]);
        return array_values(array_filter($result, 'is_string'));
    }
}
