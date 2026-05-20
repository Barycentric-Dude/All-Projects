<?php
namespace App\Controllers\Api;

use App\Core\Auth;
use App\Helpers\JwtHelper;

class AuthController extends ApiController
{
    public function login()
    {
        $input = $this->getJsonInput();
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';
        $entityId = $input['entity_id'] ?? null;

        if (empty($username) || empty($password)) {
            $this->error('Username and password are required', 400);
        }

        // Verify credentials using database directly (no session)
        $user = $this->db->query(
            "SELECT id, username, password, email, first_name, last_name, is_active FROM users WHERE username = ? LIMIT 1",
            [$username]
        )->fetch();

        if (!$user || !$user->is_active || !password_verify($password, $user->password)) {
            $this->error('Invalid credentials', 401);
        }

        $secret = getenv('JWT_SECRET') ?: 'zX9mP4kL7qR2vW8nB1jH5tY3cF6eA0dS';
        $expiry = (int)(getenv('JWT_EXPIRY') ?: 3600);

        $token = JwtHelper::encode([
            'user_id' => $user->id,
            'username' => $user->username,
            'entity_id' => $entityId,
            'exp' => time() + $expiry,
        ], $secret);

        $name = trim($user->first_name . ' ' . $user->last_name);
        $this->success([
            'token' => $token,
            'expires_in' => $expiry,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'display_name' => $name,
            ],
        ], 'Login successful');
    }

    public function me()
    {
        $userId = $_REQUEST['api_user_id'] ?? 0;
        $user = $this->db->query(
            "SELECT id, username, email, first_name, last_name, created_at FROM users WHERE id = ?",
            [$userId]
        )->fetch();

        if (!$user) {
            $this->error('User not found', 404);
        }

        $user->display_name = trim($user->first_name . ' ' . $user->last_name);

        // Get roles and permissions
        $roles = $this->db->query("
            SELECT r.name, r.slug FROM user_roles ur
            JOIN roles r ON ur.role_id = r.id
            WHERE ur.user_id = ?
        ", [$userId])->fetchAll();

        $this->success([
            'user' => $user,
            'roles' => $roles,
        ]);
    }
}
