<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class SubjectApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($id && $sub === 'chapters') {
            return $this->getSubjectChapters($id);
        }
        if ($sub === 'class' && $id) {
            return $this->getSubjectsByClass($id);
        }
        if ($id && !$sub) {
            return $this->getSubjectDetail($id);
        }
        return $this->listSubjects();
    }

    private function listSubjects() {
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);
        $search = $_GET['search'] ?? '';
        $type = $_GET['type'] ?? null;

        $where = "WHERE 1=1";
        $params = [];

        if ($search) {
            $where .= " AND (s.name LIKE ? OR s.code LIKE ?)";
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term]);
        }
        if ($type) {
            $where .= " AND s.subject_type = ?";
            $params[] = $type;
        }

        $countQuery = "SELECT COUNT(*) as count FROM subjects s {$where}";
        $total = $this->db->query($countQuery);
        foreach ($params as $i => $val) {
            $total->bind($i + 1, $val);
        }
        $totalItems = $total->single()->count;

        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $sql = "SELECT s.*,
                       (SELECT COUNT(*) FROM subject_chapters WHERE subject_id = s.id) as chapter_count,
                       (SELECT COUNT(*) FROM teacher_subjects WHERE subject_id = s.id) as teacher_count
                FROM subjects s
                {$where}
                ORDER BY s.name ASC
                LIMIT ? OFFSET ?";

        $query = $this->db->query($sql);
        foreach ($params as $i => $val) {
            $query->bind($i + 1, $val);
        }
        $query->bind(count($params) + 1, $perPage, PDO::PARAM_INT);
        $query->bind(count($params) + 2, $offset, PDO::PARAM_INT);
        $subjects = $query->resultSet();

        return [
            'success' => true,
            'data' => ['subjects' => $subjects, 'pagination' => $pagination],
            'message' => 'Subjects retrieved',
        ];
    }

    private function getSubjectDetail($id) {
        $subject = $this->db->query(
            "SELECT s.*,
                    (SELECT COUNT(*) FROM subject_chapters WHERE subject_id = s.id) as chapter_count,
                    (SELECT COUNT(*) FROM teacher_subjects WHERE subject_id = s.id) as teacher_count
             FROM subjects s WHERE s.id = ?"
        )->bind(1, $id)->single();

        if (!$subject) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Subject not found'];
        }

        $teachers = $this->db->query(
            "SELECT t.id, CONCAT(t.first_name, ' ', t.last_name) as name, ts.class_id,
                    c.name as class_name
             FROM teacher_subjects ts
             JOIN teachers t ON ts.teacher_id = t.id
             LEFT JOIN classes c ON ts.class_id = c.id
             WHERE ts.subject_id = ? AND t.deleted_at IS NULL"
        )->bind(1, $id)->resultSet();

        $classes = $this->db->query(
            "SELECT DISTINCT c.id, c.name FROM class_subjects cs
             JOIN classes c ON cs.class_id = c.id
             WHERE cs.subject_id = ?
             ORDER BY c.name"
        )->bind(1, $id)->resultSet();

        return [
            'success' => true,
            'data' => ['subject' => $subject, 'teachers' => $teachers, 'classes' => $classes],
            'message' => 'Subject details retrieved',
        ];
    }

    private function getSubjectChapters($id) {
        $subject = $this->db->query("SELECT id, name FROM subjects WHERE id = ?")->bind(1, $id)->single();
        if (!$subject) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Subject not found'];
        }

        $chapters = $this->db->query(
            "SELECT sc.*, CONCAT(t.first_name, ' ', t.last_name) as teacher_name
             FROM subject_chapters sc
             LEFT JOIN teachers t ON sc.teacher_id = t.id
             WHERE sc.subject_id = ?
             ORDER BY sc.order_index ASC, sc.name ASC"
        )->bind(1, $id)->resultSet();

        return [
            'success' => true,
            'data' => ['subject' => $subject, 'chapters' => $chapters],
            'message' => 'Chapters retrieved',
        ];
    }

    private function getSubjectsByClass($classId) {
        $class = $this->db->query("SELECT id, name FROM classes WHERE id = ?")->bind(1, $classId)->single();
        if (!$class) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Class not found'];
        }

        $subjects = $this->db->query(
            "SELECT s.*, cs.subject_type, cs.is_compulsory,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name
             FROM class_subjects cs
             JOIN subjects s ON cs.subject_id = s.id
             LEFT JOIN teacher_subjects ts ON ts.subject_id = s.id AND ts.class_id = ?
             LEFT JOIN teachers t ON ts.teacher_id = t.id
             WHERE cs.class_id = ?
             ORDER BY s.name ASC"
        )->bind(1, $classId)->bind(2, $classId)->resultSet();

        return [
            'success' => true,
            'data' => ['class' => $class, 'subjects' => $subjects],
            'message' => 'Subjects for class retrieved',
        ];
    }
}
