<?php
// ============================================================
// TRY ERP - Authentication Handler
// ============================================================

namespace App\Core;

class Auth
{
    private static $instance = null;
    private $user = null;
    private $permissions = [];
    private $currentEntityId = null;

    private function __construct()
    {
        $db = \App::getInstance()->getDatabase();
        $this->loadUser();
        $this->loadCurrentEntity();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function loadUser()
    {
        if (isset($_SESSION['user_id'])) {
            $db = \App::getInstance()->getDatabase();
            $this->user = $db->query(
                "SELECT u.* FROM users u WHERE u.id = ? AND u.is_active = 1",
                [$_SESSION['user_id']]
            )->fetch();

            if ($this->user) {
                $this->loadPermissions();
            } else {
                $this->logout();
            }
        }
    }

    private function loadCurrentEntity()
    {
        $this->currentEntityId = $_SESSION['current_entity_id'] ?? null;
    }

    private function loadPermissions()
    {
        if (!$this->user) return;

        $db = \App::getInstance()->getDatabase();
        $perms = $db->query("
            SELECT DISTINCT p.slug
            FROM permissions p
            JOIN role_permissions rp ON p.id = rp.permission_id
            JOIN user_roles ur ON rp.role_id = ur.role_id
            WHERE ur.user_id = ?
        ", [$this->user->id])->fetchAll();

        $this->permissions = array_map(function ($p) {
            return $p->slug;
        }, $perms);
    }

    public function attempt($username, $password)
    {
        $db = \App::getInstance()->getDatabase();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        $user = $db->query(
            "SELECT * FROM users WHERE (username = ? OR email = ?) AND is_active = 1 LIMIT 1",
            [$username, $username]
        )->fetch();

        if ($user && Security::verify($password, $user->password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;

            // Update last login
            $db->query(
                "UPDATE users SET last_login_at = NOW(), last_login_ip = ? WHERE id = ?",
                [$ip, $user->id]
            );

            // Log audit
            $db->query(
                "INSERT INTO login_audit (user_id, username, ip_address, user_agent, action) VALUES (?, ?, ?, ?, 'LOGIN_SUCCESS')",
                [$user->id, $user->username, $ip, $_SERVER['HTTP_USER_AGENT'] ?? '']
            );

            $this->user = $user;
            $this->loadPermissions();

            return true;
        }

        // Log failed attempt
        $db->query(
            "INSERT INTO login_audit (username, ip_address, user_agent, action, failure_reason) VALUES (?, ?, ?, 'LOGIN_FAILED', 'Invalid credentials')",
            [$username, $ip, $_SERVER['HTTP_USER_AGENT'] ?? '']
        );

        return false;
    }

    public function login($user)
    {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
        $this->user = $user;
        $this->loadPermissions();
    }

    public function logout()
    {
        $db = \App::getInstance()->getDatabase();
        if ($this->user) {
            $db->query(
                "INSERT INTO login_audit (user_id, username, ip_address, user_agent, action) VALUES (?, ?, ?, ?, 'LOGOUT')",
                [$this->user->id, $this->user->username, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']
            );
        }
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['current_entity_id']);
        $this->user = null;
        $this->permissions = [];
        session_destroy();
    }

    public function check()
    {
        return $this->user !== null;
    }

    public function user()
    {
        return $this->user;
    }

    public function id()
    {
        return $this->user ? $this->user->id : null;
    }

    public function isAdmin()
    {
        return $this->user && $this->user->is_admin == 1;
    }

    public function hasPermission($slug)
    {
        if ($this->isAdmin()) return true;
        return in_array($slug, $this->permissions);
    }

    public function hasAnyPermission($slugs)
    {
        if ($this->isAdmin()) return true;
        foreach ($slugs as $slug) {
            if (in_array($slug, $this->permissions)) return true;
        }
        return false;
    }

    public function getPermissions()
    {
        return $this->permissions;
    }

    public function setCurrentEntity($entityId)
    {
        $_SESSION['current_entity_id'] = $entityId;
        $this->currentEntityId = $entityId;
    }

    public function getCurrentEntityId()
    {
        return $this->currentEntityId;
    }

    public function getCurrentEntity()
    {
        if (!$this->currentEntityId) return null;
        $db = \App::getInstance()->getDatabase();
        return $db->query("SELECT * FROM legal_entities WHERE id = ?", [$this->currentEntityId])->fetch();
    }

    public function hasRole($slug)
    {
        $db = \App::getInstance()->getDatabase();
        $role = $db->query("
            SELECT r.id FROM roles r
            JOIN user_roles ur ON r.id = ur.role_id
            WHERE ur.user_id = ? AND r.slug = ?
        ", [$this->user->id, $slug])->fetch();
        return $role !== false;
    }

    public function getUserRoles()
    {
        if (!$this->user) return [];
        $db = \App::getInstance()->getDatabase();
        return $db->query("
            SELECT r.* FROM roles r
            JOIN user_roles ur ON r.id = ur.role_id
            WHERE ur.user_id = ?
        ", [$this->user->id])->fetchAll();
    }
}
