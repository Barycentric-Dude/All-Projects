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
    
    if($action === 'getSlots') {
        $date = $_GET['date'] ?? date('Y-m-d');
        
        $stmt = $conn->prepare("SELECT id, visitor_id, booking_type, appointment_date, time_slot, status 
                     FROM appointments WHERE appointment_date = :date AND status != 'cancelled' ORDER BY time_slot");
        $stmt->bindParam(":date", $date);
        $stmt->execute();
        
        $slots = [];
        while($row = $stmt->fetch()) {
            $slots[] = [
                "id" => $row['id'],
                "visitor_id" => $row['visitor_id'],
                "booking_type" => $row['booking_type'],
                "time" => $row['time_slot'],
                "status" => $row['status']
            ];
        }
        
        http_response_code(200);
        echo json_encode($slots);
        exit();
    }
    
    if($action === 'getTodayAppointments') {
        $today = date('Y-m-d');
        
        $stmt = $conn->prepare("SELECT a.id, a.appointment_date, a.time_slot, a.status, a.booking_type,
                             u.full_name, u.email, u.phone
                     FROM appointments a
                     JOIN users u ON a.visitor_id = u.id
                     WHERE a.appointment_date = :today AND a.status != 'cancelled'
                     ORDER BY a.time_slot");
        $stmt->bindParam(":today", $today);
        $stmt->execute();
        
        $appointments = [];
        while($row = $stmt->fetch()) {
            $appointments[] = $row;
        }
        
        http_response_code(200);
        echo json_encode($appointments);
        exit();
    }
    
    if($action === 'getAllAppointments') {
        $stmt = $conn->query("SELECT a.id, a.appointment_date, a.time_slot, a.status, a.booking_type, a.next_appointment_date, a.next_time_slot,
                             u.full_name, u.email, u.phone, a.visitor_id
                     FROM appointments a
                     JOIN users u ON a.visitor_id = u.id
                     ORDER BY a.appointment_date DESC, a.time_slot");
        
        $appointments = [];
        while($row = $stmt->fetch()) {
            $appointments[] = $row;
        }
        
        http_response_code(200);
        echo json_encode($appointments);
        exit();
    }
    
    if($action === 'getAppointmentDetails') {
        $id = $_GET['id'] ?? 0;
        
        $stmt = $conn->prepare("SELECT a.*, u.full_name, u.email, u.phone, u.phone
                     FROM appointments a
                     JOIN users u ON a.visitor_id = u.id
                     WHERE a.id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        $appointment = $stmt->fetch();
        
        http_response_code(200);
        echo json_encode($appointment);
        exit();
    }

    if($action === 'getPatientAppointments') {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(["message" => "Not authenticated"]);
            exit();
        }
        $uid = $_SESSION['user_id'];
        
        $stmt = $conn->prepare("SELECT a.id, a.appointment_date, a.time_slot, a.status, a.booking_type,
                             a.notes, a.prescription, a.psychological_analysis,
                             a.next_appointment_date, a.next_time_slot,
                             u.full_name, u.email, u.phone, a.visitor_id
                     FROM appointments a
                     JOIN users u ON a.visitor_id = u.id
                     WHERE a.visitor_id = :uid
                     ORDER BY a.appointment_date DESC, a.time_slot DESC");
        $stmt->bindParam(":uid", $uid);
        $stmt->execute();
        
        echo json_encode($stmt->fetchAll());
        exit();
    }
}

if($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $date = $data['date'] ?? '';
    $time_slot = $data['time_slot'] ?? '';
    $visitor_id = $_SESSION['user_id'] ?? $data['visitor_id'] ?? 0;
    $booking_type = $data['booking_type'] ?? 'visitor';
    
    if(empty($date) || empty($time_slot)) {
        http_response_code(400);
        echo json_encode(["message" => "Missing date or time"]);
        exit();
    }
    
    $check = $conn->prepare("SELECT id FROM appointments WHERE appointment_date = :date AND time_slot = :time_slot AND status != 'cancelled'");
    $check->bindParam(":date", $date);
    $check->bindParam(":time_slot", $time_slot);
    $check->execute();
    
    if($check->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(["message" => "Slot already booked"]);
        exit();
    }
    
    $booked_by = $_SESSION['user_id'] ?? null;
    
    $stmt = $conn->prepare("INSERT INTO appointments (visitor_id, booked_by, booking_type, appointment_date, time_slot) 
                  VALUES (:visitor_id, :booked_by, :booking_type, :date, :time_slot)");
    $stmt->bindParam(":visitor_id", $visitor_id);
    $stmt->bindParam(":booked_by", $booked_by);
    $stmt->bindParam(":booking_type", $booking_type);
    $stmt->bindParam(":date", $date);
    $stmt->bindParam(":time_slot", $time_slot);
    
    if($stmt->execute()) {
        $patient = $conn->prepare("SELECT full_name, phone FROM users WHERE id = :id");
        $patient->bindParam(":id", $visitor_id);
        $patient->execute();
        $p = $patient->fetch();
        $patient_name = $p['full_name'] ?? 'Patient';
        $patient_phone = $p['phone'] ?? '';
        
        $admin_emails = ['udaykarve@gmail.com', 'karveUdayRavindra@gmail.com'];
        sendAppointmentNotification($admin_emails, $patient_name, $date, $time_slot);
        
        require_once 'whatsapp.php';
        $ws = $conn->query("SELECT setting_key, setting_value FROM clinic_settings WHERE setting_key IN ('whatsapp_number','whatsapp_notify')");
        $wa_settings = [];
        while ($w = $ws->fetch()) $wa_settings[$w['setting_key']] = $w['setting_value'];
        if (!empty($wa_settings['whatsapp_number']) && ($wa_settings['whatsapp_notify'] ?? '0') === '1') {
            sendAppointmentAlert($wa_settings['whatsapp_number'], $patient_name, $patient_phone, $date, $time_slot);
        }
        
        http_response_code(201);
        echo json_encode(["message" => "Appointment booked successfully", "success" => true]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to book appointment"]);
    }
    exit();
}

if($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? 0;
    
    if(!empty($data['status'])) {
        $stmt = $conn->prepare("UPDATE appointments SET status = :status WHERE id = :id");
        $stmt->bindParam(":status", $data['status']);
        $stmt->bindParam(":id", $id);
        
        if($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Status updated", "success" => true]);
        }
        exit();
    }
    
    if(!empty($data['notes'])) {
        $stmt = $conn->prepare("UPDATE appointments SET 
                  notes = :notes,
                  psychological_analysis = :psychological_analysis,
                  prescription = :prescription,
                  next_appointment_date = :next_date,
                  next_time_slot = :next_slot,
                  treatment_category_id = :tcid
                  WHERE id = :id");
        $stmt->bindParam(":notes", $data['notes']);
        $stmt->bindParam(":psychological_analysis", $data['psychological_analysis']);
        $stmt->bindParam(":prescription", $data['prescription']);
        $stmt->bindParam(":next_date", $data['next_appointment_date']);
        $stmt->bindParam(":next_slot", $data['next_time_slot']);
        $tcid = !empty($data['treatment_category_id']) ? intval($data['treatment_category_id']) : null;
        $stmt->bindParam(":tcid", $tcid);
        $stmt->bindParam(":id", $id);
        
        // Auto-assign treatment plan if a category was selected
        if (!empty($data['treatment_category_id'])) {
            $categoryId = intval($data['treatment_category_id']);
            $apt = $conn->prepare("SELECT visitor_id FROM appointments WHERE id = :id");
            $apt->execute([':id' => $id]);
            $row = $apt->fetch();
            if ($row) {
                $patientId = $row['visitor_id'];
                // Check if patient already has an active treatment for this category
                $existing = $conn->prepare("SELECT id FROM patient_treatments WHERE patient_id = :pid AND category_id = :cid AND status = 'active'");
                $existing->execute([':pid' => $patientId, ':cid' => $categoryId]);
                if (!$existing->fetch()) {
                    $conn->beginTransaction();
                    $ins = $conn->prepare("INSERT INTO patient_treatments (patient_id, category_id, appointment_id, diagnosis_notes, status) VALUES (:pid, :cid, :aid, :notes, 'active')");
                    $ins->execute([':pid' => $patientId, ':cid' => $categoryId, ':aid' => $id, ':notes' => $data['prescription'] ?? '']);
                    $tid = $conn->lastInsertId();
                    $pStmt = $conn->prepare("SELECT id FROM treatment_protocols WHERE category_id = :cid AND is_active = 1 ORDER BY step_number");
                    $pStmt->execute([':cid' => $categoryId]);
                    $insStmt = $conn->prepare("INSERT INTO patient_treatment_steps (patient_treatment_id, protocol_id) VALUES (:tid, :pid)");
                    while ($p = $pStmt->fetch()) {
                        $insStmt->execute([':tid' => $tid, ':pid' => $p['id']]);
                    }
                    $conn->commit();
                }
            }
        }
        
        if($stmt->execute() && !empty($data['next_appointment_date']) && !empty($data['next_time_slot'])) {
            $apt = $conn->prepare("SELECT visitor_id, booked_by FROM appointments WHERE id = :id");
            $apt->bindParam(":id", $id);
            $apt->execute();
            $visitor = $apt->fetch();
            
            $check = $conn->prepare("SELECT id FROM appointments WHERE appointment_date = :date AND time_slot = :time_slot AND status != 'cancelled'");
            $check->bindParam(":date", $data['next_appointment_date']);
            $check->bindParam(":time_slot", $data['next_time_slot']);
            $check->execute();
            
            if($check->rowCount() == 0) {
                $auto = $conn->prepare("INSERT INTO appointments (visitor_id, booked_by, booking_type, appointment_date, time_slot, status) 
                             VALUES (:visitor_id, :booked_by, 'auto', :date, :time_slot, 'scheduled')");
                $auto->bindParam(":visitor_id", $visitor['visitor_id']);
                $auto->bindParam(":booked_by", $visitor['booked_by']);
                $auto->bindParam(":date", $data['next_appointment_date']);
                $auto->bindParam(":time_slot", $data['next_time_slot']);
                $auto->execute();
            }
            
            http_response_code(200);
            echo json_encode(["message" => "Notes saved and next appointment auto-booked", "success" => true]);
        } else {
            http_response_code(200);
            echo json_encode(["message" => "Notes saved", "success" => true]);
        }
        exit();
    }
}
?>