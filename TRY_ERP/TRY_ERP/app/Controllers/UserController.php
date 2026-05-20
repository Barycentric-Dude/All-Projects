<?php
// ============================================================
// TRY ERP - User Management Controller
// ============================================================

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Core\Auth;

class UserController extends Controller
{
    public function index()
    {
        $page = $this->getQuery('page', 1);
        $search = $this->getQuery('search');

        $where = '';
        $params = [];

        if ($search) {
            $where = "u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.username LIKE ?";
            $params = ["%{$search}%", "%{$search}%", "%{$search}%", "%{$search}%"];
        }

        $users = $this->db->query("
            SELECT u.*, GROUP_CONCAT(DISTINCT r.name SEPARATOR ', ') as role_names
            FROM users u
            LEFT JOIN user_roles ur ON u.id = ur.user_id
            LEFT JOIN roles r ON ur.role_id = r.id
            " . ($where ? "WHERE {$where}" : "") . "
            GROUP BY u.id
            ORDER BY u.created_at DESC
        ", $params)->fetchAll();

        $this->render('settings.users', ['users' => $users, 'search' => $search]);
    }

    public function create()
    {
        $roles = $this->db->query("SELECT * FROM roles ORDER BY name")->fetchAll();
        $entities = $this->db->query("SELECT id, company_name FROM legal_entities WHERE is_active = 1 ORDER BY company_name")->fetchAll();

        $this->render('settings.user-form', [
            'user' => null,
            'roles' => $roles,
            'entities' => $entities,
        ]);
    }

    public function store()
    {
        $username = $this->getPost('username');
        $email = $this->getPost('email');
        $password = $this->getPost('password');
        $firstName = $this->getPost('first_name');
        $lastName = $this->getPost('last_name');
        $phone = $this->getPost('phone');
        $isActive = $this->getPost('is_active', 1);
        $roleIds = $this->getPost('roles', []);
        $entityIds = $this->getPost('entity_ids', []);

        if (!$username || !$email || !$password || !$firstName) {
            $this->setFlash('error', 'Please fill in all required fields');
            $this->back();
        }

        // Check existing
        $existing = $this->db->query(
            "SELECT id FROM users WHERE username = ? OR email = ?",
            [$username, $email]
        )->fetch();

        if ($existing) {
            $this->setFlash('error', 'Username or email already exists');
            $this->back();
        }

        $auth = Auth::getInstance();

        $userId = $this->db->query(
            "INSERT INTO users (username, email, password, first_name, last_name, phone, is_active, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$username, $email, Security::hash($password), $firstName, $lastName, $phone, $isActive, $auth->id()]
        )->lastInsertId();

        // Assign roles
        if (!empty($roleIds)) {
            foreach ($roleIds as $roleId) {
                $this->db->query(
                    "INSERT INTO user_roles (user_id, role_id, entity_id) VALUES (?, ?, ?)",
                    [$userId, $roleId, null]
                );
            }
        }

        $this->setFlash('success', 'User created successfully');
        $this->redirect('/settings/users');
    }

    public function edit($id)
    {
        $user = $this->db->query("SELECT * FROM users WHERE id = ?", [$id])->fetch();

        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('/settings/users');
        }

        $roles = $this->db->query("SELECT * FROM roles ORDER BY name")->fetchAll();
        $userRoles = $this->db->query("SELECT role_id FROM user_roles WHERE user_id = ?", [$id])->fetchAll();
        $userRoleIds = array_map(function ($r) { return $r->role_id; }, $userRoles);
        $entities = $this->db->query("SELECT id, company_name FROM legal_entities WHERE is_active = 1 ORDER BY company_name")->fetchAll();

        $this->render('settings.user-form', [
            'user' => $user,
            'roles' => $roles,
            'userRoleIds' => $userRoleIds,
            'entities' => $entities,
        ]);
    }

    public function update($id)
    {
        $user = $this->db->query("SELECT * FROM users WHERE id = ?", [$id])->fetch();
        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('/settings/users');
        }

        $username = $this->getPost('username');
        $email = $this->getPost('email');
        $password = $this->getPost('password');
        $firstName = $this->getPost('first_name');
        $lastName = $this->getPost('last_name');
        $phone = $this->getPost('phone');
        $isActive = $this->getPost('is_active', 1);
        $roleIds = $this->getPost('roles', []);

        // Check existing
        $existing = $this->db->query(
            "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?",
            [$username, $email, $id]
        )->fetch();

        if ($existing) {
            $this->setFlash('error', 'Username or email already taken');
            $this->back();
        }

        $sql = "UPDATE users SET username = ?, email = ?, first_name = ?, last_name = ?, phone = ?, is_active = ?";
        $params = [$username, $email, $firstName, $lastName, $phone, $isActive];

        if ($password) {
            $sql .= ", password = ?";
            $params[] = Security::hash($password);
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        $this->db->query($sql, $params);

        // Update roles
        $this->db->query("DELETE FROM user_roles WHERE user_id = ?", [$id]);
        if (!empty($roleIds)) {
            foreach ($roleIds as $roleId) {
                $this->db->query(
                    "INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)",
                    [$id, $roleId]
                );
            }
        }

        $this->setFlash('success', 'User updated successfully');
        $this->redirect('/settings/users');
    }

    public function delete($id)
    {
        if ($id == 1) {
            $this->setFlash('error', 'Cannot delete the super admin');
            $this->back();
        }

        $this->db->query("DELETE FROM users WHERE id = ?", [$id]);
        $this->setFlash('success', 'User deleted successfully');
        $this->redirect('/settings/users');
    }

    public function roles($id)
    {
        $user = $this->db->query("SELECT * FROM users WHERE id = ?", [$id])->fetch();
        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('/settings/users');
        }

        $roles = $this->db->query("SELECT * FROM roles ORDER BY name")->fetchAll();
        $userRoles = $this->db->query("SELECT role_id, entity_id FROM user_roles WHERE user_id = ?", [$id])->fetchAll();
        $entities = $this->db->query("SELECT id, company_name FROM legal_entities WHERE is_active = 1 ORDER BY company_name")->fetchAll();

        $this->render('settings.user-roles', [
            'user' => $user,
            'roles' => $roles,
            'userRoles' => $userRoles,
            'entities' => $entities,
        ]);
    }

    public function updateRoles($id)
    {
        $roleIds = $this->getPost('roles', []);
        $entityIds = $this->getPost('entity_ids', []);

        $this->db->query("DELETE FROM user_roles WHERE user_id = ?", [$id]);

        foreach ($roleIds as $index => $roleId) {
            $entityId = $entityIds[$index] ?? null;
            $this->db->query(
                "INSERT INTO user_roles (user_id, role_id, entity_id) VALUES (?, ?, ?)",
                [$id, $roleId, $entityId ?: null]
            );
        }

        $this->setFlash('success', 'Roles updated successfully');
        $this->redirect('/settings/users');
    }
}
