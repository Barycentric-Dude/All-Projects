<?php
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/core/App.php';

if (!file_exists(CONFIG_PATH . 'database.php')) {
    header('Location: ' . BASE_URL . 'install/');
    exit;
}

$app = new App();
$app->run();
