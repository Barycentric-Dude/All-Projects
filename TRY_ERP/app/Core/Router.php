<?php
// ============================================================
// TRY ERP - Router
// ============================================================

namespace App\Core;

class Router
{
    private $routes = [];
    private $currentRoute = null;

    public function get($uri, $action, $middleware = [])
    {
        $this->addRoute('GET', $uri, $action, $middleware);
    }

    public function post($uri, $action, $middleware = [])
    {
        $this->addRoute('POST', $uri, $action, $middleware);
    }

    public function put($uri, $action, $middleware = [])
    {
        $this->addRoute('PUT', $uri, $action, $middleware);
    }

    public function delete($uri, $action, $middleware = [])
    {
        $this->addRoute('DELETE', $uri, $action, $middleware);
    }

    private function addRoute($method, $uri, $action, $middleware)
    {
        $uri = '/' . trim($uri, '/');
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'action' => $action,
            'middleware' => $middleware,
        ];
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = '/' . trim($uri, '/');
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        if ($basePath !== '/' && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as $route) {
            $pattern = $this->buildPattern($route['uri']);
            if ($route['method'] === $method && preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $params = array_values(array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY) ? $matches : $matches);

                // Run middleware
                foreach ($route['middleware'] as $middleware) {
                    $middlewareClass = 'App\\Middleware\\' . $middleware;
                    if (class_exists($middlewareClass)) {
                        $instance = new $middlewareClass();
                        $instance->handle();
                    }
                }

                // Dispatch action
                if (is_callable($route['action'])) {
                    call_user_func_array($route['action'], $params);
                } elseif (is_string($route['action'])) {
                    list($controller, $method) = explode('@', $route['action']);
                    $controllerClass = 'App\\Controllers\\' . $controller;
                    if (class_exists($controllerClass)) {
                        $controllerInstance = new $controllerClass();
                        call_user_func_array([$controllerInstance, $method], $params);
                    } else {
                        http_response_code(500);
                        die("Controller {$controllerClass} not found");
                    }
                }
                return;
            }
        }

        http_response_code(404);
        $this->render404();
    }

    private function buildPattern($uri)
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }

    private function render404()
    {
        if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Not found', 'status' => 404]);
        } else {
            require VIEW_PATH . DS . 'errors' . DS . '404.php';
        }
    }
}
