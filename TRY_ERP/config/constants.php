<?php
// ============================================================
// TRY ERP - Constants
// ============================================================

define('DS', DIRECTORY_SEPARATOR);
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . DS . 'app');
define('CONFIG_PATH', ROOT_PATH . DS . 'config');
define('VIEW_PATH', ROOT_PATH . DS . 'resources' . DS . 'views');
define('PUBLIC_PATH', ROOT_PATH . DS . 'public');
define('UPLOAD_PATH', ROOT_PATH . DS . 'public' . DS . 'uploads');
define('LOG_PATH', ROOT_PATH . DS . 'storage' . DS . 'logs');
define('ASSETS_URL', 'assets');

// Timezone
date_default_timezone_set('Asia/Kolkata');
