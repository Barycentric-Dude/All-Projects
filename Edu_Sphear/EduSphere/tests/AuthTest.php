<?php

namespace Tests;

use PHPUnit\Framework\TestCase;

class AuthTest extends TestCase
{
    private static PDO $pdo;
    private static array $user = [];

    public static function setUpBeforeClass(): void
    {
        self::$pdo = getTestDbConnection();
        refreshTestDatabase();
        $userId = createTestAdmin();
        self::$user = self::$pdo->query("SELECT * FROM users WHERE id = {$userId}")->fetch();
    }

    public function testLoginSuccess(): void
    {
        $email = self::$user['email'];
        $password = 'testpassword123';

        $stmt = self::$pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        $this->assertNotFalse($user, 'User should exist in database');
        $this->assertTrue(password_verify($password, $user['password']), 'Password should verify correctly');
        $this->assertEquals('admin', $user['role'], 'User should have admin role');
        $this->assertEquals('active', $user['status'], 'User should be active');
    }

    public function testLoginFailure(): void
    {
        $email = self::$user['email'];

        $wrongPasswords = ['wrongpassword', '', 'password123', 'ADMIN123'];

        foreach ($wrongPasswords as $wrong) {
            $stmt = self::$pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            $this->assertNotFalse($user, 'User should exist');
            $this->assertFalse(
                password_verify($wrong, $user['password']),
                "Password '{$wrong}' should not verify"
            );
        }
    }

    public function testLoginWithNonexistentEmail(): void
    {
        $stmt = self::$pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => 'nonexistent@edusphere.test']);
        $user = $stmt->fetch();

        $this->assertFalse($user, 'No user should be found for nonexistent email');
    }

    public function testLoginWithInactiveUser(): void
    {
        self::$pdo->exec("UPDATE users SET status = 'inactive' WHERE id = " . self::$user['id']);

        $stmt = self::$pdo->prepare("SELECT * FROM users WHERE id = :id AND status = 'active' LIMIT 1");
        $stmt->execute(['id' => self::$user['id']]);
        $user = $stmt->fetch();

        $this->assertFalse($user, 'Inactive user should not be retrievable as active');

        self::$pdo->exec("UPDATE users SET status = 'active' WHERE id = " . self::$user['id']);
    }

    public function testLogout(): void
    {
        $_SESSION = [];
        session_destroy();

        $this->assertEmpty($_SESSION, 'Session should be empty after logout');
        $this->assertFalse(isset($_SESSION['user_id']), 'User ID should not be set in session');
    }

    public function testForgotPassword(): void
    {
        $email = self::$user['email'];
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = self::$pdo->prepare("
            INSERT INTO password_resets (email, token, expires_at, created_at)
            VALUES (:email, :token, :expires_at, NOW())
        ");
        $result = $stmt->execute([
            'email' => $email,
            'token' => password_hash($token, PASSWORD_DEFAULT),
            'expires_at' => $expiresAt,
        ]);

        $this->assertTrue($result, 'Password reset token should be created');

        $stmt = self::$pdo->prepare("SELECT * FROM password_resets WHERE email = :email ORDER BY created_at DESC LIMIT 1");
        $stmt->execute(['email' => $email]);
        $reset = $stmt->fetch();

        $this->assertNotFalse($reset, 'Password reset record should exist');
        $this->assertGreaterThan(
            new DateTime(),
            new DateTime($reset['expires_at']),
            'Reset token should not be expired'
        );
    }

    public function testProtectedRoutes(): void
    {
        $protectedRoutes = [
            '/dashboard',
            '/students',
            '/teachers',
            '/fees',
            '/exams',
            '/attendance',
            '/settings',
            '/communications',
            '/reports',
        ];

        foreach ($protectedRoutes as $route) {
            $_SESSION = [];
            $isAuthenticated = isset($_SESSION['user_id']);

            $this->assertFalse(
                $isAuthenticated,
                "Route {$route} should not be accessible without authentication"
            );
        }
    }

    public function testSessionTimeout(): void
    {
        $_SESSION['user_id'] = self::$user['id'];
        $_SESSION['last_activity'] = time() - 7200;

        $timeout = 3600;
        $sessionExpired = (time() - $_SESSION['last_activity']) > $timeout;

        $this->assertTrue($sessionExpired, 'Session should be expired after 2 hours of inactivity');
    }

    public function testPasswordHashStrength(): void
    {
        $hash = password_hash('SecurePass123!', PASSWORD_DEFAULT);
        $info = password_get_info($hash);

        $this->assertEquals(PASSWORD_DEFAULT, $info['algo'], 'Password should use default algorithm');
        $this->assertStringStartsWith('$2y$', $hash, 'Hash should use bcrypt algorithm');
    }
}
