<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'database.php';
session_start();

$db = new Database();
$conn = $db->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $conn->query("SELECT setting_key, setting_value FROM clinic_settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    echo json_encode($settings);
    exit();
}

if ($method === 'POST' || $method === 'PUT') {
    if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
        http_response_code(403);
        echo json_encode(["message" => "Access denied"]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"), true);
    if (!$data) {
        http_response_code(400);
        echo json_encode(["message" => "Invalid data"]);
        exit();
    }

    $allowed = ['clinic_name','clinic_email','clinic_phone','clinic_address','facebook','instagram','twitter','youtube','whatsapp_number','whatsapp_notify','default_language'];

    $stmt = $conn->prepare("INSERT INTO clinic_settings (setting_key, setting_value) VALUES (:key, :val) ON DUPLICATE KEY UPDATE setting_value = :val2");

    foreach ($data as $key => $value) {
        if (!in_array($key, $allowed)) continue;
        $stmt->bindParam(":key", $key);
        $stmt->bindParam(":val", $value);
        $stmt->bindParam(":val2", $value);
        $stmt->execute();
    }

    echo json_encode(["message" => "Settings saved", "success" => true]);
    exit();
}
?>