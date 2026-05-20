<?php
require_once dirname(dirname(__DIR__)) . '/models/BaseModel.php';

class Role extends BaseModel {
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'slug', 'description', 'is_system'];
    protected $softDelete = false;

    public function getPermissions($roleId) {
        $sql = "SELECT p.* FROM permissions p 
                JOIN role_permissions rp ON p.id = rp.permission_id 
                WHERE rp.role_id = ? ORDER BY p.module, p.name";
        return $this->db->query($sql)->bind(1, $roleId)->resultSet();
    }

    public function syncPermissions($roleId, $permissionIds) {
        $this->db->query("DELETE FROM role_permissions WHERE role_id = ?")->bind(1, $roleId)->execute();
        foreach ($permissionIds as $permId) {
            $this->db->query("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)")
                ->bind(1, $roleId)->bind(2, $permId)->execute();
        }
        Audit::log('permissions_updated', 'rbac', $roleId, 'Role permissions updated');
        return true;
    }

    public function getAllWithCount() {
        $sql = "SELECT r.*, (SELECT COUNT(*) FROM users u WHERE u.role_id = r.id AND u.deleted_at IS NULL) as user_count 
                FROM roles r ORDER BY r.id";
        return $this->db->query($sql)->resultSet();
    }

    public function getUserCount($roleId) {
        $db = Database::getInstance();
        return $db->query("SELECT COUNT(*) as count FROM users WHERE role_id = ? AND deleted_at IS NULL")
            ->bind(1, $roleId)->single()->count;
    }

    public function isSystemRole($roleId) {
        $role = $this->getById($roleId);
        return $role && $role->is_system;
    }
}
