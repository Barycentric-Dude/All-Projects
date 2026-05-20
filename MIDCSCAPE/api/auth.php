<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once '../config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

function generateOTP() {
    return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

function sendOTPEmail($email, $otp, $name) {
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->SMTPDebug = 2;
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'KWSolutions@gmail.com';
        $mail->Password = '!!Mar@2026';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;
        
        $mail->setFrom('KWSolutions@gmail.com', 'Appointment System');
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP for Registration';
        $mail->Body = "<h2>Your OTP is: <strong>$otp</strong></h2><p>This OTP is valid for 10 minutes.</p>";
        $mail->AltBody = "Your OTP is: $otp. Valid for 10 minutes.";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $e->getMessage());
        return false;
    }
}

switch ($action) {
    case 'register':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['email']) || !isset($data['password']) || !isset($data['name']) || !isset($data['phone'])) {
            response(false, 'All fields are required');
        }
        
        $users = getJson(USERS_FILE);
        
        foreach ($users as $user) {
            if ($user['email'] === $data['email']) {
                response(false, 'Email already registered');
            }
        }
        
        $otp = generateOTP();
        $otpData = [
            'email' => $data['email'],
            'otp' => $otp,
            'name' => $data['name'],
            'password' => $data['password'],
            'phone' => $data['phone'],
            'created_at' => time()
        ];
        
        $otps = getJson(OTP_FILE);
        $otps = array_filter($otps, fn($o) => $o['email'] !== $data['email']);
        $otps[] = $otpData;
        saveJson(OTP_FILE, $otps);
        
        $emailSent = sendOTPEmail($data['email'], $otp, $data['name']);
        
        if (!$emailSent) {
            response(false, 'Failed to send OTP email. Please check email configuration.');
        }
        
        response(true, 'OTP sent to your email');
        break;
        
    case 'verify':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['email']) || !isset($data['otp'])) {
            response(false, 'Email and OTP are required');
        }
        
        $otps = getJson(OTP_FILE);
        $validOtp = null;
        
        foreach ($otps as $otpRecord) {
            if ($otpRecord['email'] === $data['email'] && $otpRecord['otp'] === $data['otp']) {
                if (time() - $otpRecord['created_at'] <= OTP_EXPIRY) {
                    $validOtp = $otpRecord;
                }
                break;
            }
        }
        
        if (!$validOtp) {
            response(false, 'Invalid or expired OTP');
        }
        
        $users = getJson(USERS_FILE);
        $newUser = [
            'id' => count($users) + 1,
            'name' => $validOtp['name'],
            'email' => $validOtp['email'],
            'password' => $validOtp['password'],
            'phone' => $validOtp['phone'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        $users[] = $newUser;
        saveJson(USERS_FILE, $users);
        
        $otps = array_filter($otps, fn($o) => $o['email'] !== $data['email']);
        saveJson(OTP_FILE, $otps);
        
        response(true, 'Registration successful');
        break;
        
    case 'login':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['email']) || !isset($data['password'])) {
            response(false, 'Email and password are required');
        }
        
        if ($data['email'] === ADMIN_USERNAME && $data['password'] === ADMIN_PASSWORD) {
            session_start();
            $_SESSION['user_id'] = 0;
            $_SESSION['user_name'] = 'Admin';
            $_SESSION['user_email'] = 'admin@appointment.com';
            $_SESSION['is_admin'] = true;
            response(true, 'Admin login successful', ['is_admin' => true]);
        }
        
        $users = getJson(USERS_FILE);
        $user = null;
        
        foreach ($users as $u) {
            if ($u['email'] === $data['email'] && $u['password'] === $data['password']) {
                $user = $u;
                break;
            }
        }
        
        if (!$user) {
            response(false, 'Invalid email or password');
        }
        
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['is_admin'] = false;
        
        response(true, 'Login successful', ['is_admin' => false]);
        break;
        
    case 'logout':
        session_start();
        session_destroy();
        response(true, 'Logged out successfully');
        break;
        
    case 'resend':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['email'])) {
            response(false, 'Email is required');
        }
        
        $otps = getJson(OTP_FILE);
        $otpRecord = null;
        
        foreach ($otps as $o) {
            if ($o['email'] === $data['email']) {
                $otpRecord = $o;
                break;
            }
        }
        
        if (!$otpRecord) {
            response(false, 'No pending registration found for this email');
        }
        
        if (time() - $otpRecord['created_at'] > OTP_EXPIRY) {
            $otps = array_filter($otps, fn($o) => $o['email'] !== $data['email']);
            saveJson(OTP_FILE, $otps);
            response(false, 'OTP expired. Please register again.');
        }
        
        $emailSent = sendOTPEmail($data['email'], $otpRecord['otp'], $otpRecord['name']);
        
        if (!$emailSent) {
            response(false, 'Failed to send OTP email');
        }
        
        response(true, 'OTP resent successfully');
        break;
        
    default:
        response(false, 'Invalid action');
}