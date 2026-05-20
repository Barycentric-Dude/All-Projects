<?php
header("Content-Type: application/json; charset=UTF-8");
require_once 'database.php';
$db = new Database();
$conn = $db->getConnection();
try {
    $conn->exec("ALTER TABLE appointments ADD COLUMN treatment_category_id INT DEFAULT NULL");
    echo json_encode(["success" => true, "message" => "Column added"]);
} catch (Exception $e) {
    // Column may already exist - that's ok
    echo json_encode(["success" => true, "message" => "May already exist: " . $e->getMessage()]);
}
