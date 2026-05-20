<?php
session_start();

if (file_exists(__DIR__ . '/../config/installed.lock')) {
    header('Location: ../login');
    exit;
}

$step = isset($_GET['step']) ? intval($_GET['step']) : 1;
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($step) {
        case 1:
            $_SESSION['install'] = [
                'db_host' => $_POST['db_host'] ?? 'localhost',
                'db_port' => $_POST['db_port'] ?? '3306',
                'db_name' => $_POST['db_name'] ?? 'edusphere_db',
                'db_user' => $_POST['db_user'] ?? 'root',
                'db_pass' => $_POST['db_pass'] ?? '',
                'site_name' => $_POST['site_name'] ?? 'EduSphere ERP',
                'site_tagline' => $_POST['site_tagline'] ?? 'Enterprise School & College Management System',
                'admin_email' => $_POST['admin_email'] ?? 'admin@edusphere.com',
                'admin_password' => $_POST['admin_password'] ?? '',
                'admin_name' => $_POST['admin_name'] ?? 'Super Admin',
                'timezone' => $_POST['timezone'] ?? 'America/New_York',
                'currency' => $_POST['currency'] ?? 'USD',
            ];
            header('Location: ?step=2');
            exit;
        case 2:
            $install = $_SESSION['install'];
            try {
                $dsn = "mysql:host={$install['db_host']};port={$install['db_port']}";
                $pdo = new PDO($dsn, $install['db_user'], $install['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$install['db_name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $pdo->exec("USE `{$install['db_name']}`");
                $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
                $schema = preg_replace('/^CREATE DATABASE.*?;\s*/im', '', $schema);
                $schema = preg_replace('/^USE.*?;\s*/im', '', $schema);
                $statements = explode(';', $schema);
                foreach ($statements as $statement) {
                    $statement = trim($statement);
                    if (!empty($statement)) {
                        $pdo->exec($statement);
                    }
                }
                $config = <<<PHP
<?php
define('DB_HOST', '{$install['db_host']}');
define('DB_PORT', '{$install['db_port']}');
define('DB_NAME', '{$install['db_name']}');
define('DB_USER', '{$install['db_user']}');
define('DB_PASS', '{$install['db_pass']}');
define('DB_CHARSET', 'utf8mb4');
define('DB_DRIVER', 'mysql');
PHP;
                file_put_contents(__DIR__ . '/../config/database.php', $config);
                $_SESSION['install']['db_created'] = true;
                header('Location: ?step=3');
                exit;
            } catch (PDOException $e) {
                $errors[] = 'Database Error: ' . $e->getMessage();
            }
            break;
        case 3:
            $install = $_SESSION['install'];
            try {
                $dsn = "mysql:host={$install['db_host']};port={$install['db_port']};dbname={$install['db_name']}";
                $pdo = new PDO($dsn, $install['db_user'], $install['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                $passwordHash = password_hash($install['admin_password'], PASSWORD_BCRYPT, ['cost' => 12]);
                $pdo->prepare("INSERT INTO roles (id, name, slug, description, is_system) VALUES
                    (1, 'Super Admin', 'super-admin', 'Full system access', 1),
                    (2, 'Admin', 'admin', 'Administrative access', 1),
                    (3, 'Teacher', 'teacher', 'Teacher access', 1),
                    (4, 'Coordinator', 'coordinator', 'Coordinator access', 1),
                    (5, 'Student', 'student', 'Student access', 1),
                    (6, 'Staff', 'staff', 'Staff access', 1),
                    (7, 'Parent', 'parent', 'Parent access', 1)
                ")->execute();
                $pdo->prepare("INSERT INTO users (role_id, full_name, email, password, is_active, email_verified_at) VALUES (1, ?, ?, ?, 1, NOW())")
                    ->execute([$install['admin_name'], $install['admin_email'], $passwordHash]);
                $perms = [
                    ['Dashboard Access', 'dashboard.access', 'core'],
                    ['User Management', 'users.manage', 'core'],
                    ['Settings Access', 'settings.access', 'core'],
                    ['Student Management', 'students.manage', 'students'],
                    ['Student View', 'students.view', 'students'],
                    ['Student Create', 'students.create', 'students'],
                    ['Student Edit', 'students.edit', 'students'],
                    ['Student Delete', 'students.delete', 'students'],
                    ['Teacher Management', 'teachers.manage', 'teachers'],
                    ['Attendance Management', 'attendance.manage', 'attendance'],
                    ['Fee Management', 'fees.manage', 'fees'],
                    ['Exam Management', 'exams.manage', 'exams'],
                    ['CMS Management', 'cms.manage', 'cms'],
                    ['Report Access', 'reports.access', 'reports'],
                ];
                foreach ($perms as $p) {
                    $pdo->prepare("INSERT INTO permissions (name, slug, module) VALUES (?, ?, ?)")->execute($p);
                }
                $pdo->exec("INSERT INTO role_permissions (role_id, permission_id) SELECT 1, id FROM permissions");
                $pdo->prepare("INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
                    ('site_name', ?, 'general'),
                    ('site_tagline', ?, 'general'),
                    ('timezone', ?, 'general'),
                    ('currency', ?, 'general'),
                    ('currency_symbol', '$', 'general'),
                    ('app_version', '1.0.0', 'general'),
                    ('academic_year', '2025-2026', 'academic'),
                    ('install_date', NOW(), 'system')
                ")->execute([$install['site_name'], $install['site_tagline'], $install['timezone'], $install['currency']]);
                $academicYear = date('Y') . '-' . (date('Y') + 1);
                $pdo->prepare("INSERT INTO academic_years (name, start_date, end_date, is_current) VALUES (?, ?, ?, 1)")
                    ->execute([$academicYear, date('Y') . '-06-01', (date('Y') + 1) . '-05-31']);
                file_put_contents(__DIR__ . '/../config/installed.lock', date('Y-m-d H:i:s'));
                $success = true;
                $_SESSION['install']['completed'] = true;
                header('Location: ?step=4');
                exit;
            } catch (PDOException $e) {
                $errors[] = 'Setup Error: ' . $e->getMessage();
            }
            break;
    }
}

$maxStep = 4;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install - EduSphere ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body{background:linear-gradient(135deg,#667eea,#764ba2);min-height:100vh;font-family:'Segoe UI',sans-serif;padding:2rem}
        .install-container{max-width:700px;margin:0 auto}
        .card{border:none;border-radius:1rem;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,0.15)}
        .card-header{background:#fff;padding:2rem;border-bottom:1px solid #eef}
        .card-body{padding:2rem}
        .step-indicators{display:flex;justify-content:center;gap:0.5rem;margin-bottom:1.5rem}
        .step-indicator{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:600;background:#e9ecef;color:#6c757d;font-size:0.9rem}
        .step-indicator.active{background:#667eea;color:#fff}
        .step-indicator.completed{background:#1cc88a;color:#fff}
        .install-title{font-size:1.5rem;font-weight:700;color:#333;margin-bottom:0.5rem}
        .form-label{font-weight:500;font-size:0.9rem}
        .btn-primary{background:linear-gradient(135deg,#667eea,#764ba2);border:none;padding:0.6rem 1.5rem;font-weight:600}
        .btn-primary:hover{background:linear-gradient(135deg,#5a6fd6,#6a4192)}
        .requirement-check{padding:0.5rem 0}
        .requirement-check .fa-check-circle{color:#1cc88a}
        .requirement-check .fa-times-circle{color:#e74a3b}
        .requirement-check .fa-exclamation-circle{color:#f6c23e}
    </style>
</head>
<body>
    <div class="install-container">
        <div class="text-center mb-4">
            <i class="fas fa-graduation-cap fa-3x text-white"></i>
            <h1 class="text-white fw-bold mt-2">EduSphere ERP Installation</h1>
            <p class="text-white-50">Enterprise School & College Management System</p>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="step-indicators">
                    <?php for ($i = 1; $i < $maxStep; $i++): ?>
                    <div class="step-indicator <?= $step > $i ? 'completed' : ($step == $i ? 'active' : '') ?>">
                        <?php if ($step > $i): ?><i class="fas fa-check"></i><?php else: ?><?= $i ?><?php endif; ?>
                    </div>
                    <?php if ($i < $maxStep - 1): ?><div class="align-self-center flex-grow-1" style="height:2px;background:#e9ecef;min-width:40px"></div><?php endif; ?>
                    <?php endfor; ?>
                </div>
                <h3 class="install-title text-center">
                    <?php if ($step == 1): ?>Welcome & Configuration<?php elseif ($step == 2): ?>Database Setup<?php elseif ($step == 3): ?>Admin Setup<?php else: ?>Complete!<?php endif; ?>
                </h3>
                <p class="text-center text-muted mb-0">
                    <?php if ($step == 1): ?>Enter your institution and database details<?php elseif ($step == 2): ?>Creating database and importing schema<?php elseif ($step == 3): ?>Create the super admin account<?php else: ?>Installation complete!<?php endif; ?>
                </p>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
                </div>
                <?php endif; ?>
                <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?= $step == 3 ? 'Installation completed successfully!' : 'Database setup completed!' ?></div>
                <?php endif; ?>
                <?php if ($step == 1): ?>
                <form method="POST" action="?step=1">
                    <h5 class="fw-bold mb-3"><i class="fas fa-database me-2"></i>Database Configuration</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Database Host</label>
                            <input type="text" class="form-control" name="db_host" value="localhost" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Port</label>
                            <input type="text" class="form-control" name="db_port" value="3306" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Database Name</label>
                            <input type="text" class="form-control" name="db_name" value="edusphere_db" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="db_user" value="root" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="db_pass" placeholder="Leave blank if no password">
                        </div>
                    </div>
                    <h5 class="fw-bold mb-3"><i class="fas fa-school me-2"></i>Institution Details</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Institution Name</label>
                            <input type="text" class="form-control" name="site_name" value="EduSphere ERP" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tagline</label>
                            <input type="text" class="form-control" name="site_tagline" value="Enterprise School & College Management System">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">TimeZone</label>
                            <select class="form-select" name="timezone">
                                <option value="America/New_York">America/New_York</option>
                                <option value="America/Chicago">America/Chicago</option>
                                <option value="America/Denver">America/Denver</option>
                                <option value="America/Los_Angeles">America/Los_Angeles</option>
                                <option value="Europe/London">Europe/London</option>
                                <option value="Asia/Dubai">Asia/Dubai</option>
                                <option value="Asia/Kolkata">Asia/Kolkata</option>
                                <option value="Asia/Singapore">Asia/Singapore</option>
                                <option value="Australia/Sydney">Australia/Sydney</option>
                                <option value="UTC">UTC</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Currency</label>
                            <select class="form-select" name="currency">
                                <option value="USD">USD - US Dollar</option>
                                <option value="EUR">EUR - Euro</option>
                                <option value="GBP">GBP - British Pound</option>
                                <option value="INR">INR - Indian Rupee</option>
                                <option value="AED">AED - Dirham</option>
                                <option value="SGD">SGD - Singapore Dollar</option>
                                <option value="AUD">AUD - Australian Dollar</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Admin Name</label>
                            <input type="text" class="form-control" name="admin_name" value="Super Admin" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Admin Email</label>
                            <input type="email" class="form-control" name="admin_email" value="admin@edusphere.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Admin Password (min 8 chars)</label>
                            <input type="password" class="form-control" name="admin_password" required minlength="8">
                        </div>
                    </div>
                    <div class="d-grid"><button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-arrow-right me-2"></i>Next - Setup Database</button></div>
                </form>
                <?php elseif ($step == 2): ?>
                <p class="text-muted mb-4">The installer will create the database and import the complete schema with all tables.</p>
                <ul class="list-unstyled">
                    <li class="requirement-check"><i class="fas fa-check-circle me-2"></i> MySQL Server</li>
                    <li class="requirement-check"><i class="fas fa-check-circle me-2"></i> PDO Extension</li>
                    <li class="requirement-check"><i class="fas fa-check-circle me-2"></i> PHP 8.0+</li>
                </ul>
                <form method="POST" action="?step=2">
                    <div class="d-grid"><button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-database me-2"></i>Install Database</button></div>
                </form>
                <?php elseif ($step == 3): ?>
                <form method="POST" action="?step=3">
                    <p class="text-muted mb-4">The installer will create admin account, permissions, and initial settings.</p>
                    <div class="d-grid"><button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-check-circle me-2"></i>Complete Installation</button></div>
                </form>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-check-circle text-success fa-4x mb-3"></i>
                    <h4 class="fw-bold">Installation Complete!</h4>
                    <p class="text-muted">EduSphere ERP has been successfully installed.</p>
                    <div class="alert alert-info">
                        <strong>Admin Login:</strong> <?= $_SESSION['install']['admin_email'] ?? 'admin@edusphere.com' ?><br>
                        <strong>Password:</strong> (the password you entered)
                    </div>
                    <a href="../login" class="btn btn-primary btn-lg mt-2"><i class="fas fa-sign-in-alt me-2"></i>Login to Admin Panel</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="text-center mt-3">
            <?php if ($step > 1 && $step < $maxStep): ?>
            <a href="?step=<?= $step - 1 ?>" class="text-white-50 text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>Previous Step</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
