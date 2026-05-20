<?php
define('BASE_PATH', __DIR__ . '/../');
define('CONFIG_PATH', __DIR__ . '/');
define('CORE_PATH', BASE_PATH . 'core/');
define('APP_PATH', BASE_PATH . 'app/');
define('CONTROLLER_PATH', APP_PATH . 'controllers/');
define('MODEL_PATH', APP_PATH . 'models/');
define('VIEW_PATH', APP_PATH . 'views/');
define('PUBLIC_PATH', BASE_PATH . 'public/');
define('STORAGE_PATH', BASE_PATH . 'storage/');
define('THEME_PATH', BASE_PATH . 'themes/');
define('MODULE_PATH', BASE_PATH . 'modules/');
define('UPLOAD_PATH', BASE_PATH . 'public/uploads/');

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL', $protocol . '://' . $host . '/');

date_default_timezone_set('UTC');
