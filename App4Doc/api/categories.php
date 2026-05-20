<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

require_once 'database.php';
session_start();

$db = new Database();
$conn = $db->getConnection();
$method = $_SERVER['REQUEST_METHOD'];

// GET is public — returns categories with service item count
if ($method === 'GET') {
    $showFront = isset($_GET['front']) ? true : false;
    $sql = "SELECT c.*, (SELECT COUNT(*) FROM service_items s WHERE s.category_id = c.id) AS service_count FROM blog_categories c";
    if ($showFront) {
        $sql .= " WHERE c.show_on_front = 1";
    }
    $sql .= " ORDER BY c.sort_order, c.name";
    $stmt = $conn->query($sql);
    echo json_encode($stmt->fetchAll());
    exit();
}

// Admin check for all other methods
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
    http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
}

if ($method === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if (!$name) {
        http_response_code(400); echo json_encode(["message" => "Name required"]); exit();
    }
    $description = $_POST['description'] ?? '';
    $sort_order = intval($_POST['sort_order'] ?? 0);
    $show_on_front = isset($_POST['show_on_front']) ? intval($_POST['show_on_front']) : 1;

    // Handle image upload
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/categories/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            $filename = 'cat_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
            $imagePath = 'uploads/categories/' . $filename;
        }
    }

    try {
        $stmt = $conn->prepare("INSERT INTO blog_categories (name, description, image, sort_order, show_on_front) VALUES (:name, :desc, :img, :so, :sof)");
        $stmt->execute([':name'=>$name, ':desc'=>$description, ':img'=>$imagePath, ':so'=>$sort_order, ':sof'=>$show_on_front]);
        http_response_code(201);
        echo json_encode(["success" => true, "id" => $conn->lastInsertId(), "image" => $imagePath]);
    } catch (Exception $e) {
        http_response_code(400); echo json_encode(["success" => false, "message" => "Category already exists or error: " . $e->getMessage()]);
    }
    exit();
}

if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = intval($data['id'] ?? 0);
    if (!$id) { http_response_code(400); echo json_encode(["success" => false, "message" => "ID required"]); exit(); }
    $stmt = $conn->prepare("UPDATE blog_categories SET name=:name, description=:desc, sort_order=:so, show_on_front=:sof WHERE id=:id");
    $stmt->execute([
        ':name' => $data['name'], ':desc' => $data['description'] ?? '',
        ':so' => intval($data['sort_order'] ?? 0), ':sof' => intval($data['show_on_front'] ?? 1),
        ':id' => $id
    ]);
    echo json_encode(["success" => true]);
    exit();
}

if ($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? 0;
    // Delete category image
    $imgStmt = $conn->prepare("SELECT image FROM blog_categories WHERE id = :id");
    $imgStmt->execute([':id' => $id]);
    $img = $imgStmt->fetchColumn();
    if ($img && file_exists(__DIR__ . '/../' . $img)) unlink(__DIR__ . '/../' . $img);
    // Delete associated service items images
    $svcStmt = $conn->query("SELECT image FROM service_items WHERE category_id = $id");
    foreach ($svcStmt->fetchAll() as $svc) {
        if ($svc['image'] && file_exists(__DIR__ . '/../' . $svc['image'])) unlink(__DIR__ . '/../' . $svc['image']);
    }
    $conn->exec("DELETE FROM service_items WHERE category_id = $id");
    $conn->exec("DELETE FROM blog_categories WHERE id = $id");
    echo json_encode(["success" => true]);
    exit();
}
