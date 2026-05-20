<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class StudentApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($id && $sub) {
            switch ($sub) {
                case 'attendance': return $this->getStudentAttendance($id);
                case 'fees': return $this->getStudentFees($id);
                case 'results': return $this->getStudentResults($id);
                case 'timetable': return $this->getStudentTimetable($id);
                default:
                    http_response_code(404);
                    return ['success' => false, 'message' => 'Unknown endpoint'];
            }
        }
        if ($id) {
            return $this->getStudentDetail($id);
        }
        return $this->listStudents();
    }

    public function post($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($id || $sub) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Unknown endpoint'];
        }
        return $this->createStudent();
    }

    private function listStudents() {
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);
        $search = $_GET['search'] ?? '';
        $classId = $_GET['class_id'] ?? '';
        $status = $_GET['status'] ?? '';

        $where = "WHERE s.deleted_at IS NULL";
        $params = [];

        if ($search) {
            $where .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR s.student_code LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
        }
        if ($classId) {
            $where .= " AND s.class_id = ?";
            $params[] = $classId;
        }
        if ($status) {
            $where .= " AND s.status = ?";
            $params[] = $status;
        }

        $countQuery = "SELECT COUNT(*) as count FROM students s {$where}";
        $total = $this->db->query($countQuery);
        foreach ($params as $i => $val) {
            $total->bind($i + 1, $val);
        }
        $totalItems = $total->single()->count;

        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $sql = "SELECT s.*, c.name as class_name, d.name as division_name
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN divisions d ON s.division_id = d.id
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

        return [
            'success' => true,
            'data' => ['students' => $students, 'pagination' => $pagination],
            'message' => 'Students retrieved successfully',
        ];
    }

    private function getStudentDetail($id) {
        $sql = "SELECT s.*, c.name as class_name, d.name as division_name,
                       CONCAT(s.first_name, ' ', s.last_name) as full_name
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN divisions d ON s.division_id = d.id
                WHERE s.id = ? AND s.deleted_at IS NULL";
        $student = $this->db->query($sql)->bind(1, $id)->single();

        if (!$student) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Student not found'];
        }

        $guardian = $this->db->query(
            "SELECT * FROM guardians WHERE student_id = ? LIMIT 1"
        )->bind(1, $id)->single();

        return [
            'success' => true,
            'data' => ['student' => $student, 'guardian' => $guardian],
            'message' => 'Student details retrieved',
        ];
    }

    private function getStudentAttendance($id) {
        $student = $this->db->query("SELECT id FROM students WHERE id = ? AND deleted_at IS NULL")->bind(1, $id)->single();
        if (!$student) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Student not found'];
        }

        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');
        $limit = intval($_GET['limit'] ?? 0);

        $sql = "SELECT a.*, DATE(a.date) as attendance_date, a.status
                FROM attendance a
                WHERE a.student_id = ? AND MONTH(a.date) = ? AND YEAR(a.date) = ?
                ORDER BY a.date DESC";
        $params = [$id, $month, $year];

        if ($limit) {
            $sql = "SELECT a.*, DATE(a.date) as attendance_date, a.status
                    FROM attendance a
                    WHERE a.student_id = ?
                    ORDER BY a.date DESC LIMIT ?";
            $params = [$id, $limit];
        }

        $query = $this->db->query($sql);
        foreach ($params as $i => $val) {
            $query->bind($i + 1, $val);
        }
        $attendance = $query->resultSet();

        $stats = $this->db->query(
            "SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = 'half_day' THEN 1 ELSE 0 END) as half_day
             FROM attendance
             WHERE student_id = ? AND MONTH(date) = ? AND YEAR(date) = ?"
        )->bind(1, $id)->bind(2, $month)->bind(3, $year)->single();

        return [
            'success' => true,
            'data' => [
                'attendance' => $attendance,
                'stats' => $stats,
                'month' => $month,
                'year' => $year,
            ],
            'message' => 'Attendance retrieved',
        ];
    }

    private function getStudentFees($id) {
        $student = $this->db->query("SELECT id, first_name, last_name, class_id FROM students WHERE id = ? AND deleted_at IS NULL")->bind(1, $id)->single();
        if (!$student) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Student not found'];
        }

        $feeStructure = $this->db->query(
            "SELECT * FROM fee_structures WHERE class_id = ? AND is_active = 1"
        )->bind(1, $student->class_id)->resultSet();

        $payments = $this->db->query(
            "SELECT fp.*, fs.head_name FROM fee_payments fp
             LEFT JOIN fee_structures fs ON fp.fee_structure_id = fs.id
             WHERE fp.student_id = ? ORDER BY fp.payment_date DESC"
        )->bind(1, $id)->resultSet();

        $totalDue = $this->db->query(
            "SELECT COALESCE(SUM(fs.amount), 0) as total
             FROM fee_structures fs
             WHERE fs.class_id = ? AND fs.is_active = 1"
        )->bind(1, $student->class_id)->single();

        $totalPaid = $this->db->query(
            "SELECT COALESCE(SUM(fp.amount), 0) as total
             FROM fee_payments fp WHERE fp.student_id = ? AND fp.status = 'paid'"
        )->bind(1, $id)->single();

        $outstanding = $totalDue->total - $totalPaid->total;

        return [
            'success' => true,
            'data' => [
                'fee_structure' => $feeStructure,
                'payments' => $payments,
                'total_due' => $totalDue->total,
                'total_paid' => $totalPaid->total,
                'outstanding' => max(0, $outstanding),
            ],
            'message' => 'Fee details retrieved',
        ];
    }

    private function getStudentResults($id) {
        $student = $this->db->query("SELECT id, first_name, last_name FROM students WHERE id = ? AND deleted_at IS NULL")->bind(1, $id)->single();
        if (!$student) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Student not found'];
        }

        $results = $this->db->query(
            "SELECT er.*, e.title as exam_name, e.exam_type, s.name as subject_name,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name
             FROM exam_results er
             JOIN exams e ON er.exam_id = e.id
             JOIN subjects s ON er.subject_id = s.id
             LEFT JOIN teachers t ON er.teacher_id = t.id
             WHERE er.student_id = ?
             ORDER BY e.exam_date DESC, s.name ASC"
        )->bind(1, $id)->resultSet();

        $grouped = [];
        foreach ($results as $r) {
            $grouped[$r->exam_id]['exam_name'] = $r->exam_name;
            $grouped[$r->exam_id]['exam_type'] = $r->exam_type;
            $grouped[$r->exam_id]['subjects'][] = $r;
        }

        return [
            'success' => true,
            'data' => ['results' => $results, 'grouped' => $grouped],
            'message' => 'Results retrieved',
        ];
    }

    private function getStudentTimetable($id) {
        $student = $this->db->query("SELECT id, class_id, division_id FROM students WHERE id = ? AND deleted_at IS NULL")->bind(1, $id)->single();
        if (!$student) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Student not found'];
        }

        $timetable = $this->db->query(
            "SELECT tt.*, s.name as subject_name, s.code as subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                    r.room_number
             FROM timetables tt
             JOIN subjects s ON tt.subject_id = s.id
             LEFT JOIN teachers t ON tt.teacher_id = t.id
             LEFT JOIN rooms r ON tt.room_id = r.id
             WHERE tt.class_id = ? AND (tt.division_id = ? OR tt.division_id IS NULL)
             ORDER BY FIELD(tt.day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), tt.start_time"
        )->bind(1, $student->class_id)->bind(2, $student->division_id)->resultSet();

        return [
            'success' => true,
            'data' => ['timetable' => $timetable],
            'message' => 'Timetable retrieved',
        ];
    }

    private function createStudent() {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) $data = $_POST;

        $required = ['first_name', 'last_name', 'class_id', 'gender', 'dob'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                http_response_code(422);
                return ['success' => false, 'message' => "Field '{$field}' is required"];
            }
        }

        $studentCode = generateStudentId(date('Y'), $data['class_id']);
        $password = DEFAULT_PASSWORD;

        $this->db->beginTransaction();

        $insertSql = "INSERT INTO students (student_code, first_name, last_name, class_id, division_id,
                       gender, dob, blood_group, religion, caste, nationality, mother_tongue,
                       address, city, state, pin_code, phone, email, father_name, mother_name,
                       father_phone, mother_phone, father_occupation, mother_occupation,
                       guardian_name, guardian_relation, guardian_phone, guardian_email,
                       admission_date, status, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

        $query = $this->db->query($insertSql);
        $query->bind(1, $studentCode);
        $query->bind(2, $data['first_name']);
        $query->bind(3, $data['last_name']);
        $query->bind(4, $data['class_id']);
        $query->bind(5, $data['division_id'] ?? null);
        $query->bind(6, $data['gender']);
        $query->bind(7, $data['dob']);
        $query->bind(8, $data['blood_group'] ?? null);
        $query->bind(9, $data['religion'] ?? null);
        $query->bind(10, $data['caste'] ?? null);
        $query->bind(11, $data['nationality'] ?? null);
        $query->bind(12, $data['mother_tongue'] ?? null);
        $query->bind(13, $data['address'] ?? null);
        $query->bind(14, $data['city'] ?? null);
        $query->bind(15, $data['state'] ?? null);
        $query->bind(16, $data['pin_code'] ?? null);
        $query->bind(17, $data['phone'] ?? null);
        $query->bind(18, $data['email'] ?? null);
        $query->bind(19, $data['father_name'] ?? null);
        $query->bind(20, $data['mother_name'] ?? null);
        $query->bind(21, $data['father_phone'] ?? null);
        $query->bind(22, $data['mother_phone'] ?? null);
        $query->bind(23, $data['father_occupation'] ?? null);
        $query->bind(24, $data['mother_occupation'] ?? null);
        $query->bind(25, $data['guardian_name'] ?? null);
        $query->bind(26, $data['guardian_relation'] ?? null);
        $query->bind(27, $data['guardian_phone'] ?? null);
        $query->bind(28, $data['guardian_email'] ?? null);
        $query->bind(29, $data['admission_date'] ?? date('Y-m-d'));
        $query->bind(30, $data['status'] ?? 'active');

        if (!$query->execute()) {
            $this->db->rollback();
            http_response_code(500);
            return ['success' => false, 'message' => 'Failed to create student'];
        }

        $studentId = $this->db->lastInsertId();

        $userCheck = $this->db->query("SELECT id FROM users WHERE email = ?")->bind(1, $data['email'])->single();
        if (!$userCheck && !empty($data['email'])) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $this->db->query(
                "INSERT INTO users (email, password, role_id, student_id, status, created_at, updated_at)
                 VALUES (?, ?, ?, ?, 'active', NOW(), NOW())"
            )->bind(1, $data['email'])->bind(2, $hashed)->bind(3, ROLE_STUDENT)->bind(4, $studentId)->execute();
        }

        $this->db->commit();

        http_response_code(201);
        return [
            'success' => true,
            'data' => ['id' => $studentId, 'student_code' => $studentCode],
            'message' => 'Student created successfully',
        ];
    }
}
