<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class AttendanceApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'report') {
            return $this->getAttendanceReport();
        }
        if ($sub === 'today') {
            return $this->getTodaySummary();
        }
        if ($sub === 'student') {
            return $this->getStudentAttendance($id);
        }
        return $this->getAttendance();
    }

    public function post($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'mark' || (!$sub && !$id)) {
            return $this->markAttendance();
        }
        http_response_code(404);
        return ['success' => false, 'message' => 'Unknown endpoint'];
    }

    private function getAttendance() {
        $studentId = $_GET['student_id'] ?? null;
        $classId = $_GET['class_id'] ?? null;
        $date = $_GET['date'] ?? date('Y-m-d');
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);

        $where = "WHERE 1=1";
        $params = [];

        if ($studentId) {
            $where .= " AND a.student_id = ?";
            $params[] = $studentId;
        }
        if ($classId) {
            $where .= " AND a.class_id = ?";
            $params[] = $classId;
        }
        if ($date && $date !== 'all') {
            $where .= " AND a.date = ?";
            $params[] = $date;
        }
        if ($month && $date === 'all') {
            $where .= " AND MONTH(a.date) = ? AND YEAR(a.date) = ?";
            $params[] = $month;
            $params[] = $year ?: date('Y');
        }

        $countQuery = "SELECT COUNT(*) as count FROM attendance a {$where}";
        $total = $this->db->query($countQuery);
        foreach ($params as $i => $val) {
            $total->bind($i + 1, $val);
        }
        $totalItems = $total->single()->count;

        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $sql = "SELECT a.*, CONCAT(s.first_name, ' ', s.last_name) as student_name,
                       s.student_code, c.name as class_name
                FROM attendance a
                JOIN students s ON a.student_id = s.id
                LEFT JOIN classes c ON a.class_id = c.id
                {$where}
                ORDER BY a.date DESC, s.first_name ASC
                LIMIT ? OFFSET ?";

        $query = $this->db->query($sql);
        foreach ($params as $i => $val) {
            $query->bind($i + 1, $val);
        }
        $query->bind(count($params) + 1, $perPage, PDO::PARAM_INT);
        $query->bind(count($params) + 2, $offset, PDO::PARAM_INT);
        $attendance = $query->resultSet();

        return [
            'success' => true,
            'data' => ['attendance' => $attendance, 'pagination' => $pagination],
            'message' => 'Attendance retrieved',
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

        $attendance = $this->db->query(
            "SELECT * FROM attendance WHERE student_id = ? AND MONTH(date) = ? AND YEAR(date) = ? ORDER BY date DESC"
        )->bind(1, $id)->bind(2, $month)->bind(3, $year)->resultSet();

        $stats = $this->db->query(
            "SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = 'half_day' THEN 1 ELSE 0 END) as half_day
             FROM attendance WHERE student_id = ? AND MONTH(date) = ? AND YEAR(date) = ?"
        )->bind(1, $id)->bind(2, $month)->bind(3, $year)->single();

        return [
            'success' => true,
            'data' => ['attendance' => $attendance, 'stats' => $stats],
            'message' => 'Student attendance retrieved',
        ];
    }

    private function getAttendanceReport() {
        $classId = $_GET['class_id'] ?? null;
        $date = $_GET['date'] ?? date('Y-m-d');
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');

        if (!$classId) {
            http_response_code(422);
            return ['success' => false, 'message' => 'class_id is required'];
        }

        $students = $this->db->query(
            "SELECT s.id, s.first_name, s.last_name, s.student_code
             FROM students s WHERE s.class_id = ? AND s.deleted_at IS NULL
             ORDER BY s.first_name ASC"
        )->bind(1, $classId)->resultSet();

        $report = [];
        foreach ($students as $student) {
            $total = $this->db->query(
                "SELECT COUNT(*) as count FROM attendance WHERE student_id = ? AND MONTH(date) = ? AND YEAR(date) = ?"
            )->bind(1, $student->id)->bind(2, $month)->bind(3, $year)->single()->count;

            $present = $this->db->query(
                "SELECT COUNT(*) as count FROM attendance WHERE student_id = ? AND status = 'present' AND MONTH(date) = ? AND YEAR(date) = ?"
            )->bind(1, $student->id)->bind(2, $month)->bind(3, $year)->single()->count;

            $absent = $this->db->query(
                "SELECT COUNT(*) as count FROM attendance WHERE student_id = ? AND status = 'absent' AND MONTH(date) = ? AND YEAR(date) = ?"
            )->bind(1, $student->id)->bind(2, $month)->bind(3, $year)->single()->count;

            $late = $this->db->query(
                "SELECT COUNT(*) as count FROM attendance WHERE student_id = ? AND status = 'late' AND MONTH(date) = ? AND YEAR(date) = ?"
            )->bind(1, $student->id)->bind(2, $month)->bind(3, $year)->single()->count;

            $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;

            $report[] = [
                'student_id' => $student->id,
                'student_name' => $student->first_name . ' ' . $student->last_name,
                'student_code' => $student->student_code,
                'total_days' => $total,
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'percentage' => $percentage,
            ];
        }

        return [
            'success' => true,
            'data' => ['report' => $report, 'class_id' => $classId, 'month' => $month, 'year' => $year],
            'message' => 'Attendance report generated',
        ];
    }

    private function getTodaySummary() {
        $today = date('Y-m-d');

        $totalStudents = $this->db->query(
            "SELECT COUNT(*) as count FROM students WHERE deleted_at IS NULL AND status = 'active'"
        )->single()->count;

        $presentToday = $this->db->query(
            "SELECT COUNT(*) as count FROM attendance WHERE date = ? AND status = 'present'"
        )->bind(1, $today)->single()->count;

        $absentToday = $this->db->query(
            "SELECT COUNT(*) as count FROM attendance WHERE date = ? AND status = 'absent'"
        )->bind(1, $today)->single()->count;

        $lateToday = $this->db->query(
            "SELECT COUNT(*) as count FROM attendance WHERE date = ? AND status = 'late'"
        )->bind(1, $today)->single()->count;

        $notMarked = $totalStudents - $presentToday - $absentToday - $lateToday;

        $classWise = $this->db->query(
            "SELECT c.id, c.name,
                    COUNT(a.id) as marked,
                    SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent
             FROM classes c
             LEFT JOIN attendance a ON c.id = a.class_id AND a.date = ?
             GROUP BY c.id, c.name
             ORDER BY c.name"
        )->bind(1, $today)->resultSet();

        return [
            'success' => true,
            'data' => [
                'date' => $today,
                'total_students' => $totalStudents,
                'present' => $presentToday,
                'absent' => $absentToday,
                'late' => $lateToday,
                'not_marked' => max(0, $notMarked),
                'class_wise' => $classWise,
            ],
            'message' => 'Today\'s attendance summary',
        ];
    }

    private function markAttendance() {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) $data = $_POST;

        if (empty($data['class_id']) || empty($data['date'])) {
            http_response_code(422);
            return ['success' => false, 'message' => 'class_id and date are required'];
        }

        if (empty($data['attendance']) || !is_array($data['attendance'])) {
            http_response_code(422);
            return ['success' => false, 'message' => 'attendance array is required'];
        }

        $classId = $data['class_id'];
        $date = $data['date'];
        $subjectId = $data['subject_id'] ?? null;
        $teacherId = Session::userRole() == ROLE_TEACHER ? Session::userId() : ($data['teacher_id'] ?? null);

        $this->db->beginTransaction();

        $existing = $this->db->query("SELECT COUNT(*) as count FROM attendance WHERE class_id = ? AND date = ?")
            ->bind(1, $classId)->bind(2, $date)->single()->count;

        if ($existing > 0 && empty($data['overwrite'])) {
            $this->db->rollback();
            http_response_code(409);
            return ['success' => false, 'message' => 'Attendance already marked for this date. Use overwrite=true to replace.'];
        }

        if ($existing > 0) {
            $this->db->query("DELETE FROM attendance WHERE class_id = ? AND date = ?")
                ->bind(1, $classId)->bind(2, $date)->execute();
        }

        $insertSql = "INSERT INTO attendance (student_id, class_id, subject_id, teacher_id, date, status, remarks, created_at, updated_at)
                       VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

        $count = 0;
        foreach ($data['attendance'] as $record) {
            if (empty($record['student_id']) || empty($record['status'])) continue;
            $query = $this->db->query($insertSql);
            $query->bind(1, $record['student_id']);
            $query->bind(2, $classId);
            $query->bind(3, $subjectId);
            $query->bind(4, $teacherId);
            $query->bind(5, $date);
            $query->bind(6, $record['status']);
            $query->bind(7, $record['remarks'] ?? null);
            if ($query->execute()) $count++;
        }

        $this->db->commit();

        return [
            'success' => true,
            'data' => ['marked' => $count, 'class_id' => $classId, 'date' => $date],
            'message' => "Attendance marked for {$count} students",
        ];
    }
}
