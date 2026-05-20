<?php

define('DATA_DIR', __DIR__ . '/data');
define('USERS_FILE', DATA_DIR . '/users.json');
define('APPOINTMENTS_FILE', DATA_DIR . '/appointments.json');
define('OTP_FILE', DATA_DIR . '/otp.json');

define('ADMIN_USERNAME', 'Admin');
define('ADMIN_PASSWORD', 'Jan2026');

define('SESSION_DURATION', 30);
define('WORKING_START', 9);
define('WORKING_END', 17);

define('OTP_EXPIRY', 600);
define('CALENDAR_START', '2026-04-01');
define('CALENDAR_END', '2030-01-01');

function getJson($file) {
    if (!file_exists($file)) return [];
    $content = file_get_contents($file);
    return $content ? json_decode($content, true) : [];
}

function saveJson($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

function response($success, $message = '', $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
}