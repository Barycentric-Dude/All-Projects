<?php
session_start();
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// If already installed, redirect
if (file_exists(__DIR__ . '/../config/database.php') && $step !== 4) {
    header('Location: ../admin/login');
    exit;
}

$errors = [];
$success = [];

function isWritable($path) {
    $fullPath = __DIR__ . '/../' . $path;
    return is_writable($fullPath) || @chmod($fullPath, 0755);
}

function getPhpExtensions() {
    return [
        'pdo' => extension_loaded('pdo'),
        'pdo_mysql' => extension_loaded('pdo_mysql'),
        'mysqli' => extension_loaded('mysqli'),
        'json' => extension_loaded('json'),
        'gd' => extension_loaded('gd'),
        'mbstring' => extension_loaded('mbstring'),
        'openssl' => extension_loaded('openssl'),
    ];
}

function getWritablePaths() {
    return [
        'config/' => isWritable('config/'),
        'storage/cache/' => isWritable('storage/cache/'),
        'public/uploads/' => isWritable('public/uploads/') || file_exists(__DIR__ . '/../public/uploads/') || @mkdir(__DIR__ . '/../public/uploads/', 0755, true),
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install - CMS Framework</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/install.css">
</head>
<body>
    <div class="install-wrapper">
        <div class="install-container">
            <div class="text-center mb-4">
                <div class="install-logo">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#4361ee" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="M2 17l10 5 10-5"/>
                        <path d="M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <h2 class="fw-bold mt-2">CMS Framework</h2>
                <p class="text-muted">Installation Wizard</p>
            </div>

            <div class="install-steps mb-4">
                <div class="step <?= $step >= 1 ? 'active' : '' ?> <?= $step > 1 ? 'completed' : '' ?>">
                    <div class="step-number">1</div>
                    <div class="step-label">Requirements</div>
                </div>
                <div class="step-connector <?= $step > 1 ? 'completed' : '' ?>"></div>
                <div class="step <?= $step >= 2 ? 'active' : '' ?> <?= $step > 2 ? 'completed' : '' ?>">
                    <div class="step-number">2</div>
                    <div class="step-label">Database</div>
                </div>
                <div class="step-connector <?= $step > 2 ? 'completed' : '' ?>"></div>
                <div class="step <?= $step >= 3 ? 'active' : '' ?> <?= $step > 3 ? 'completed' : '' ?>">
                    <div class="step-number">3</div>
                    <div class="step-label">Admin</div>
                </div>
                <div class="step-connector <?= $step > 3 ? 'completed' : '' ?>"></div>
                <div class="step <?= $step >= 4 ? 'active' : '' ?>">
                    <div class="step-number">4</div>
                    <div class="step-label">Complete</div>
                </div>
            </div>

            <div class="install-content">
                <?php if ($step === 1): ?>
                    <h4 class="mb-3">System Requirements</h4>
                    <?php
                    $extensions = getPhpExtensions();
                    $paths = getWritablePaths();
                    $phpVersion = PHP_VERSION;
                    $phpOk = version_compare($phpVersion, '8.0', '>=');
                    $allOk = $phpOk;

                    $allOk = $allOk;
                    foreach ($extensions as $loaded) { $allOk = $allOk && $loaded; }
                    foreach ($paths as $writable) { $allOk = $allOk && $writable; }
                    ?>
                    <div class="requirement-list">
                        <div class="requirement-item <?= $phpOk ? 'passed' : 'failed' ?>">
                            <span>PHP Version (>= 8.0)</span>
                            <span class="badge"><?= $phpVersion ?></span>
                        </div>
                        <?php foreach ($extensions as $ext => $loaded): ?>
                        <div class="requirement-item <?= $loaded ? 'passed' : 'failed' ?>">
                            <span>PHP Extension: <?= strtoupper($ext) ?></span>
                            <span class="badge"><?= $loaded ? 'Loaded' : 'Missing' ?></span>
                        </div>
                        <?php endforeach; ?>
                        <?php foreach ($paths as $path => $writable): ?>
                        <div class="requirement-item <?= $writable ? 'passed' : 'failed' ?>">
                            <span>Writable: <?= $path ?></span>
                            <span class="badge"><?= $writable ? 'Writable' : 'Not Writable' ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($allOk): ?>
                        <a href="?step=2" class="btn btn-primary w-100 mt-3">Continue to Database Setup</a>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100 mt-3" disabled>Please fix requirements above</button>
                    <?php endif; ?>
                <?php elseif ($step === 2): ?>
                    <h4 class="mb-3">Database Configuration</h4>
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $host = $_POST['host'] ?? 'database';
                        $port = $_POST['port'] ?? '3306';
                        $database = $_POST['database'] ?? 'cms_db';
                        $username = $_POST['username'] ?? 'root';
                        $password = $_POST['password'] ?? 'root';

                        try {
                            $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $username, $password, [
                                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                            ]);

                            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                            $pdo->exec("USE `{$database}`");

                            $schema = file_get_contents(__DIR__ . '/schema.sql');
                            $pdo->exec($schema);

                            $configContent = "<?php
return [
    'host'     => '{$host}',
    'port'     => {$port},
    'database' => '{$database}',
    'username' => '{$username}',
    'password' => '{$password}',
    'charset'  => 'utf8mb4',
];";
                            file_put_contents(__DIR__ . '/../config/database.php', $configContent);

                            $_SESSION['install_db_ok'] = true;
                            echo '<div class="alert alert-success">Database configured successfully!</div>';
                            echo '<a href="?step=3" class="btn btn-primary w-100 mt-3">Continue to Admin Setup</a>';
                        } catch (PDOException $e) {
                            $errors[] = 'Database Error: ' . $e->getMessage();
                        }
                    }
                    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($errors)):
                        foreach ($errors as $error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endforeach; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Database Host</label>
                                <input type="text" name="host" class="form-control" value="database" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Port</label>
                                <input type="number" name="port" class="form-control" value="3306" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Database Name</label>
                                <input type="text" name="database" class="form-control" value="cms_db" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" value="root" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" value="root">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Configure Database</button>
                        </form>
                    <?php endif; ?>
                <?php elseif ($step === 3): ?>
                    <h4 class="mb-3">Create Admin Account</h4>
                    <?php
                    if (!isset($_SESSION['install_db_ok']) || !$_SESSION['install_db_ok']) {
                        echo '<div class="alert alert-warning">Please complete database setup first.</div>';
                        echo '<a href="?step=2" class="btn btn-primary w-100 mt-3">Go to Database Setup</a>';
                    } else {
                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            $username = $_POST['username'] ?? 'admin';
                            $email = $_POST['email'] ?? '';
                            $password = $_POST['password'] ?? '';
                            $confirmPassword = $_POST['confirm_password'] ?? '';
                            $firstName = $_POST['first_name'] ?? '';
                            $lastName = $_POST['last_name'] ?? '';

                            if (strlen($password) < 6) {
                                $errors[] = 'Password must be at least 6 characters';
                            }
                            if ($password !== $confirmPassword) {
                                $errors[] = 'Passwords do not match';
                            }
                            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                $errors[] = 'Please enter a valid email';
                            }

                            if (empty($errors)) {
                                try {
                                    require_once __DIR__ . '/../core/Database.php';
                                    require_once __DIR__ . '/../core/Security.php';
                                    $db = Database::getInstance();

                                    $superAdminRole = $db->fetch("SELECT id FROM roles WHERE slug = 'super-admin'");

                                    $db->insert('users', [
                                        'username' => $username,
                                        'email' => $email,
                                        'password' => Security::hashPassword($password),
                                        'role_id' => $superAdminRole['id'],
                                        'first_name' => $firstName,
                                        'last_name' => $lastName,
                                        'status' => 1,
                                    ]);

                                    $_SESSION['install_admin_created'] = true;
                                    echo '<div class="alert alert-success">Admin account created successfully!</div>';
                                    echo '<a href="?step=4" class="btn btn-primary w-100 mt-3">Complete Installation</a>';
                                } catch (Exception $e) {
                                    $errors[] = 'Error: ' . $e->getMessage();
                                }
                            }
                        }
                        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($errors)):
                            foreach ($errors as $error): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                            <form method="post">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">First Name</label>
                                        <input type="text" name="first_name" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" name="last_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" value="admin" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" minlength="6" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Create Admin Account</button>
                            </form>
                        <?php endif;
                    } ?>
                <?php elseif ($step === 4): ?>
                    <h4 class="mb-3">Installation Complete</h4>
                    <div class="text-center py-4">
                        <div class="complete-icon mb-3">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#28a745" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                        </div>
                        <h5 class="fw-bold text-success">CMS Framework Installed Successfully!</h5>
                        <p class="text-muted">You can now login to the admin panel.</p>
                        <div class="mt-4">
                            <a href="../admin/login" class="btn btn-primary btn-lg">Go to Login</a>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">
                                <strong>Important:</strong> For security, you may want to delete the <code>install/</code> directory after installation.
                            </small>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
