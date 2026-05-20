<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST,GET,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

require_once 'database.php';

$database = new Database();
$conn = $database->getConnection();

if(!$conn) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed"]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

if($method === 'POST') {
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    if(empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(["message" => "Missing email or password"]);
        exit();
    }
    
    $stmt = $conn->prepare("SELECT id, user_type, full_name, email, phone, password, is_active FROM users WHERE email = :email");
    $stmt->bindParam(":email", $email);
    $stmt->execute();
    
    if($stmt->rowCount() > 0) {
        $row = $stmt->fetch();
        if(password_verify($password, $row['password'])) {
            if($row['is_active']) {
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_type'] = $row['user_type'];
                $_SESSION['full_name'] = $row['full_name'];
                $_SESSION['email'] = $row['email'];
                
                http_response_code(200);
                echo json_encode([
                    "message" => "Login successful",
                    "user_type" => $row['user_type'],
                    "full_name" => $row['full_name'],
                    "email" => $row['email']
                ]);
            } else {
                http_response_code(401);
                echo json_encode(["message" => "Account is deactivated"]);
            }
        } else {
            http_response_code(401);
            echo json_encode(["message" => "Invalid password"]);
        }
    } else {
        http_response_code(401);
        echo json_encode(["message" => "User not found"]);
    }
}
?>