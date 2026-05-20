<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'database.php';

$db = new Database();
$conn = $db->getConnection();

$lang = isset($_GET['lang']) ? $_GET['lang'] : '';

if (!$lang) {
    try {
        $stmt = $conn->query("SELECT setting_value FROM clinic_settings WHERE setting_key = 'default_language'");
        $row = $stmt->fetch();
        if ($row && in_array($row['setting_value'], ['en', 'hi', 'mr'])) {
            $lang = $row['setting_value'];
        }
    } catch (Exception $e) {}
}

if (!in_array($lang, ['en', 'hi', 'mr'])) {
    $lang = 'en';
}

$langFile = __DIR__ . "/../lang/{$lang}.php";
if (!file_exists($langFile)) {
    $langFile = __DIR__ . "/../lang/en.php";
}

$translations = require $langFile;

$translations['_lang'] = $lang;

echo json_encode($translations);
