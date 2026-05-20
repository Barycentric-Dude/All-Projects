<?php
class Role extends Model
{
    protected string $table = 'roles';

    public function getBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }

    public function getPermissions(int $roleId): array
    {
        return $this->raw(
            "SELECT module, action FROM permissions WHERE role_id = ?",
            [$roleId]
        );
    }

    public function setPermissions(int $roleId, array $permissions): void
    {
        $db = Database::getInstance();
        $db->delete('permissions', 'role_id = ?', [$roleId]);
        foreach ($permissions as $perm) {
            $db->insert('permissions', [
                'role_id' => $roleId,
                'module' => $perm['module'],
                'action' => $perm['action']
            ]);
        }
    }
}
