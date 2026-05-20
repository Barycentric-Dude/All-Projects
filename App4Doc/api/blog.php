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

if ($method === 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action === 'getPosts') {
        $cat = $_GET['category'] ?? '';
        $id = $_GET['id'] ?? 0;

        if ($id) {
            $stmt = $conn->prepare("SELECT p.*, c.name AS category_name, u.full_name AS author 
                FROM blog_posts p 
                LEFT JOIN blog_categories c ON p.category_id = c.id 
                JOIN users u ON p.author_id = u.id 
                WHERE p.id = :id");
            $stmt->bindParam(":id", $id);
            $stmt->execute();
            echo json_encode($stmt->fetch());
            exit();
        }

        $sql = "SELECT p.*, c.name AS category_name, u.full_name AS author 
                FROM blog_posts p 
                LEFT JOIN blog_categories c ON p.category_id = c.id 
                JOIN users u ON p.author_id = u.id 
                WHERE p.is_published = 1";
        $params = [];
        if ($cat) {
            $sql .= " AND c.name = :cat";
            $params[':cat'] = $cat;
        }
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $conn->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        echo json_encode($stmt->fetchAll());
        exit();
    }

    if ($action === 'getAdminPosts') {
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
            http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
        }
        $stmt = $conn->query("SELECT p.*, c.name AS category_name FROM blog_posts p LEFT JOIN blog_categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
        echo json_encode($stmt->fetchAll());
        exit();
    }

    if ($action === 'getCategories') {
        $stmt = $conn->query("SELECT * FROM blog_categories ORDER BY name");
        echo json_encode($stmt->fetchAll());
        exit();
    }
}

if ($method === 'POST') {
    if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
        http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
    }

    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $category_id = $_POST['category_id'] ?? null;
    $is_published = $_POST['is_published'] ?? 1;

    if (!$title || !$content) {
        http_response_code(400); echo json_encode(["message" => "Title and content required"]); exit();
    }

    $uploadDir = __DIR__ . '/../uploads/blog/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $images = ['', '', ''];
    $video = '';

    $allowedImg = ['jpg','jpeg','png','gif','webp'];
    $allowedVid = ['mp4','webm','ogg','mov','avi'];

    for ($i = 1; $i <= 3; $i++) {
        $key = "image$i";
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowedImg)) {
                $name = 'blog_img_' . time() . "_$i.$ext";
                move_uploaded_file($_FILES[$key]['tmp_name'], $uploadDir . $name);
                $images[$i - 1] = "uploads/blog/$name";
            }
        }
    }

    if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowedVid)) {
            $name = 'blog_vid_' . time() . ".$ext";
            move_uploaded_file($_FILES['video']['tmp_name'], $uploadDir . $name);
            $video = "uploads/blog/$name";
        }
    }

    $stmt = $conn->prepare("INSERT INTO blog_posts (title, content, category_id, image1, image2, image3, video, author_id, is_published) VALUES (:title, :content, :cat, :img1, :img2, :img3, :vid, :aid, :pub)");
    $stmt->bindParam(":title", $title);
    $stmt->bindParam(":content", $content);
    $stmt->bindParam(":cat", $category_id);
    $stmt->bindParam(":img1", $images[0]);
    $stmt->bindParam(":img2", $images[1]);
    $stmt->bindParam(":img3", $images[2]);
    $stmt->bindParam(":vid", $video);
    $stmt->bindParam(":aid", $_SESSION['user_id']);
    $stmt->bindParam(":pub", $is_published);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["message" => "Blog published", "success" => true, "id" => $conn->lastInsertId()]);
    } else {
        http_response_code(500); echo json_encode(["message" => "Failed"]);
    }
    exit();
}

if ($method === 'DELETE') {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
        http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
    }
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? 0;

    $stmt = $conn->prepare("SELECT image1, image2, image3, video FROM blog_posts WHERE id = :id");
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    $row = $stmt->fetch();
    if ($row) {
        foreach (['image1','image2','image3','video'] as $f) {
            if ($row[$f]) @unlink(__DIR__ . '/../' . $row[$f]);
        }
    }

    $stmt = $conn->prepare("DELETE FROM blog_posts WHERE id = :id");
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    echo json_encode(["message" => "Deleted", "success" => true]);
    exit();
}
?>