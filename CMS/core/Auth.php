<?php
class Auth
{
    public static function attempt(string $email, string $password): string|bool
    {
        $db = Database::getInstance();
        $user = $db->fetch(
            "SELECT u.*, r.slug as role_slug, r.name as role_name
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id
             WHERE u.email = ? OR u.username = ?",
            [$email, $email]
        );

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        if (!$user['status']) {
            return 'inactive';
        }

        Session::set('user_id', (int)$user['id']);
        Session::set('username', $user['username']);
        Session::set('user_email', $user['email']);
        Session::set('user_name', $user['first_name'] ? $user['first_name'] . ' ' . $user['last_name'] : $user['username']);
        Session::set('user_avatar', $user['avatar']);
        Session::set('role_slug', $user['role_slug']);
        Session::set('role_name', $user['role_name']);
        Session::set('logged_in', true);

        $db->query("UPDATE users SET last_login = NOW() WHERE id = ?", [$user['id']]);

        $token = bin2hex(random_bytes(32));
        $db->insert('sessions', [
            'user_id' => $user['id'],
            'token' => $token,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'expires_at' => date('Y-m-d H:i:s', time() + 86400 * 7)
        ]);
        Session::set('session_token', $token);

        return true;
    }

    public static function check(): bool
    {
        return Session::get('logged_in') === true;
    }

    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    public static function user(): ?array
    {
        if (!self::check()) return null;
        $db = Database::getInstance();
        return $db->fetch(
            "SELECT u.*, r.name as role_name, r.slug as role_slug
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id
             WHERE u.id = ?",
            [Session::get('user_id')]
        );
    }

    public static function logout(): void
    {
        $token = Session::get('session_token');
        if ($token) {
            try {
                $db = Database::getInstance();
                $db->delete('sessions', 'token = ?', [$token]);
            } catch (\Exception $e) {
            }
        }
        Session::destroy();
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Please login to continue');
            header('Location: ' . BASE_URL . 'admin/login');
            exit;
        }
    }

    public static function hasRole(string $role): bool
    {
        return Session::get('role_slug') === $role;
    }

    public static function hasAnyRole(array $roles): bool
    {
        return in_array(Session::get('role_slug'), $roles);
    }

    public static function hasPermission(string $module, string $action): bool
    {
        if (Session::get('role_slug') === 'super-admin') return true;
        $db = Database::getInstance();
        $perm = $db->fetch(
            "SELECT id FROM permissions WHERE role_id = ? AND module = ? AND action = ?",
            [Session::get('user_id'), $module, $action]
        );
        return $perm !== null;
    }
}
