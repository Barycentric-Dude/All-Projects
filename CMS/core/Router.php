<?php
class Router
{
    private array $routes = [];

    public function get(string $pattern, string $handler): void
    {
        $this->routes['GET'][$pattern] = $handler;
    }

    public function post(string $pattern, string $handler): void
    {
        $this->routes['POST'][$pattern] = $handler;
    }

    public function put(string $pattern, string $handler): void
    {
        $this->routes['PUT'][$pattern] = $handler;
    }

    public function delete(string $pattern, string $handler): void
    {
        $this->routes['DELETE'][$pattern] = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        if ($uri === '' || $uri === false) {
            $uri = '/';
        }

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $pattern => $handler) {
            $regex = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $pattern);
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                [$controller, $action] = explode('@', $handler);

                $controllerFile = CONTROLLER_PATH . str_replace('\\', '/', $controller) . '.php';
                if (!file_exists($controllerFile)) {
                    $this->notFound();
                    return;
                }

                require_once $controllerFile;
                $controllerClass = basename(str_replace('\\', '/', $controller));

                if (!class_exists($controllerClass)) {
                    $this->notFound();
                    return;
                }

                $instance = new $controllerClass();
                if (!method_exists($instance, $action)) {
                    $this->notFound();
                    return;
                }

                $instance->$action(...array_values($params));
                return;
            }
        }

        $this->notFound();
    }

    private function notFound(): void
    {
        http_response_code(404);
        if (Session::get('logged_in')) {
            $content = '<div class="container mt-5"><div class="text-center"><h1 class="display-1">404</h1><p class="lead">Page not found</p><a href="' . BASE_URL . 'admin/dashboard" class="btn btn-primary">Go to Dashboard</a></div></div>';
            echo View::makeRaw($content, 'admin');
        } else {
            echo '<h1>404 - Page Not Found</h1>';
        }
        exit;
    }
}
