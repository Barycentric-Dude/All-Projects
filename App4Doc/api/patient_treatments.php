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

if ($method === 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action === 'getPatientTreatments' && isset($_SESSION['user_id'])) {
        $pid = $_SESSION['user_id'];
        if ($_SESSION['user_type'] === 'admin' || $_SESSION['user_type'] === 'superuser') {
            $pid = $_GET['patient_id'] ?? $pid;
        }
        $stmt = $conn->prepare("SELECT pt.*, tc.name as category_name, tc.icon, 
            (SELECT COUNT(*) FROM patient_treatment_steps WHERE patient_treatment_id = pt.id) as total_steps,
            (SELECT COUNT(*) FROM patient_treatment_steps WHERE patient_treatment_id = pt.id AND status = 'completed') as completed_steps,
            (SELECT SUM(paid_amount) FROM patient_treatment_steps WHERE patient_treatment_id = pt.id) as received_amount
            FROM patient_treatments pt 
            JOIN treatment_categories tc ON pt.category_id = tc.id 
            WHERE pt.patient_id = :pid ORDER BY pt.created_at DESC");
        $stmt->execute([':pid' => $pid]);
        echo json_encode($stmt->fetchAll());
        exit();
    }

    if ($action === 'getSteps') {
        $tid = $_GET['treatment_id'] ?? 0;
        $stmt = $conn->prepare("SELECT pts.*, tp.step_name, tp.step_number, tp.description, tp.amount 
            FROM patient_treatment_steps pts 
            JOIN treatment_protocols tp ON pts.protocol_id = tp.id 
            WHERE pts.patient_treatment_id = :tid ORDER BY tp.step_number");
        $stmt->execute([':tid' => $tid]);
        $steps = $stmt->fetchAll();
        $isPatient = !isset($_SESSION['user_type']) || $_SESSION['user_type'] === 'visitor';
        if ($isPatient) {
            foreach ($steps as &$s) { $s['amount'] = 0; $s['paid_amount'] = 0; }
        }
        echo json_encode($steps);
        exit();
    }

    if ($action === 'getByAppointment') {
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
            http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
        }
        $aid = $_GET['appointment_id'] ?? 0;
        $stmt = $conn->prepare("SELECT pt.* FROM patient_treatments pt WHERE pt.appointment_id = :aid LIMIT 1");
        $stmt->execute([':aid' => $aid]);
        $treatment = $stmt->fetch();
        if ($treatment) {
            $sStmt = $conn->prepare("SELECT pts.*, tp.step_name, tp.step_number, tp.description, tp.amount 
                FROM patient_treatment_steps pts 
                JOIN treatment_protocols tp ON pts.protocol_id = tp.id 
                WHERE pts.patient_treatment_id = :tid ORDER BY tp.step_number");
            $sStmt->execute([':tid' => $treatment['id']]);
            $treatment['steps'] = $sStmt->fetchAll();
            $treatment['total_amount'] = array_sum(array_map(function($s) { return floatval($s['amount']); }, $treatment['steps']));
            $treatment['received_amount'] = array_sum(array_map(function($s) { return floatval($s['paid_amount']); }, $treatment['steps']));
        }
        echo json_encode($treatment ?: null);
        exit();
    }

    if ($action === 'getAllTreatments') {
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
            http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
        }
        $stmt = $conn->query("SELECT pt.*, tc.name as category_name, u.full_name as patient_name, u.email as patient_email, u.phone as patient_phone,
            (SELECT COUNT(*) FROM patient_treatment_steps WHERE patient_treatment_id = pt.id) as total_steps,
            (SELECT COUNT(*) FROM patient_treatment_steps WHERE patient_treatment_id = pt.id AND status = 'completed') as completed_steps,
            (SELECT COALESCE(SUM(tp.amount),0) FROM patient_treatment_steps pts JOIN treatment_protocols tp ON pts.protocol_id = tp.id WHERE pts.patient_treatment_id = pt.id) as total_amount,
            (SELECT COALESCE(SUM(pts.paid_amount),0) FROM patient_treatment_steps pts WHERE pts.patient_treatment_id = pt.id) as received_amount
            FROM patient_treatments pt 
            JOIN treatment_categories tc ON pt.category_id = tc.id 
            JOIN users u ON pt.patient_id = u.id 
            ORDER BY pt.created_at DESC");
        echo json_encode($stmt->fetchAll());
        exit();
    }

    if ($action === 'getFinanceStats') {
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
            http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
        }
        $totalReceivable = $conn->query("SELECT COALESCE(SUM(tp.amount),0) FROM patient_treatment_steps pts JOIN treatment_protocols tp ON pts.protocol_id = tp.id WHERE pts.status != 'skipped'")->fetchColumn();
        $totalReceived = $conn->query("SELECT COALESCE(SUM(paid_amount),0) FROM patient_treatment_steps")->fetchColumn();
        $pendingCount = $conn->query("SELECT COUNT(*) FROM patient_treatments WHERE status = 'active'")->fetchColumn();
        echo json_encode([
            'total_receivable' => floatval($totalReceivable),
            'total_received' => floatval($totalReceived),
            'balance' => floatval($totalReceivable) - floatval($totalReceived),
            'active_treatments' => intval($pendingCount)
        ]);
        exit();
    }

    if ($action === 'getFinanceByCategory') {
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
            http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
        }
        $stmt = $conn->query("SELECT tc.id, tc.name,
            COUNT(DISTINCT pt.patient_id) as patient_count,
            COUNT(DISTINCT pt.id) as treatment_count,
            COALESCE(SUM(tp.amount),0) as total_receivable,
            COALESCE(SUM(pts.paid_amount),0) as total_received
            FROM treatment_categories tc
            LEFT JOIN patient_treatments pt ON pt.category_id = tc.id
            LEFT JOIN patient_treatment_steps pts ON pts.patient_treatment_id = pt.id AND pts.status != 'skipped'
            LEFT JOIN treatment_protocols tp ON pts.protocol_id = tp.id
            GROUP BY tc.id, tc.name
            ORDER BY tc.name");
        echo json_encode($stmt->fetchAll());
        exit();
    }

    if ($action === 'getFinanceByCategoryPatients') {
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser')) {
            http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
        }
        $cid = intval($_GET['category_id'] ?? 0);
        if (!$cid) { http_response_code(400); echo json_encode(["message" => "category_id required"]); exit(); }
        $stmt = $conn->prepare("SELECT u.id, u.full_name, u.email, u.phone, u.created_at,
            pt.id as treatment_id, pt.status as treatment_status, pt.created_at as treatment_date,
            (SELECT COALESCE(SUM(tp.amount),0) FROM patient_treatment_steps pts JOIN treatment_protocols tp ON pts.protocol_id = tp.id WHERE pts.patient_treatment_id = pt.id AND pts.status != 'skipped') as total_receivable,
            (SELECT COALESCE(SUM(pts.paid_amount),0) FROM patient_treatment_steps pts WHERE pts.patient_treatment_id = pt.id) as total_received
            FROM patient_treatments pt
            JOIN users u ON pt.patient_id = u.id
            WHERE pt.category_id = :cid
            ORDER BY u.full_name");
        $stmt->execute([':cid' => $cid]);
        echo json_encode($stmt->fetchAll());
        exit();
    }

    http_response_code(400);
    echo json_encode(["message" => "Invalid action"]);
    exit();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Not authenticated"]);
    exit();
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $_GET['action'] ?? '';

    if ($action === 'assignTreatment') {
        if ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'superuser') {
            http_response_code(403); echo json_encode(["message" => "Access denied"]); exit();
        }
        $conn->beginTransaction();
        $stmt = $conn->prepare("INSERT INTO patient_treatments (patient_id, category_id, appointment_id, diagnosis_notes, status) VALUES (:pid, :cid, :aid, :notes, 'active')");
        $stmt->execute([':pid' => $data['patient_id'], ':cid' => $data['category_id'], ':aid' => $data['appointment_id'] ?? null, ':notes' => $data['diagnosis_notes'] ?? '']);
        $tid = $conn->lastInsertId();
        $pStmt = $conn->prepare("SELECT id FROM treatment_protocols WHERE category_id = :cid AND is_active = 1 ORDER BY step_number");
        $pStmt->execute([':cid' => $data['category_id']]);
        $insStmt = $conn->prepare("INSERT INTO patient_treatment_steps (patient_treatment_id, protocol_id) VALUES (:tid, :pid)");
        while ($p = $pStmt->fetch()) {
            $insStmt->execute([':tid' => $tid, ':pid' => $p['id']]);
        }
        $conn->commit();
        echo json_encode(["success" => true, "treatment_id" => $tid]);
        exit();
    }

    if ($action === 'updateStep') {
        $stmt = $conn->prepare("UPDATE patient_treatment_steps SET status=:status, paid_amount=:amt, completed_at=NOW(), notes=:notes WHERE id=:id");
        $stmt->execute([':status' => $data['status'] ?? 'completed', ':amt' => $data['paid_amount'] ?? 0, ':notes' => $data['notes'] ?? '', ':id' => $data['step_id']]);
        $rStmt = $conn->query("SELECT COUNT(*) FROM patient_treatment_steps WHERE patient_treatment_id = (SELECT patient_treatment_id FROM patient_treatment_steps WHERE id = {$data['step_id']}) AND status != 'completed'");
        if ($rStmt->fetchColumn() == 0) {
            $conn->exec("UPDATE patient_treatments SET status = 'completed' WHERE id = (SELECT patient_treatment_id FROM patient_treatment_steps WHERE id = {$data['step_id']})");
        }
        echo json_encode(["success" => true]);
        exit();
    }

    if ($action === 'cancelTreatment') {
        $stmt = $conn->prepare("UPDATE patient_treatments SET status='cancelled' WHERE id=:id");
        $stmt->execute([':id' => $data['treatment_id']]);
        echo json_encode(["success" => true]);
        exit();
    }

    http_response_code(400);
    echo json_encode(["message" => "Invalid action"]);
    exit();
}
