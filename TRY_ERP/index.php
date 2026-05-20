<?php
// ============================================================
// TRY ERP - Entry Point
// ============================================================

require __DIR__ . '/config/constants.php';
require __DIR__ . '/app/Core/App.php';

$app = App::getInstance();
$app->run();
