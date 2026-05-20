<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'database.php';
session_start();

$db = new Database();
$conn = $db->getConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $conn->query("SELECT tc.*, (SELECT COUNT(*) FROM treatment_protocols WHERE category_id = tc.id) as step_count FROM treatment_categories tc ORDER BY tc.name");
    echo json_encode($stmt->fetchAll());
    exit();
}

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
    http_response_code(403);
    echo json_encode(["message" => "Access denied"]);
    exit();
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $conn->prepare("INSERT INTO treatment_categories (name, description, icon) VALUES (:name, :desc, :icon)");
    $stmt->execute([':name' => $data['name'], ':desc' => $data['description'] ?? '', ':icon' => $data['icon'] ?? 'fa-stethoscope']);
    echo json_encode(["success" => true, "id" => $conn->lastInsertId()]);
    exit();
}

if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $conn->prepare("UPDATE treatment_categories SET name=:name, description=:desc, icon=:icon, is_active=:active WHERE id=:id");
    $stmt->execute([':name' => $data['name'], ':desc' => $data['description'] ?? '', ':icon' => $data['icon'] ?? 'fa-stethoscope', ':active' => $data['is_active'] ?? 1, ':id' => $data['id']]);
    echo json_encode(["success" => true]);
    exit();
}

if ($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $conn->prepare("DELETE FROM treatment_categories WHERE id=:id");
    $stmt->execute([':id' => $data['id']]);
    echo json_encode(["success" => true]);
    exit();
}
