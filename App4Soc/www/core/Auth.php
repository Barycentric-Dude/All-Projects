<?php
class Auth {
    public static function login($username, $password) {
        $db = Database::getInstance();
        $user = $db->fetch(
            "SELECT u.*, r.role_name, r.role_slug FROM users u 
             JOIN roles r ON u.role_id = r.id 
             WHERE u.username = :username AND u.is_active = 1",
            ['username' => $username]
        );

        if ($user && password_verify($password, $user['password'])) {
            Session::set('user_id', $user['id']);
            Session::set('society_id', $user['society_id']);
            Session::set('role_id', $user['role_id']);
            Session::set('role_name', $user['role_name']);
            Session::set('role_slug', $user['role_slug']);
            Session::set('full_name', $user['full_name']);
            Session::set('username', $user['username']);
            Session::set('is_logged_in', true);

            $db->query("UPDATE users SET last_login = NOW() WHERE id = :id", ['id' => $user['id']]);

            self::logActivity('login', 'auth', $user['id'], 'User logged in');
            return true;
        }
        return false;
    }

    public static function logout() {
        if (self::isLoggedIn()) {
            self::logActivity('logout', 'auth', self::userId(), 'User logged out');
        }
        Session::destroy();
    }

    public static function isLoggedIn() {
        return Session::get('is_logged_in', false);
    }

    public static function userId() {
        return Session::get('user_id');
    }

    public static function societyId() {
        return Session::get('society_id');
    }

    public static function roleId() {
        return Session::get('role_id');
    }

    public static function roleName() {
        return Session::get('role_name');
    }

    public static function roleSlug() {
        return Session::get('role_slug');
    }

    public static function fullName() {
        return Session::get('full_name');
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            Session::setFlash('error', 'Please login to continue');
            header('Location: ' . APP_URL . '/auth/login');
            exit;
        }
    }

    public static function requireRole($roles) {
        self::requireLogin();
        if (!in_array(self::roleSlug(), (array)$roles)) {
            Session::setFlash('error', 'You do not have permission to access this page');
            header('Location: ' . APP_URL . '/dashboard');
            exit;
        }
    }

    public static function checkRole($roles) {
        return in_array(self::roleSlug(), (array)$roles);
    }

    public static function hasPermission($permission) {
        $permissions = [
            'super_admin' => ['*'],
            'chairman' => ['view_reports', 'approve_requests', 'view_accounts', 'approve_notices', 'approve_expenses'],
            'secretary' => ['manage_flats', 'manage_owners', 'generate_bills', 'manage_expenses', 'manage_staff', 'manage_complaints', 'send_notices'],
            'treasurer' => ['manage_accounts', 'manage_receipts', 'reconciliation', 'financial_reports', 'ledger_management'],
            'flat_owner' => ['view_bills', 'pay_dues', 'view_notices', 'raise_complaints', 'apply_tenant', 'download_receipts'],
            'tenant' => ['view_notices', 'raise_complaints', 'view_occupancy'],
            'security' => ['visitor_entry', 'parcel_entry', 'vehicle_entry', 'emergency_logs'],
        ];

        $role = self::roleSlug();
        if (isset($permissions[$role])) {
            return in_array('*', $permissions[$role]) || in_array($permission, $permissions[$role]);
        }
        return false;
    }

    public static function generateCSRFToken() {
        $token = bin2hex(random_bytes(32));
        Session::set('csrf_token', $token);
        return $token;
    }

    public static function verifyCSRFToken($token) {
        $stored = Session::get('csrf_token');
        return $stored && hash_equals($stored, $token);
    }

    public static function logActivity($action, $module, $referenceId = null, $description = '') {
        $db = Database::getInstance();
        $db->insert('audit_logs', [
            'society_id' => self::societyId(),
            'user_id' => self::userId(),
            'action' => $action,
            'module' => $module,
            'reference_id' => $referenceId,
            'description' => $description,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
        ]);
    }
}
