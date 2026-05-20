<?php
require_once CORE_PATH . 'Router.php';
require_once CORE_PATH . 'Controller.php';
require_once CORE_PATH . 'Model.php';
require_once CORE_PATH . 'View.php';
require_once CORE_PATH . 'Database.php';
require_once CORE_PATH . 'Session.php';
require_once CORE_PATH . 'Auth.php';
require_once CORE_PATH . 'Security.php';
require_once CORE_PATH . 'Validator.php';

spl_autoload_register(function (string $class): void {
    $dirs = [
        MODEL_PATH,
        CONTROLLER_PATH,
        CORE_PATH,
        APP_PATH . 'helpers/',
        MODULE_PATH . 'components/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

class App
{
    private Router $router;

    public function __construct()
    {
        Session::start();
        $this->router = new Router();
        $this->registerRoutes();
    }

    private function registerRoutes(): void
    {
        $this->router->get('/', 'HomeController@index');

        $this->router->get('admin/login', 'admin\AuthController@loginForm');
        $this->router->post('admin/login', 'admin\AuthController@login');
        $this->router->get('admin/logout', 'admin\AuthController@logout');
        $this->router->get('admin/forgot-password', 'admin\AuthController@forgotPasswordForm');
        $this->router->post('admin/forgot-password', 'admin\AuthController@forgotPassword');

        $this->router->get('admin', 'admin\DashboardController@index');
        $this->router->get('admin/dashboard', 'admin\DashboardController@index');

        $this->router->get('admin/users', 'admin\UsersController@index');
        $this->router->get('admin/users/create', 'admin\UsersController@create');
        $this->router->post('admin/users/create', 'admin\UsersController@store');
        $this->router->get('admin/users/edit/{id}', 'admin\UsersController@edit');
        $this->router->post('admin/users/edit/{id}', 'admin\UsersController@update');
        $this->router->post('admin/users/delete/{id}', 'admin\UsersController@delete');

        $this->router->get('admin/settings', 'admin\SettingsController@index');
        $this->router->post('admin/settings', 'admin\SettingsController@update');

        $this->router->get('admin/pages', 'admin\PagesController@index');
        $this->router->get('admin/pages/create', 'admin\PagesController@create');
        $this->router->post('admin/pages/create', 'admin\PagesController@store');
        $this->router->get('admin/pages/edit/{id}', 'admin\PagesController@edit');
        $this->router->post('admin/pages/edit/{id}', 'admin\PagesController@update');
        $this->router->post('admin/pages/delete/{id}', 'admin\PagesController@delete');

        $this->router->get('admin/profile', 'admin\ProfileController@index');
        $this->router->post('admin/profile', 'admin\ProfileController@update');
        $this->router->post('admin/profile/password', 'admin\ProfileController@password');

        $this->router->get('admin/audit-logs', 'admin\AuditLogController@index');
        $this->router->post('admin/audit-logs/clear', 'admin\AuditLogController@clear');

        $this->router->get('admin/pages/builder/{id}', 'admin\PageBuilderController@index');
        $this->router->get('admin/pages/builder/{id}/load', 'admin\PageBuilderController@load');
        $this->router->post('admin/pages/builder/{id}/save', 'admin\PageBuilderController@save');
        $this->router->post('admin/pages/builder/preview', 'admin\PageBuilderController@preview');

        $this->router->get('{slug}', 'PageController@show');
    }

    public function run(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = trim($uri, '/');
        $method = $_SERVER['REQUEST_METHOD'];

        $this->router->dispatch($uri, $method);
    }
}
