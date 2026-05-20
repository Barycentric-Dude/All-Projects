<?php
// ============================================================
// TRY ERP - Role Management Controller
// ============================================================

namespace App\Controllers;

use App\Core\Controller;

class RoleController extends Controller
{
    public function index()
    {
        $roles = $this->db->query("
            SELECT r.*, COUNT(ur.user_id) as user_count
            FROM roles r
            LEFT JOIN user_roles ur ON r.id = ur.role_id
            GROUP BY r.id
            ORDER BY r.name
        ")->fetchAll();

        $this->render('settings.roles', ['roles' => $roles]);
    }

    public function create()
    {
        $permissions = require CONFIG_PATH . DS . 'permissions.php';
        $this->render('settings.role-form', ['role' => null, 'permissions' => $permissions, 'rolePermissions' => []]);
    }

    public function store()
    {
        $name = $this->getPost('name');
        $slug = $this->getPost('slug');
        $description = $this->getPost('description');
        $permissionSlugs = $this->getPost('permissions', []);

        if (!$name || !$slug) {
            $this->setFlash('error', 'Name and slug are required');
            $this->back();
        }

        $roleId = $this->db->query(
            "INSERT INTO roles (name, slug, description) VALUES (?, ?, ?)",
            [$name, $slug, $description]
        )->lastInsertId();

        // Assign permissions
        if (!empty($permissionSlugs)) {
            $perms = $this->db->query(
                "SELECT id, slug FROM permissions WHERE slug IN (" . implode(',', array_fill(0, count($permissionSlugs), '?')) . ")",
                $permissionSlugs
            )->fetchAll();

            foreach ($perms as $perm) {
                $this->db->query(
                    "INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)",
                    [$roleId, $perm->id]
                );
            }
        }

        $this->setFlash('success', 'Role created successfully');
        $this->redirect('/settings/roles');
    }

    public function edit($id)
    {
        $role = $this->db->query("SELECT * FROM roles WHERE id = ?", [$id])->fetch();
        if (!$role) {
            $this->setFlash('error', 'Role not found');
            $this->redirect('/settings/roles');
        }

        $permissions = require CONFIG_PATH . DS . 'permissions.php';
        $rolePerms = $this->db->query(
            "SELECT p.slug FROM permissions p JOIN role_permissions rp ON p.id = rp.permission_id WHERE rp.role_id = ?",
            [$id]
        )->fetchAll();
        $rolePermissionSlugs = array_map(function ($p) { return $p->slug; }, $rolePerms);

        $this->render('settings.role-form', [
            'role' => $role,
            'permissions' => $permissions,
            'rolePermissions' => $rolePermissionSlugs,
        ]);
    }

    public function update($id)
    {
        $name = $this->getPost('name');
        $description = $this->getPost('description');
        $permissionSlugs = $this->getPost('permissions', []);

        $this->db->query(
            "UPDATE roles SET name = ?, description = ? WHERE id = ?",
            [$name, $description, $id]
        );

        // Update permissions
        $this->db->query("DELETE FROM role_permissions WHERE role_id = ?", [$id]);

        if (!empty($permissionSlugs)) {
            $perms = $this->db->query(
                "SELECT id, slug FROM permissions WHERE slug IN (" . implode(',', array_fill(0, count($permissionSlugs), '?')) . ")",
                $permissionSlugs
            )->fetchAll();

            foreach ($perms as $perm) {
                $this->db->query(
                    "INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)",
                    [$id, $perm->id]
                );
            }
        }

        $this->setFlash('success', 'Role updated successfully');
        $this->redirect('/settings/roles');
    }

    public function delete($id)
    {
        if ($id <= 6) {
            $this->setFlash('error', 'Cannot delete system roles');
            $this->back();
        }

        $this->db->query("DELETE FROM roles WHERE id = ?", [$id]);
        $this->setFlash('success', 'Role deleted successfully');
        $this->redirect('/settings/roles');
    }
}
