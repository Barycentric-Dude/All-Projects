<?php
require_once __DIR__ . '/config/autoload.php';

Session::init();
Security::setSecureHeaders();

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$urlParts = explode('/', $url);

$routeMap = [
    'login' => ['controller' => 'AuthController', 'method' => 'login'],
    'logout' => ['controller' => 'AuthController', 'method' => 'logout'],
    'forgot-password' => ['controller' => 'AuthController', 'method' => 'forgotPassword'],
    'reset-password' => ['controller' => 'AuthController', 'method' => 'resetPassword'],
    'profile' => ['controller' => 'AuthController', 'method' => 'profile'],
    'change-password' => ['controller' => 'AuthController', 'method' => 'changePassword'],
    'verify-email' => ['controller' => 'AuthController', 'method' => 'verifyEmail'],
    'dashboard' => ['controller' => 'DashboardController', 'method' => 'index'],
    'register' => ['controller' => 'AuthController', 'method' => 'register'],
    'admissions' => ['controller' => 'AdmissionsController', 'method' => 'index'],
    'settings' => ['controller' => 'SettingsController', 'method' => 'general'],
];

$routeKey = $urlParts[0] ?? '';
$hasSubPath = isset($urlParts[1]) && $urlParts[1] !== '';
if (!$hasSubPath && isset($routeMap[$routeKey])) {
    $controllerName = $routeMap[$routeKey]['controller'];
    $methodName = $routeMap[$routeKey]['method'];
    $params = array_slice($urlParts, 1);
} else {
    $controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'DashboardController';
    $methodName = isset($urlParts[1]) && !empty($urlParts[1]) ? $urlParts[1] : 'index';
    $params = array_slice($urlParts, 2);
}

$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        if (method_exists($controller, $methodName)) {
            call_user_func_array([$controller, $methodName], $params);
        } else {
            if (APP_DEBUG) {
                die("Method '{$methodName}' not found in {$controllerName}");
            }
            require_once __DIR__ . '/views/errors/404.php';
        }
    } else {
        if (APP_DEBUG) {
            die("Class '{$controllerName}' not found");
        }
        require_once __DIR__ . '/views/errors/404.php';
    }
} elseif (empty($url)) {
    if (Session::isLoggedIn()) {
        redirect('dashboard');
    } else {
        redirect('login');
    }
} else {
    if (APP_DEBUG) {
        die("Controller '{$controllerName}' not found at {$controllerFile}");
    }
    require_once __DIR__ . '/views/errors/404.php';
}
