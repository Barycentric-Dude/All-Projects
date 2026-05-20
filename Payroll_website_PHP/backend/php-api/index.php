<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/vendor/autoload.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');

// =============================================
// Serve API requests
// =============================================
if (preg_match('#^/api/(.*)#', $uri, $m)) {
    $pathStr = $m[1];
    $pathParts = explode('/', trim($pathStr, '/'));
    $resource = $pathParts[0] ?? '';
    $id = isset($pathParts[1]) && is_numeric($pathParts[1]) ? (int)$pathParts[1] : null;
    $action = null;
    $action2 = null;

    if ($id === null && isset($pathParts[1])) {
        $action = $pathParts[1];
    } elseif ($id !== null && isset($pathParts[2])) {
        $action = $pathParts[2];
    }

    if ($action !== null && isset($pathParts[2]) && !is_numeric($pathParts[2]) && $id === null) {
        $action2 = $pathParts[2];
    }

    if ($action2 !== null && isset($pathParts[3]) && is_numeric($pathParts[3])) {
        $id = (int)$pathParts[3];
    }

    $method = $_SERVER['REQUEST_METHOD'];

    try {
        switch ($resource) {
            case 'auth': require __DIR__ . '/controllers/auth.php'; break;
            case 'employees': require __DIR__ . '/controllers/employees.php'; break;
            case 'attendance': require __DIR__ . '/controllers/attendance.php'; break;
            case 'leaves': require __DIR__ . '/controllers/leaves.php'; break;
            case 'payroll': require __DIR__ . '/controllers/payroll.php'; break;
            case 'salary-components': require __DIR__ . '/controllers/salary_components.php'; break;
            case 'payslips': require __DIR__ . '/controllers/payslips.php'; break;
            case 'reimbursements': require __DIR__ . '/controllers/reimbursements.php'; break;
            case 'reports': require __DIR__ . '/controllers/reports.php'; break;
            case 'companies': require __DIR__ . '/controllers/companies.php'; break;
            case 'dashboard': require __DIR__ . '/controllers/dashboard.php'; break;
            case 'formula': require __DIR__ . '/controllers/formula.php'; break;
            default: jsonError('Not Found', 404);
        }
    } catch (PDOException $e) {
        jsonError('Database error: ' . $e->getMessage(), 500);
    } catch (\Exception $e) {
        jsonError($e->getMessage(), 500);
    }
    exit;
}

// =============================================
// Serve static files
// =============================================
if (preg_match('#^/static/(.+)#', $uri, $m)) {
    $filePath = __DIR__ . '/../../frontend/static/' . $m[1];
    if (file_exists($filePath)) {
        $ext = pathinfo($filePath, PATHINFO_EXTENSION);
        $mimeTypes = ['css' => 'text/css', 'js' => 'application/javascript', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'svg' => 'image/svg+xml', 'ico' => 'image/x-icon'];
        $mime = $mimeTypes[$ext] ?? 'application/octet-stream';
        header('Content-Type: ' . $mime);
        readfile($filePath);
        exit;
    }
    http_response_code(404);
    echo 'Not Found';
    exit;
}

// =============================================
// Serve frontend pages
// =============================================
$pageMap = [
    ''                          => '/frontend/templates/auth/login.html',
    '/'                         => '/frontend/templates/auth/login.html',
    '/dashboard'                => '/frontend/templates/dashboard/index.html',
    '/employees'                => '/frontend/templates/employees/list.html',
    '/payroll'                  => '/frontend/templates/payroll/process.html',
    '/formula-designer'         => '/frontend/templates/formula/designer.html',
    '/attendance'               => '/frontend/templates/attendance/index.html',
    '/leaves'                   => '/frontend/templates/leaves/index.html',
    '/reimbursements'           => '/frontend/templates/reimbursements/index.html',
    '/reports'                  => '/frontend/templates/reports/index.html',
    '/my-payslips'              => '/frontend/templates/ess/payslips.html',
    '/my-profile'               => '/frontend/templates/ess/profile.html',
    '/settings/leave-types'     => '/frontend/templates/settings/leave_types.html',
    '/settings/user-logins'     => '/frontend/templates/settings/user_logins.html',
];

if (isset($pageMap[$uri])) {
    $filePath = __DIR__ . '/../..' . $pageMap[$uri];
    if (file_exists($filePath)) {
        readfile($filePath);
        exit;
    }
}

http_response_code(404);
echo 'Not Found';
