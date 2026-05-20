<?php
// ============================================================
// TRY ERP - Global Helper Functions
// ============================================================

function config($key, $default = null)
{
    static $config = null;
    if ($config === null) {
        $config = require CONFIG_PATH . DS . 'app.php';
    }

    $keys = explode('.', $key);
    $value = $config;

    foreach ($keys as $segment) {
        if (isset($value[$segment])) {
            $value = $value[$segment];
        } else {
            return $default;
        }
    }

    return $value;
}

function asset($path)
{
    return '/public/' . ltrim($path, '/');
}

function url($path = '')
{
    $baseUrl = config('app.url');
    return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
}

function route($name, $params = [])
{
    static $routes = null;
    if ($routes === null) {
        $routes = [
            'login' => '/login',
            'logout' => '/logout',
            'dashboard' => '/dashboard',
            'users.index' => '/users',
            'users.create' => '/users/create',
            'users.edit' => '/users/edit/',
            'roles.index' => '/roles',
            'entities.index' => '/entities',
            'entities.select' => '/entities/select',
            'accounts.index' => '/accounts',
            'accounts.tree' => '/accounts/tree',
            'vouchers.index' => '/vouchers',
            'vouchers.create' => '/vouchers/create/',
            'customers.index' => '/customers',
            'vendors.index' => '/vendors',
            'reports.index' => '/reports',
            'reports.trial-balance' => '/reports/trial-balance',
            'reports.profit-loss' => '/reports/profit-loss',
            'reports.balance-sheet' => '/reports/balance-sheet',
            'settings.index' => '/settings',
            'settings.users' => '/settings/users',
            'settings.roles' => '/settings/roles',
        ];
    }

    if (isset($routes[$name])) {
        $url = $routes[$name];
        foreach ($params as $key => $value) {
            $url = str_replace('{' . $key . '}', $value, $url);
        }
        return $url;
    }

    return '/';
}

function old($key, $default = '')
{
    return $_POST[$key] ?? $_SESSION['_old'][$key] ?? $default;
}

function csrf_field()
{
    return \App\Core\Security::csrfField();
}

function csrf_token()
{
    return \App\Core\Security::generateCsrfToken();
}

function method_field($method)
{
    return '<input type="hidden" name="_method" value="' . $method . '">';
}

function flash($type, $message = null)
{
    if ($message !== null) {
        $_SESSION['_flash'][$type] = $message;
    } else {
        $msg = $_SESSION['_flash'][$type] ?? null;
        unset($_SESSION['_flash'][$type]);
        return $msg;
    }
}

function has_flash($type)
{
    return isset($_SESSION['_flash'][$type]);
}

function e($value)
{
    return \App\Core\Security::escape($value);
}

function truncate($text, $length = 100, $suffix = '...')
{
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . $suffix;
}

function format_date($date, $format = 'd-m-Y')
{
    if (!$date) return '';
    return date($format, strtotime($date));
}

function format_datetime($datetime, $format = 'd-m-Y H:i:s')
{
    if (!$datetime) return '';
    return date($format, strtotime($datetime));
}

function format_amount($amount, $currency = 'INR')
{
    $symbols = [
        'INR' => '₹',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'AED' => 'د.إ',
        'SAR' => '﷼',
    ];

    $symbol = $symbols[$currency] ?? $currency . ' ';
    return $symbol . ' ' . number_format((float)$amount, 2);
}

function is_active($path, $class = 'active')
{
    $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (strpos($current, $path) === 0) {
        return $class;
    }
    return '';
}

function redirect($url)
{
    session_write_close();
    header('Location: ' . $url);
    exit;
}

function back()
{
    session_write_close();
    redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
}

function abort($code = 404, $message = 'Page not found')
{
    http_response_code($code);
    $viewPath = VIEW_PATH . DS . 'errors' . DS . $code . '.php';
    if (file_exists($viewPath)) {
        require $viewPath;
    } else {
        echo "<h1>{$code}</h1><p>{$message}</p>";
    }
    exit;
}

function logger($message, $type = 'INFO')
{
    $logFile = LOG_PATH . DS . 'app.log';
    $timestamp = date('Y-m-d H:i:s');
    $line = "[{$timestamp}] {$type}: {$message}" . PHP_EOL;
    file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
}

function dd($value)
{
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
    die;
}
