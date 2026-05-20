<?php
define('BASE_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('APP_URL', 'http://localhost:1905');
define('ASSETS_URL', APP_URL . '/assets');
define('UPLOADS_URL', APP_URL . '/uploads');
define('UPLOADS_PATH', BASE_PATH . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR);

// Session prefix for multi-tenant
define('SESSION_PREFIX', 'society_');
