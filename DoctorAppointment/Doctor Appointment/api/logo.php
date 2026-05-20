<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $files = glob(__DIR__ . '/../uploads/logo.*');
    if (!empty($files)) {
        $filename = basename($files[0]);
        echo json_encode(["logo" => "uploads/$filename"]);
    } else {
        echo json_encode(["logo" => null]);
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(["message" => "Upload failed"]);
        exit();
    }

    $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
    $allowed = ['png', 'jpg', 'jpeg', 'gif', 'webp'];
    
    if (!in_array($ext, $allowed)) {
        http_response_code(400);
        echo json_encode(["message" => "Only PNG, JPG, GIF, WEBP allowed"]);
        exit();
    }

    array_map('unlink', glob(__DIR__ . '/../uploads/logo.*'));

    $dest = __DIR__ . "/../uploads/logo.$ext";
    move_uploaded_file($_FILES['logo']['tmp_name'], $dest);

    echo json_encode(["message" => "Logo uploaded", "logo" => "uploads/logo.$ext"]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    array_map('unlink', glob(__DIR__ . '/../uploads/logo.*'));
    echo json_encode(["message" => "Logo removed"]);
    exit();
}
?>