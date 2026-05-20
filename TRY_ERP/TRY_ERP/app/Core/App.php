<?php
// ============================================================
// TRY ERP - Application Bootstrap
// ============================================================

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = APP_PATH . DS;

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', DS, $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

class App
{
    private static $instance = null;
    private $config = [];
    private $db = null;

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function run()
    {
        $this->loadHelpers();
        $this->loadConfig();

        session_save_path(ROOT_PATH . DS . 'storage' . DS . 'sessions');
        session_name(config('session.name'));
        session_start();

        $router = new App\Core\Router();

        // Load routes
        $routesFile = ROOT_PATH . DS . 'routes' . DS . 'web.php';
        if (file_exists($routesFile)) {
            require $routesFile;
        }

        $router->dispatch();
    }

    private function loadHelpers()
    {
        require_once APP_PATH . DS . 'Helpers' . DS . 'Functions.php';
        require_once APP_PATH . DS . 'Helpers' . DS . 'FormatHelper.php';
    }

    private function loadConfig()
    {
        $this->config['app'] = require CONFIG_PATH . DS . 'app.php';
        $this->config['database'] = require CONFIG_PATH . DS . 'database.php';
    }

    public function getConfig($key = null)
    {
        if ($key === null) return $this->config;
        return $this->config[$key] ?? null;
    }

    public function getDatabase()
    {
        if ($this->db === null) {
            $this->db = new App\Core\Database();
        }
        return $this->db;
    }

    public function getRouter()
    {
        return new App\Core\Router();
    }
}
