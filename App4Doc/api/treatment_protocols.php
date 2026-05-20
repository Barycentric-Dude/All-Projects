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
    $category_id = $_GET['category_id'] ?? 0;
    if ($category_id) {
        $stmt = $conn->prepare("SELECT * FROM treatment_protocols WHERE category_id = :cid AND is_active = 1 ORDER BY step_number");
        $stmt->execute([':cid' => $category_id]);
    } else {
        $stmt = $conn->query("SELECT tp.*, tc.name as category_name FROM treatment_protocols tp JOIN treatment_categories tc ON tp.category_id = tc.id ORDER BY tc.name, tp.step_number");
    }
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
    $stmt = $conn->prepare("INSERT INTO treatment_protocols (category_id, step_number, step_name, description, amount) VALUES (:cid, :sn, :sn2, :desc, :amt)");
    $stmt->execute([':cid' => $data['category_id'], ':sn' => $data['step_number'], ':sn2' => $data['step_name'], ':desc' => $data['description'] ?? '', ':amt' => $data['amount'] ?? 0]);
    echo json_encode(["success" => true, "id" => $conn->lastInsertId()]);
    exit();
}

if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $conn->prepare("UPDATE treatment_protocols SET step_name=:sn, description=:desc, amount=:amt, step_number=:snum, is_active=:active WHERE id=:id");
    $stmt->execute([':sn' => $data['step_name'], ':desc' => $data['description'] ?? '', ':amt' => $data['amount'] ?? 0, ':snum' => $data['step_number'], ':active' => $data['is_active'] ?? 1, ':id' => $data['id']]);
    echo json_encode(["success" => true]);
    exit();
}

if ($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $conn->prepare("DELETE FROM treatment_protocols WHERE id=:id");
    $stmt->execute([':id' => $data['id']]);
    echo json_encode(["success" => true]);
    exit();
}
