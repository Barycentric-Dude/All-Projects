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
$email = $data['email'] ?? '';
$otp = $data['otp'] ?? '';

if(empty($email) || empty($otp)) {
    http_response_code(400);
    echo json_encode(["message" => "Missing email or OTP"]);
    exit();
}

$stmt = $conn->prepare("SELECT id, otp_code, expires_at, is_used FROM otp_verification 
             WHERE email = :email AND is_used = 0 ORDER BY created_at DESC LIMIT 1");
$stmt->bindParam(":email", $email);
$stmt->execute();

if($stmt->rowCount() > 0) {
    $row = $stmt->fetch();
    if($otp === $row['otp_code']) {
        if(strtotime($row['expires_at']) >= time()) {
            $update = $conn->prepare("UPDATE otp_verification SET is_used = 1 WHERE id = :id");
            $update->bindParam(":id", $row['id']);
            $update->execute();

            http_response_code(200);
            echo json_encode(["message" => "OTP verified successfully", "verified" => true]);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "OTP expired"]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Invalid OTP"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "No OTP found or already used"]);
}
?>