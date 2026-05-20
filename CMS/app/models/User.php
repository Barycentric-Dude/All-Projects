<?php
class User extends Model
{
    protected string $table = 'users';

    public function getByEmail(string $email): ?array
    {
        return $this->findBy('email', $email);
    }

    public function getByUsername(string $username): ?array
    {
        return $this->findBy('username', $username);
    }

    public function getAllWithRoles(): array
    {
        return $this->raw(
            "SELECT u.*, r.name as role_name, r.slug as role_slug
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id
             ORDER BY u.created_at DESC"
        );
    }

    public function updatePassword(int $id, string $password): bool
    {
        return $this->update($id, [
            'password' => Security::hashPassword($password)
        ]);
    }

    public function getActiveCount(): int
    {
        $result = $this->rawSingle("SELECT COUNT(*) as count FROM users WHERE status = 1");
        return $result['count'] ?? 0;
    }

    public function getRecentUsers(int $limit = 5): array
    {
        return $this->raw(
            "SELECT u.*, r.name as role_name
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id
             ORDER BY u.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }
}
