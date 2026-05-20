<?php
class Router {
    private static $routes = [];
    private static $params = [];

    public static function get($route, $handler) {
        self::$routes['GET'][$route] = $handler;
    }

    public static function post($route, $handler) {
        self::$routes['POST'][$route] = $handler;
    }

    public static function dispatch($url) {
        $method = $_SERVER['REQUEST_METHOD'];
        $url = trim(parse_url($url, PHP_URL_PATH), '/');
        $url = $url ?: 'auth/login';

        // Remove base path
        $base = '/';
        if (strpos($url, 'index.php') === 0) {
            $url = substr($url, 10);
        }
        $url = ltrim($url, '/');

        $matched = false;

        foreach (self::$routes[$method] ?? [] as $route => $handler) {
            $route = ltrim($route, '/');
            $pattern = preg_replace('/\{([a-z_]+)\}/', '(?P<$1>[^/]+)', $route);
            $pattern = '#^' . $pattern . '$#i';

            if (preg_match($pattern, $url, $matches)) {
                self::$params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                if (is_callable($handler)) {
                    call_user_func_array($handler, self::$params);
                } elseif (is_string($handler)) {
                    list($controller, $method) = explode('@', $handler);
                    self::callController($controller, $method, self::$params);
                }
                $matched = true;
                break;
            }
        }

        if (!$matched) {
            // Try direct module/controller/method pattern
            $parts = explode('/', $url);
            $controller = ucfirst(array_shift($parts) ?? 'auth') . 'Controller';
            $method = array_shift($parts) ?? 'index';
            self::$params = $parts;
            self::callController($controller, $method, self::$params);
        }
    }

    private static function callController($controller, $method, $params = []) {
        $controllerFile = BASE_PATH . 'modules' . DIRECTORY_SEPARATOR . 
            strtolower(str_replace('Controller', '', $controller)) . DIRECTORY_SEPARATOR . 
            'controllers' . DIRECTORY_SEPARATOR . $controller . '.php';

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            if (class_exists($controller)) {
                $instance = new $controller();
                if (method_exists($instance, $method)) {
                    call_user_func_array([$instance, $method], $params);
                } else {
                    self::notFound("Method {$method} not found in {$controller}");
                }
            } else {
                self::notFound("Controller class {$controller} not found");
            }
        } else {
            self::notFound("Controller file not found: {$controllerFile}");
        }
    }

    private static function notFound($message = 'Page not found') {
        http_response_code(404);
        echo "<h1>404 - {$message}</h1>";
        exit;
    }
}
