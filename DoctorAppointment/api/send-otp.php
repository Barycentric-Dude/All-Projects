<?php
error_reporting(0);

$input = stream_get_contents(stdin);
$data = json_decode($input, true);

if(!isset($data['email'])) {
    http_response_code(400);
    echo json_encode(["message" => "Missing email"]);
    exit;
}

require_once 'database.php';
require_once 'mailer.php';

$database = new Database();
$conn = $database->getConnection();

$email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
if(!$email) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid email format"]);
    exit;
}

$check = $conn->prepare("SELECT id FROM users WHERE email = :email");
$check->bindParam(":email", $email);
$check->execute();

if($check->rowCount() > 0) {
    http_response_code(400);
    echo json_encode(["message" => "Email already registered"]);
    exit;
}

$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));

$stmt = $conn->prepare("INSERT INTO otp_verification (email, otp_code, expires_at) VALUES (:email, :otp, :expires_at)");
$stmt->bindParam(":email", $email);
$stmt->bindParam(":otp", $otp);
$stmt->bindParam(":expires_at", $expires_at);

if($stmt->execute()) {
    $subject = "Dr. Appointment - Verify Your Email";
    $body = "<p>Your OTP: <strong>$otp</strong></p><p>Valid for 10 minutes.</p>";
    sendEmail($email, $subject, $body);
    
    http_response_code(200);
    echo json_encode(["message" => "OTP sent", "expires_in" => 600]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed"]);
}
?>