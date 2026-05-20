<?php

require_once dirname(__DIR__) . '/config/database.php';

session_start();

$installedLock = dirname(__DIR__) . '/storage/installed.lock';

if (!file_exists($installedLock)) {
    file_put_contents($installedLock, date('Y-m-d H:i:s') . ' - EduSphere ERP installed' . PHP_EOL, LOCK_EX);
}

$adminEmail = $_SESSION['admin_email'] ?? 'admin@edusphere.local';
$adminPassword = $_SESSION['admin_password'] ?? 'admin123';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Complete - EduSphere ERP</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { max-width: 520px; width: 100%; padding: 20px; }
        .card { background: #fff; border-radius: 12px; padding: 40px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); text-align: center; }
        .icon { width: 72px; height: 72px; background: #22c55e; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .icon svg { fill: #fff; width: 36px; height: 36px; }
        h1 { font-size: 24px; color: #1a1a2e; margin-bottom: 8px; }
        p { color: #64748b; line-height: 1.6; margin-bottom: 24px; }
        .credentials { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; text-align: left; margin-bottom: 24px; }
        .credentials dt { font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px; }
        .credentials dd { font-family: 'Courier New', monospace; font-size: 14px; color: #1a1a2e; margin-bottom: 12px; }
        .credentials dd:last-child { margin-bottom: 0; }
        .btn { display: inline-block; padding: 12px 32px; border-radius: 8px; font-size: 15px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; transition: background 0.2s; }
        .btn-primary { background: #3b82f6; color: #fff; }
        .btn-primary:hover { background: #2563eb; }
        .btn-danger { background: #ef4444; color: #fff; margin-left: 8px; }
        .btn-danger:hover { background: #dc2625; }
        .actions { margin-top: 16px; display: flex; justify-content: center; gap: 12px; }
        .note { font-size: 12px; color: #94a3b8; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="icon">
                <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
            </div>
            <h1>Installation Complete!</h1>
            <p>EduSphere ERP has been successfully installed and configured. You can now log in to the admin panel.</p>

            <dl class="credentials">
                <dt>Email</dt>
                <dd><?= htmlspecialchars($adminEmail, ENT_QUOTES, 'UTF-8') ?></dd>
                <dt>Password</dt>
                <dd><?= htmlspecialchars($adminPassword, ENT_QUOTES, 'UTF-8') ?></dd>
            </dl>

            <div class="actions">
                <a href="<?= dirname($_SERVER['SCRIPT_NAME']) ?>/../index.php" class="btn btn-primary">Go to Login</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Delete the install directory? This cannot be undone.');">
                    <button type="submit" name="delete_install" class="btn btn-danger">Delete Install Directory</button>
                </form>
            </div>

            <p class="note">For security, delete the <strong>install/</strong> directory after installation.</p>
        </div>
    </div>
</body>
</html>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_install'])) {
    $installDir = __DIR__;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($installDir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($iterator as $item) {
        $item->isDir() ? rmdir($item->getRealPath()) : unlink($item->getRealPath());
    }
    rmdir($installDir);
    header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/../index.php');
    exit;
}
