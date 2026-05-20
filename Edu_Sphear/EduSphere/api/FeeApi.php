<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class FeeApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'structure') {
            return $this->getFeeStructure();
        }
        if ($sub === 'student' && $id) {
            return $this->getStudentFeeDetails($id);
        }
        if ($sub === 'receipt' && $id) {
            return $this->getReceiptDetails($id);
        }
        if ($sub === 'outstanding') {
            return $this->getOutstandingFees();
        }
        http_response_code(404);
        return ['success' => false, 'message' => 'Unknown endpoint'];
    }

    public function post($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'payment') {
            return $this->recordPayment();
        }
        http_response_code(404);
        return ['success' => false, 'message' => 'Unknown endpoint'];
    }

    private function getFeeStructure() {
        $classId = $_GET['class_id'] ?? null;
        if (!$classId) {
            http_response_code(422);
            return ['success' => false, 'message' => 'class_id is required'];
        }

        $structures = $this->db->query(
            "SELECT fs.*, c.name as class_name
             FROM fee_structures fs
             JOIN classes c ON fs.class_id = c.id
             WHERE fs.class_id = ? AND fs.is_active = 1
             ORDER BY fs.head_name ASC"
        )->bind(1, $classId)->resultSet();

        $total = 0;
        foreach ($structures as $s) {
            $total += $s->amount;
        }

        return [
            'success' => true,
            'data' => ['fee_structures' => $structures, 'total_fees' => $total],
            'message' => 'Fee structure retrieved',
        ];
    }

    private function getStudentFeeDetails($id) {
        $student = $this->db->query(
            "SELECT s.*, c.name as class_name FROM students s
             LEFT JOIN classes c ON s.class_id = c.id
             WHERE s.id = ? AND s.deleted_at IS NULL"
        )->bind(1, $id)->single();

        if (!$student) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Student not found'];
        }

        $feeStructures = $this->db->query(
            "SELECT * FROM fee_structures WHERE class_id = ? AND is_active = 1 ORDER BY head_name"
        )->bind(1, $student->class_id)->resultSet();

        $payments = $this->db->query(
            "SELECT fp.*, fs.head_name, fs.amount as fee_amount
             FROM fee_payments fp
             LEFT JOIN fee_structures fs ON fp.fee_structure_id = fs.id
             WHERE fp.student_id = ?
             ORDER BY fp.payment_date DESC"
        )->bind(1, $id)->resultSet();

        $totalDue = 0;
        foreach ($feeStructures as $fs) {
            $totalDue += $fs->amount;
        }

        $totalPaid = 0;
        foreach ($payments as $p) {
            if ($p->status === 'paid') $totalPaid += $p->amount;
        }

        $outstanding = $totalDue - $totalPaid;

        $concessions = $this->db->query(
            "SELECT * FROM fee_concessions WHERE student_id = ?"
        )->bind(1, $id)->resultSet();

        $concessionAmount = 0;
        foreach ($concessions as $c) {
            $concessionAmount += $c->amount;
        }

        return [
            'success' => true,
            'data' => [
                'student' => $student,
                'fee_structures' => $feeStructures,
                'payments' => $payments,
                'concessions' => $concessions,
                'total_due' => $totalDue,
                'total_paid' => $totalPaid,
                'total_concession' => $concessionAmount,
                'outstanding' => max(0, $outstanding - $concessionAmount),
            ],
            'message' => 'Fee details retrieved',
        ];
    }

    private function getReceiptDetails($id) {
        $receipt = $this->db->query(
            "SELECT fp.*, fs.head_name, CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.student_code, c.name as class_name
             FROM fee_payments fp
             LEFT JOIN fee_structures fs ON fp.fee_structure_id = fs.id
             JOIN students s ON fp.student_id = s.id
             LEFT JOIN classes c ON s.class_id = c.id
             WHERE fp.id = ?"
        )->bind(1, $id)->single();

        if (!$receipt) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Receipt not found'];
        }

        return [
            'success' => true,
            'data' => ['receipt' => $receipt],
            'message' => 'Receipt details retrieved',
        ];
    }

    private function getOutstandingFees() {
        $classId = $_GET['class_id'] ?? null;
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);

        $where = "WHERE s.deleted_at IS NULL AND s.status = 'active'";
        $params = [];

        if ($classId) {
            $where .= " AND s.class_id = ?";
            $params[] = $classId;
        }

        $countSql = "SELECT COUNT(DISTINCT s.id) as count FROM students s {$where}";
        $total = $this->db->query($countSql);
        foreach ($params as $i => $val) {
            $total->bind($i + 1, $val);
        }
        $totalItems = $total->single()->count;

        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $sql = "SELECT s.id, CONCAT(s.first_name, ' ', s.last_name) as student_name,
                       s.student_code, c.name as class_name
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                {$where}
                ORDER BY s.first_name ASC
                LIMIT ? OFFSET ?";

        $query = $this->db->query($sql);
        foreach ($params as $i => $val) {
            $query->bind($i + 1, $val);
        }
        $query->bind(count($params) + 1, $perPage, PDO::PARAM_INT);
        $query->bind(count($params) + 2, $offset, PDO::PARAM_INT);
        $students = $query->resultSet();

        $outstandingList = [];
        foreach ($students as $student) {
            $totalDue = $this->db->query(
                "SELECT COALESCE(SUM(amount), 0) as total FROM fee_structures WHERE class_id = ? AND is_active = 1"
            )->bind(1, $student->class_id ?? 0)->single()->total;

            $totalPaid = $this->db->query(
                "SELECT COALESCE(SUM(amount), 0) as total FROM fee_payments WHERE student_id = ? AND status = 'paid'"
            )->bind(1, $student->id)->single()->total;

            $concession = $this->db->query(
                "SELECT COALESCE(SUM(amount), 0) as total FROM fee_concessions WHERE student_id = ?"
            )->bind(1, $student->id)->single()->total;

            $outstanding = $totalDue - $totalPaid - $concession;
            if ($outstanding > 0) {
                $outstandingList[] = [
                    'student_id' => $student->id,
                    'student_name' => $student->student_name,
                    'student_code' => $student->student_code,
                    'class_name' => $student->class_name,
                    'total_due' => $totalDue,
                    'total_paid' => $totalPaid,
                    'concession' => $concession,
                    'outstanding' => $outstanding,
                ];
            }
        }

        return [
            'success' => true,
            'data' => ['outstanding' => $outstandingList, 'pagination' => $pagination],
            'message' => 'Outstanding fees retrieved',
        ];
    }

    private function recordPayment() {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) $data = $_POST;

        $required = ['student_id', 'amount', 'payment_date'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                http_response_code(422);
                return ['success' => false, 'message' => "Field '{$field}' is required"];
            }
        }

        $receiptNo = 'RCP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        $this->db->beginTransaction();
        $insertSql = "INSERT INTO fee_payments (student_id, fee_structure_id, receipt_no, amount, payment_date,
                       payment_mode, transaction_id, status, remarks, collected_by, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

        $query = $this->db->query($insertSql);
        $query->bind(1, $data['student_id']);
        $query->bind(2, $data['fee_structure_id'] ?? null);
        $query->bind(3, $receiptNo);
        $query->bind(4, $data['amount']);
        $query->bind(5, $data['payment_date']);
        $query->bind(6, $data['payment_mode'] ?? 'cash');
        $query->bind(7, $data['transaction_id'] ?? null);
        $query->bind(8, $data['status'] ?? 'paid');
        $query->bind(9, $data['remarks'] ?? null);
        $query->bind(10, $data['collected_by'] ?? Session::userId());

        if (!$query->execute()) {
            $this->db->rollback();
            http_response_code(500);
            return ['success' => false, 'message' => 'Failed to record payment'];
        }

        $paymentId = $this->db->lastInsertId();
        $this->db->commit();

        http_response_code(201);
        return [
            'success' => true,
            'data' => ['payment_id' => $paymentId, 'receipt_no' => $receiptNo],
            'message' => 'Payment recorded successfully',
        ];
    }
}
