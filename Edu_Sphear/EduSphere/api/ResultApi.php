<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class ResultApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'exam') {
            return $this->getResultsByExam($id);
        }
        if ($sub === 'student') {
            return $this->getStudentResults($id);
        }
        http_response_code(404);
        return ['success' => false, 'message' => 'Unknown endpoint'];
    }

    private function getStudentResults($studentId) {
        if (!$studentId) {
            http_response_code(422);
            return ['success' => false, 'message' => 'Student ID is required'];
        }

        $student = $this->db->query(
            "SELECT id, first_name, last_name, student_code FROM students WHERE id = ? AND deleted_at IS NULL"
        )->bind(1, $studentId)->single();

        if (!$student) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Student not found'];
        }

        $results = $this->db->query(
            "SELECT er.*, e.title as exam_name, e.exam_type, e.exam_date,
                    s.name as subject_name, s.code as subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name
             FROM exam_results er
             JOIN exams e ON er.exam_id = e.id
             JOIN subjects s ON er.subject_id = s.id
             LEFT JOIN teachers t ON er.teacher_id = t.id
             WHERE er.student_id = ?
             ORDER BY e.exam_date DESC, s.name ASC"
        )->bind(1, $studentId)->resultSet();

        $groupedByExam = [];
        $totals = [];

        foreach ($results as $r) {
            $examKey = $r->exam_id;
            if (!isset($groupedByExam[$examKey])) {
                $groupedByExam[$examKey] = [
                    'exam_id' => $r->exam_id,
                    'exam_name' => $r->exam_name,
                    'exam_type' => $r->exam_type,
                    'exam_date' => $r->exam_date,
                    'subjects' => [],
                    'total_marks' => 0,
                    'obtained_marks' => 0,
                ];
            }
            $groupedByExam[$examKey]['subjects'][] = $r;
            $groupedByExam[$examKey]['total_marks'] += $r->total_marks;
            $groupedByExam[$examKey]['obtained_marks'] += $r->obtained_marks;
        }

        $overall = [];
        if (!empty($results)) {
            $allMarks = $this->db->query(
                "SELECT SUM(total_marks) as total, SUM(obtained_marks) as obtained
                 FROM exam_results WHERE student_id = ?"
            )->bind(1, $studentId)->single();

            $overall = [
                'total_marks' => $allMarks->total ?? 0,
                'obtained_marks' => $allMarks->obtained ?? 0,
                'percentage' => ($allMarks->total ?? 0) > 0
                    ? round(($allMarks->obtained / $allMarks->total) * 100, 2) : 0,
            ];
        }

        return [
            'success' => true,
            'data' => [
                'student' => $student,
                'results' => $results,
                'grouped_by_exam' => $groupedByExam,
                'overall' => $overall,
            ],
            'message' => 'Student results retrieved',
        ];
    }

    private function getResultsByExam($examId) {
        if (!$examId) {
            http_response_code(422);
            return ['success' => false, 'message' => 'Exam ID is required'];
        }

        $exam = $this->db->query("SELECT id, title, exam_type FROM exams WHERE id = ?")->bind(1, $examId)->single();
        if (!$exam) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Exam not found'];
        }

        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);

        $countSql = "SELECT COUNT(DISTINCT er.student_id) as count FROM exam_results er WHERE er.exam_id = ?";
        $totalItems = $this->db->query($countSql)->bind(1, $examId)->single()->count;

        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $results = $this->db->query(
            "SELECT er.*, s.name as subject_name, s.code as subject_code,
                    CONCAT(st.first_name, ' ', st.last_name) as student_name,
                    st.student_code
             FROM exam_results er
             JOIN subjects s ON er.subject_id = s.id
             JOIN students st ON er.student_id = st.id
             WHERE er.exam_id = ?
             ORDER BY st.first_name ASC, s.name ASC
             LIMIT ? OFFSET ?"
        )->bind(1, $examId)->bind(2, $perPage, PDO::PARAM_INT)->bind(3, $offset, PDO::PARAM_INT)->resultSet();

        $grouped = [];
        foreach ($results as $r) {
            $sid = $r->student_id;
            if (!isset($grouped[$sid])) {
                $grouped[$sid] = [
                    'student_id' => $sid,
                    'student_name' => $r->student_name,
                    'student_code' => $r->student_code,
                    'subjects' => [],
                    'total_marks' => 0,
                    'obtained_marks' => 0,
                ];
            }
            $grouped[$sid]['subjects'][] = $r;
            $grouped[$sid]['total_marks'] += $r->total_marks;
            $grouped[$sid]['obtained_marks'] += $r->obtained_marks;
        }

        return [
            'success' => true,
            'data' => [
                'exam' => $exam,
                'results' => $results,
                'grouped_by_student' => $grouped,
                'pagination' => $pagination,
            ],
            'message' => 'Exam results retrieved',
        ];
    }
}
