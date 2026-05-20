<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/autoload.php';
Session::init();

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$urlParts = explode('/', $url);
$endpoint = $urlParts[0] ?? '';
$id = $urlParts[1] ?? null;
$subResource = $urlParts[2] ?? null;

$apiRoutes = [
    'auth' => 'api/AuthApi.php',
    'students' => 'api/StudentApi.php',
    'teachers' => 'api/TeacherApi.php',
    'attendance' => 'api/AttendanceApi.php',
    'fees' => 'api/FeeApi.php',
    'exams' => 'api/ExamApi.php',
    'results' => 'api/ResultApi.php',
    'timetable' => 'api/TimetableApi.php',
    'notifications' => 'api/NotificationApi.php',
    'dashboard' => 'api/DashboardApi.php',
    'subjects' => 'api/SubjectApi.php',
    'classes' => 'api/ClassApi.php',
];

if (isset($apiRoutes[$endpoint])) {
    $file = __DIR__ . '/' . $apiRoutes[$endpoint];
    if (file_exists($file)) {
        require_once $file;
        $className = ucfirst($endpoint) . 'Api';
        if (class_exists($className)) {
            $controller = new $className();
            $method = strtolower($_SERVER['REQUEST_METHOD']);
            if (method_exists($controller, $method)) {
                echo json_encode($controller->$method($id, $subResource));
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
            }
        } else {
            http_response_code(500);
            echo json_encode(['error' => "Class {$className} not found"]);
        }
    } else {
        http_response_code(404);
        echo json_encode(['error' => "API endpoint file not found: {$file}"]);
    }
} else {
    http_response_code(404);
    echo json_encode([
        'name' => APP_NAME,
        'version' => APP_VERSION,
        'endpoints' => array_keys($apiRoutes),
        'documentation' => APP_URL . '/docs/api',
    ]);
}
