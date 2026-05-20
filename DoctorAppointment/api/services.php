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

function uploadServiceImage($field) {
    $uploadDir = __DIR__ . '/../uploads/services/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (!in_array($ext, $allowed)) return null;
    $filename = 'svc_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    move_uploaded_file($_FILES[$field]['tmp_name'], $uploadDir . $filename);
    return 'uploads/services/' . $filename;
}

function deleteImageFile($path) {
    if ($path && file_exists(__DIR__ . '/../' . $path)) unlink(__DIR__ . '/../' . $path);
}

// GET is public
if ($method === 'GET') {
    $catId = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
    $sql = "SELECT s.*, c.name AS category_name FROM service_items s LEFT JOIN blog_categories c ON s.category_id = c.id WHERE s.is_active = 1";
    $params = [];
    if ($catId) {
        $sql .= " AND s.category_id = :cid";
        $params[':cid'] = $catId;
    }
    $sql .= " ORDER BY s.sort_order, s.id";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll());
    exit();
}

// Admin-only from here
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
    http_response_code(403);
    echo json_encode(["message" => "Access denied"]);
    exit();
}

if ($method === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $category_id = intval($_POST['category_id'] ?? 0);
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $sort_order = intval($_POST['sort_order'] ?? 0);
    $layout = $_POST['layout'] ?? 'vertical';

    if (!$category_id || empty($title)) {
        echo json_encode(["success" => false, "message" => "Category and title are required"]);
        exit();
    }

    // Upload up to 3 images
    $image = uploadServiceImage('image');
    $image2 = uploadServiceImage('image2');
    $image3 = uploadServiceImage('image3');

    if ($id) {
        // Update — delete old images only if new ones uploaded
        if ($image) {
            $old = $conn->prepare("SELECT image FROM service_items WHERE id = :id");
            $old->execute([':id' => $id]);
            deleteImageFile($old->fetchColumn());
        }
        if ($image2) {
            $old = $conn->prepare("SELECT image2 FROM service_items WHERE id = :id");
            $old->execute([':id' => $id]);
            deleteImageFile($old->fetchColumn());
        }
        if ($image3) {
            $old = $conn->prepare("SELECT image3 FROM service_items WHERE id = :id");
            $old->execute([':id' => $id]);
            deleteImageFile($old->fetchColumn());
        }
        $sql = "UPDATE service_items SET category_id=:cid, title=:title, content=:content, sort_order=:so, layout=:layout";
        $params = [':cid'=>$category_id, ':title'=>$title, ':content'=>$content, ':so'=>$sort_order, ':layout'=>$layout, ':id'=>$id];
        if ($image) { $sql .= ", image=:image"; $params[':image'] = $image; }
        if ($image2) { $sql .= ", image2=:image2"; $params[':image2'] = $image2; }
        if ($image3) { $sql .= ", image3=:image3"; $params[':image3'] = $image3; }
        $sql .= " WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        echo json_encode(["success" => true, "id" => $id]);
    } else {
        $stmt = $conn->prepare("INSERT INTO service_items (category_id, title, content, image, image2, image3, sort_order, layout) VALUES (:cid, :title, :content, :img, :img2, :img3, :so, :layout)");
        $stmt->execute([':cid'=>$category_id, ':title'=>$title, ':content'=>$content, ':img'=>$image, ':img2'=>$image2, ':img3'=>$image3, ':so'=>$sort_order, ':layout'=>$layout]);
        echo json_encode(["success" => true, "id" => $conn->lastInsertId()]);
    }
    exit();
}

if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $conn->prepare("UPDATE service_items SET category_id=:cid, title=:title, content=:content, sort_order=:so, layout=:layout, is_active=:active WHERE id=:id");
    $stmt->execute([
        ':cid' => intval($data['category_id']), ':title' => $data['title'], ':content' => $data['content'] ?? '',
        ':so' => intval($data['sort_order'] ?? 0), ':layout' => $data['layout'] ?? 'vertical',
        ':active' => $data['is_active'] ?? 1, ':id' => $data['id']
    ]);
    echo json_encode(["success" => true]);
    exit();
}

if ($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? 0;
    $imgStmt = $conn->prepare("SELECT image, image2, image3 FROM service_items WHERE id = :id");
    $imgStmt->execute([':id' => $id]);
    $imgs = $imgStmt->fetch();
    if ($imgs) {
        deleteImageFile($imgs['image']);
        deleteImageFile($imgs['image2']);
        deleteImageFile($imgs['image3']);
    }
    $stmt = $conn->prepare("DELETE FROM service_items WHERE id = :id");
    $stmt->execute([':id' => $id]);
    echo json_encode(["success" => true]);
    exit();
}
