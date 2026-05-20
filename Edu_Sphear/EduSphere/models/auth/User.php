<?php
require_once dirname(dirname(__DIR__)) . '/models/BaseModel.php';

class User extends BaseModel {
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = [
        'role_id', 'full_name', 'email', 'password', 'phone', 'avatar',
        'gender', 'date_of_birth', 'address', 'city', 'state', 'country', 'zipcode',
        'is_active', 'email_verified_at', 'last_login_at', 'remember_token',
        'password_reset_token', 'password_reset_expires'
    ];
    protected $guarded = ['id', 'created_at', 'updated_at', 'deleted_at'];

    public function authenticate($email, $password, $remember = false) {
        $user = $this->getOneBy('email', $email);
        if (!$user) return false;
        if (!Security::verifyPassword($password, $user->password)) return false;
        if (!$user->is_active) return false;
        $this->update($user->id, ['last_login_at' => date('Y-m-d H:i:s')]);
        Session::setUser($user);
        if ($remember) {
            $token = Security::generateToken();
            $this->update($user->id, ['remember_token' => Security::encrypt($token, APP_KEY ?? 'edusphere_secret')]);
            setcookie('remember_token', $token, time() + (REMEMBER_ME_DAYS * 86400), '/', '', false, true);
        }
        Audit::login($user->id, 'success');
        return true;
    }

    public function loginById($userId) {
        $user = $this->getById($userId);
        if (!$user || !$user->is_active) return false;
        $this->update($user->id, ['last_login_at' => date('Y-m-d H:i:s')]);
        Session::setUser($user);
        Audit::login($user->id, 'success');
        return true;
    }

    public function logout() {
        $userId = Session::userId();
        if ($userId) {
            Audit::logout($userId);
            $this->update($userId, ['remember_token' => null]);
        }
        setcookie('remember_token', '', time() - 3600, '/');
        Session::destroy();
    }

    public function register($data) {
        $data['password'] = Security::hashPassword($data['password']);
        $data['email_verified_at'] = null;
        $data['is_active'] = 0;
        $data['verification_token'] = Security::generateToken();
        return $this->create($data);
    }

    public function sendPasswordReset($email) {
        $user = $this->getOneBy('email', $email);
        if (!$user) return false;
        $token = Security::generateToken();
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $this->update($user->id, [
            'password_reset_token' => $token,
            'password_reset_expires' => $expires
        ]);
        $resetLink = APP_URL . '/reset-password?token=' . $token;
        $subject = 'Password Reset - ' . SITE_NAME;
        $body = "<h2>Password Reset Request</h2>
                <p>Click the link below to reset your password:</p>
                <p><a href='{$resetLink}'>Reset Password</a></p>
                <p>This link expires in 1 hour.</p>
                <p>If you did not request this, ignore this email.</p>";
        sendEmail($email, $subject, $body);
        Audit::log('password_reset_request', 'auth', $user->id, 'Password reset requested');
        return true;
    }

    public function resetPassword($token, $password) {
        $sql = "SELECT * FROM {$this->table} WHERE password_reset_token = ? AND password_reset_expires > NOW() AND deleted_at IS NULL";
        $user = $this->db->query($sql)->bind(1, $token)->single();
        if (!$user) return false;
        $this->update($user->id, [
            'password' => Security::hashPassword($password),
            'password_reset_token' => null,
            'password_reset_expires' => null
        ]);
        Audit::log('password_reset', 'auth', $user->id, 'Password was reset');
        return true;
    }

    public function verifyEmail($token) {
        $sql = "SELECT * FROM {$this->table} WHERE verification_token = ? AND deleted_at IS NULL";
        $user = $this->db->query($sql)->bind(1, $token)->single();
        if (!$user) return false;
        $this->update($user->id, [
            'email_verified_at' => date('Y-m-d H:i:s'),
            'is_active' => 1,
            'verification_token' => null
        ]);
        Audit::log('email_verified', 'auth', $user->id, 'Email verified');
        return true;
    }

    public function getByRole($roleId) {
        return $this->getBy('role_id', $roleId);
    }

    public function search($query, $limit = 20) {
        $sql = "SELECT * FROM {$this->table} WHERE (full_name LIKE ? OR email LIKE ? OR phone LIKE ?) AND deleted_at IS NULL LIMIT ?";
        $searchTerm = "%{$query}%";
        return $this->db->query($sql)
            ->bind(1, $searchTerm)
            ->bind(2, $searchTerm)
            ->bind(3, $searchTerm)
            ->bind(4, $limit, PDO::PARAM_INT)
            ->resultSet();
    }

    public function countByRole($roleId) {
        return $this->count('role_id = ?', [$roleId]);
    }

    public function countActive() {
        return $this->count('is_active = 1');
    }

    public function countNewToday() {
        return $this->count('DATE(created_at) = CURDATE()');
    }

    public function getWithRole($id) {
        $sql = "SELECT u.*, r.name as role_name, r.slug as role_slug 
                FROM {$this->table} u 
                LEFT JOIN roles r ON u.role_id = r.id 
                WHERE u.{$this->primaryKey} = ? AND u.deleted_at IS NULL";
        return $this->db->query($sql)->bind(1, $id)->single();
    }

    public function updateProfile($id, $data) {
        if (isset($data['password'])) {
            $data['password'] = Security::hashPassword($data['password']);
        }
        return $this->update($id, $data);
    }

    public function getPermissions($userId) {
        $sql = "SELECT p.slug FROM permissions p 
                JOIN role_permissions rp ON p.id = rp.permission_id 
                JOIN users u ON rp.role_id = u.role_id 
                WHERE u.id = ?";
        $results = $this->db->query($sql)->bind(1, $userId)->resultSet();
        return array_map(function($r) { return $r->slug; }, $results);
    }

    public function loadPermissionsIntoSession($userId) {
        $permissions = $this->getPermissions($userId);
        Session::set('user_permissions', $permissions);
        return $permissions;
    }
}
