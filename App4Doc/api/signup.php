<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

require_once 'database.php';

$database = new Database();
$conn = $database->getConnection();

$data = json_decode(file_get_contents("php://input"), true);
$full_name = $data['full_name'] ?? '';
$email = $data['email'] ?? '';
$phone = $data['phone'] ?? '';
$password = $data['password'] ?? '';

if(empty($full_name) || empty($email) || empty($phone) || empty($password)) {
    http_response_code(400);
    echo json_encode(["message" => "Missing required fields"]);
    exit();
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid email format"]);
    exit();
}

$check = $conn->prepare("SELECT id FROM users WHERE email = :email");
$check->bindParam(":email", $email);
$check->execute();

if($check->rowCount() > 0) {
    http_response_code(400);
    echo json_encode(["message" => "Email already registered"]);
    exit();
}

$otp_check = $conn->prepare("SELECT id FROM otp_verification WHERE email = :email AND is_used = 1 ORDER BY created_at DESC LIMIT 1");
$otp_check->bindParam(":email", $email);
$otp_check->execute();

if($otp_check->rowCount() == 0) {
    http_response_code(400);
    echo json_encode(["message" => "Please verify your email first"]);
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$phone_clean = preg_replace('/[^0-9]/', '', $phone);

$stmt = $conn->prepare("INSERT INTO users (user_type, full_name, email, phone, password) VALUES ('visitor', :full_name, :email, :phone, :password)");
$stmt->bindParam(":full_name", $full_name);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":phone", $phone_clean);
$stmt->bindParam(":password", $hashed_password);

if($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Registration successful", "success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Registration failed"]);
}
?>