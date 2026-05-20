<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

require_once 'database.php';
require_once 'mailer.php';

session_start();

$database = new Database();
$conn = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

if($method === 'GET') {
    $action = $_GET['action'] ?? '';
    
    if($action === 'getAllUsers') {
        $user_type = $_GET['user_type'] ?? 'all';
        
        if($user_type === 'visitors') {
            $stmt = $conn->query("SELECT id, user_type, full_name, email, phone, is_active, created_at FROM users WHERE user_type = 'visitor' ORDER BY created_at DESC");
        } else {
            $stmt = $conn->query("SELECT id, user_type, full_name, email, phone, is_active, created_at FROM users ORDER BY user_type, created_at DESC");
        }
        
        $users = [];
        while($row = $stmt->fetch()) {
            $users[] = $row;
        }
        
        http_response_code(200);
        echo json_encode($users);
        exit();
    }
    
    if($action === 'getDashboardStats') {
        $today = date('Y-m-d');
        
        $v = $conn->query("SELECT COUNT(*) as c FROM users WHERE user_type = 'visitor' AND is_active = 1")->fetch();
        $a = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE appointment_date = '$today' AND status != 'cancelled'")->fetch();
        $p = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE status = 'scheduled'")->fetch();
        $c = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE status = 'completed'")->fetch();
        
        http_response_code(200);
        echo json_encode([
            "total_visitors" => $v['c'],
            "today_appointments" => $a['c'],
            "pending_sessions" => $p['c'],
            "completed_sessions" => $c['c']
        ]);
        exit();
    }
    
    if($action === 'getUserDetails') {
        $id = $_GET['id'] ?? 0;
        
        $stmt = $conn->prepare("SELECT id, user_type, full_name, email, phone, is_active, created_at FROM users WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        $user = $stmt->fetch();
        
        http_response_code(200);
        echo json_encode($user);
        exit();
    }

    if($action === 'getPatientFullDetails') {
        $id = $_GET['id'] ?? 0;
        $stmt = $conn->prepare("SELECT id, user_type, full_name, email, phone, is_active, created_at FROM users WHERE id = :id AND user_type = 'visitor'");
        $stmt->execute([':id' => $id]);
        $patient = $stmt->fetch();
        if (!$patient) { http_response_code(404); echo json_encode(["message" => "Patient not found"]); exit(); }
        
        $appts = $conn->prepare("SELECT id, appointment_date, time_slot, status, notes, prescription FROM appointments WHERE visitor_id = :pid ORDER BY appointment_date DESC LIMIT 20");
        $appts->execute([':pid' => $id]);
        $patient['appointments'] = $appts->fetchAll();
        
        $treatments = $conn->prepare("SELECT pt.*, tc.name as category_name, tc.icon,
            (SELECT COUNT(*) FROM patient_treatment_steps WHERE patient_treatment_id = pt.id) as total_steps,
            (SELECT COUNT(*) FROM patient_treatment_steps WHERE patient_treatment_id = pt.id AND status = 'completed') as completed_steps,
            (SELECT COALESCE(SUM(tp.amount),0) FROM patient_treatment_steps pts JOIN treatment_protocols tp ON pts.protocol_id = tp.id WHERE pts.patient_treatment_id = pt.id) as total_amount,
            (SELECT COALESCE(SUM(pts.paid_amount),0) FROM patient_treatment_steps pts WHERE pts.patient_treatment_id = pt.id) as received_amount
            FROM patient_treatments pt JOIN treatment_categories tc ON pt.category_id = tc.id WHERE pt.patient_id = :pid ORDER BY pt.created_at DESC");
        $treatments->execute([':pid' => $id]);
        $patient['treatments'] = $treatments->fetchAll();
        
        $patient['total_appointments'] = count($patient['appointments']);
        $patient['completed_appointments'] = count(array_filter($patient['appointments'], function($a) { return $a['status'] === 'completed'; }));
        $patient['active_treatments'] = count(array_filter($patient['treatments'], function($t) { return $t['status'] === 'active'; }));
        
        echo json_encode($patient);
        exit();
    }
}

if($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $user_type = $data['user_type'] ?? 'visitor';
    $full_name = $data['full_name'] ?? '';
    $email = $data['email'] ?? '';
    $phone = $data['phone'] ?? '';
    
    if(empty($full_name) || empty($email)) {
        http_response_code(400);
        echo json_encode(["message" => "Missing required fields"]);
        exit();
    }
    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["message" => "Invalid email"]);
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
    
    $password = $data['auto_password'] ? bin2hex(random_bytes(4)) : 'Welcome@123';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (user_type, full_name, email, phone, password) VALUES (:user_type, :full_name, :email, :phone, :password)");
    $stmt->bindParam(":user_type", $user_type);
    $stmt->bindParam(":full_name", $full_name);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":phone", $phone);
    $stmt->bindParam(":password", $hashed_password);
    
    if($stmt->execute()) {
        $userId = $conn->lastInsertId();
        if($data['send_credentials']) {
            sendVipCredentials($email, $password);
        }
        
        http_response_code(201);
        echo json_encode(["message" => "User created", "success" => true, "password" => $password, "id" => $userId]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed"]);
    }
    exit();
}

if($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? 0;
    
    if(isset($data['is_active'])) {
        $stmt = $conn->prepare("UPDATE users SET is_active = :is_active WHERE id = :id");
        $stmt->bindParam(":is_active", $data['is_active']);
        $stmt->bindParam(":id", $id);
        
        if($stmt->execute()) {
            $user = $conn->prepare("SELECT email, full_name FROM users WHERE id = :id");
            $user->bindParam(":id", $id);
            $user->execute();
            $u = $user->fetch();
            
            sendAccountStatusNotification($u['email'], $u['full_name'], $data['is_active']);
            
            http_response_code(200);
            echo json_encode(["message" => "User status updated", "success" => true]);
        }
        exit();
    }
    
    if(!empty($data['new_password'])) {
        $hashed_password = password_hash($data['new_password'], PASSWORD_DEFAULT);
        
        if(isset($_SESSION['user_id']) && ($_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'superuser')) {
            $stmt = $conn->prepare("UPDATE users SET password = :password WHERE id = :id");
        } else {
            $stmt = $conn->prepare("UPDATE users SET password = :password WHERE id = :id AND id = :session_user_id");
            $stmt->bindParam(":session_user_id", $_SESSION['user_id']);
        }
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":id", $id);
        
        if($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Password changed", "success" => true]);
        }
        exit();
    }
    
    if(!empty($data['full_name'])) {
        $stmt = $conn->prepare("UPDATE users SET full_name = :full_name, phone = :phone WHERE id = :id");
        $stmt->bindParam(":full_name", $data['full_name']);
        $stmt->bindParam(":phone", $data['phone']);
        $stmt->bindParam(":id", $id);
        
        if($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "User updated", "success" => true]);
        }
        exit();
    }
}

if($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? 0;
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id AND user_type != 'admin'");
    $stmt->bindParam(":id", $id);
    
    if($stmt->execute()) {
        http_response_code(200);
        echo json_encode(["message" => "User deleted", "success" => true]);
    }
}
?>