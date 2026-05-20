<?php

define('TEST_ENV', true);

require_once dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$_ENV['DB_HOST'] = $_ENV['TEST_DB_HOST'] ?? 'localhost';
$_ENV['DB_PORT'] = $_ENV['TEST_DB_PORT'] ?? '3306';
$_ENV['DB_NAME'] = $_ENV['TEST_DB_NAME'] ?? 'edusphere_test';
$_ENV['DB_USER'] = $_ENV['TEST_DB_USER'] ?? 'root';
$_ENV['DB_PASS'] = $_ENV['TEST_DB_PASS'] ?? '';
$_ENV['DB_CHARSET'] = 'utf8mb4';

$_ENV['APP_ENV'] = 'testing';
$_ENV['APP_DEBUG'] = 'true';

if (!function_exists('createTestApplication')) {
    function createTestApplication(): void
    {
        $app = new stdClass();
        $app->db = null;
        $GLOBALS['test_app'] = $app;
    }
}

if (!function_exists('getTestDbConnection')) {
    function getTestDbConnection(): PDO
    {
        static $pdo = null;

        if ($pdo === null) {
            $host = $_ENV['DB_HOST'];
            $port = $_ENV['DB_PORT'];
            $name = $_ENV['DB_NAME'];
            $user = $_ENV['DB_USER'];
            $pass = $_ENV['DB_PASS'];
            $charset = $_ENV['DB_CHARSET'];

            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return $pdo;
    }
}

if (!function_exists('refreshTestDatabase')) {
    function refreshTestDatabase(): void
    {
        $pdo = getTestDbConnection();
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');

        $stmt = $pdo->query('SHOW TABLES');
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $pdo->exec("DROP TABLE IF EXISTS `{$table}`");
        }

        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

        $schema = dirname(__DIR__) . '/database/schema.sql';
        if (file_exists($schema)) {
            $sql = file_get_contents($schema);
            $pdo->exec($sql);
        }
    }
}

if (!function_exists('createTestAdmin')) {
    function createTestAdmin(): int
    {
        $pdo = getTestDbConnection();

        $passwordHash = password_hash('testpassword123', PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role, status, created_at, updated_at)
            VALUES (:name, :email, :password, :role, :status, NOW(), NOW())
        ");
        $stmt->execute([
            'name' => 'Test Admin',
            'email' => 'testadmin@edusphere.test',
            'password' => $passwordHash,
            'role' => 'admin',
            'status' => 'active',
        ]);

        return (int) $pdo->lastInsertId();
    }
}

if (!function_exists('createTestStudent')) {
    function createTestStudent(array $data = []): int
    {
        $pdo = getTestDbConnection();

        $defaults = [
            'roll_number' => 'TST-' . date('Y') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT),
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'teststudent_' . uniqid() . '@edusphere.test',
            'phone' => '9876543210',
            'gender' => 'male',
            'status' => 'active',
        ];

        $data = array_merge($defaults, $data);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $stmt = $pdo->prepare("INSERT INTO students ({$columns}) VALUES ({$placeholders})");
        $stmt->execute($data);

        return (int) $pdo->lastInsertId();
    }
}

if (!function_exists->createTestClass)) {
    function createTestClass(array $data = []): int
    {
        $pdo = getTestDbConnection();

        $defaults = [
            'name' => 'Test Class',
            'section' => 'A',
            'academic_year' => date('Y') . '-' . (date('Y') + 1),
            'status' => 'active',
        ];

        $data = array_merge($defaults, $data);
        // ... would continue similarly
        return 0;
    }
}

createTestApplication();
