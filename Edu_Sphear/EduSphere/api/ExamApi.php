<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class ExamApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'schedule') {
            return $this->getExamSchedule();
        }
        if ($id && $sub === 'results') {
            return $this->getExamResults($id);
        }
        if ($id) {
            return $this->getExamDetail($id);
        }
        return $this->listExams();
    }

    private function listExams() {
        $classId = $_GET['class_id'] ?? null;
        $type = $_GET['type'] ?? null;
        $status = $_GET['status'] ?? null;
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);

        $where = "WHERE 1=1";
        $params = [];

        if ($classId) {
            $where .= " AND e.class_id = ?";
            $params[] = $classId;
        }
        if ($type) {
            $where .= " AND e.exam_type = ?";
            $params[] = $type;
        }
        if ($status) {
            $where .= " AND e.status = ?";
            $params[] = $status;
        }

        $countQuery = "SELECT COUNT(*) as count FROM exams e {$where}";
        $total = $this->db->query($countQuery);
        foreach ($params as $i => $val) {
            $total->bind($i + 1, $val);
        }
        $totalItems = $total->single()->count;

        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $sql = "SELECT e.*, c.name as class_name
                FROM exams e
                LEFT JOIN classes c ON e.class_id = c.id
                {$where}
                ORDER BY e.exam_date DESC
                LIMIT ? OFFSET ?";

        $query = $this->db->query($sql);
        foreach ($params as $i => $val) {
            $query->bind($i + 1, $val);
        }
        $query->bind(count($params) + 1, $perPage, PDO::PARAM_INT);
        $query->bind(count($params) + 2, $offset, PDO::PARAM_INT);
        $exams = $query->resultSet();

        return [
            'success' => true,
            'data' => ['exams' => $exams, 'pagination' => $pagination],
            'message' => 'Exams retrieved',
        ];
    }

    private function getExamDetail($id) {
        $exam = $this->db->query(
            "SELECT e.*, c.name as class_name FROM exams e
             LEFT JOIN classes c ON e.class_id = c.id
             WHERE e.id = ?"
        )->bind(1, $id)->single();

        if (!$exam) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Exam not found'];
        }

        $subjects = $this->db->query(
            "SELECT es.*, s.name as subject_name, s.code as subject_code
             FROM exam_subjects es
             JOIN subjects s ON es.subject_id = s.id
             WHERE es.exam_id = ?
             ORDER BY es.exam_date, es.start_time"
        )->bind(1, $id)->resultSet();

        $studentCount = $this->db->query(
            "SELECT COUNT(DISTINCT student_id) as count FROM exam_results WHERE exam_id = ?"
        )->bind(1, $id)->single()->count;

        return [
            'success' => true,
            'data' => [
                'exam' => $exam,
                'subjects' => $subjects,
                'student_count' => $studentCount,
            ],
            'message' => 'Exam details retrieved',
        ];
    }

    private function getExamResults($id) {
        $exam = $this->db->query("SELECT id, title FROM exams WHERE id = ?")->bind(1, $id)->single();
        if (!$exam) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Exam not found'];
        }

        $results = $this->db->query(
            "SELECT er.*, s.name as subject_name, s.code as subject_code,
                    CONCAT(st.first_name, ' ', st.last_name) as student_name,
                    st.student_code
             FROM exam_results er
             JOIN subjects s ON er.subject_id = s.id
             JOIN students st ON er.student_id = st.id
             WHERE er.exam_id = ?
             ORDER BY st.first_name ASC, s.name ASC"
        )->bind(1, $id)->resultSet();

        $grouped = [];
        foreach ($results as $r) {
            $grouped[$r->student_id]['student_name'] = $r->student_name;
            $grouped[$r->student_id]['student_code'] = $r->student_code;
            $grouped[$r->student_id]['subjects'][] = $r;
        }

        return [
            'success' => true,
            'data' => ['exam' => $exam, 'results' => $results, 'grouped' => $grouped],
            'message' => 'Exam results retrieved',
        ];
    }

    private function getExamSchedule() {
        $classId = $_GET['class_id'] ?? null;
        $startDate = $_GET['start_date'] ?? date('Y-m-d');
        $endDate = $_GET['end_date'] ?? null;

        $where = "WHERE e.status IN ('scheduled', 'ongoing')";
        $params = [];

        if ($classId) {
            $where .= " AND e.class_id = ?";
            $params[] = $classId;
        }
        if ($startDate) {
            $where .= " AND e.exam_date >= ?";
            $params[] = $startDate;
        }
        if ($endDate) {
            $where .= " AND e.exam_date <= ?";
            $params[] = $endDate;
        }

        $sql = "SELECT e.*, c.name as class_name,
                       (SELECT COUNT(*) FROM exam_subjects WHERE exam_id = e.id) as subject_count
                FROM exams e
                LEFT JOIN classes c ON e.class_id = c.id
                {$where}
                ORDER BY e.exam_date ASC";

        $query = $this->db->query($sql);
        foreach ($params as $i => $val) {
            $query->bind($i + 1, $val);
        }
        $exams = $query->resultSet();

        return [
            'success' => true,
            'data' => ['schedule' => $exams],
            'message' => 'Exam schedule retrieved',
        ];
    }
}
