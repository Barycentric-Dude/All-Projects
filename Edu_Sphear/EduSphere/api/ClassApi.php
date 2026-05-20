<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class ClassApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($id && $sub === 'divisions') {
            return $this->getClassDivisions($id);
        }
        if ($id && $sub === 'students') {
            return $this->getClassStudents($id);
        }
        if ($id) {
            return $this->getClassDetail($id);
        }
        return $this->listClasses();
    }

    private function listClasses() {
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);

        $countSql = "SELECT COUNT(*) as count FROM classes WHERE deleted_at IS NULL";
        $totalItems = $this->db->query($countSql)->single()->count;
        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $classes = $this->db->query(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM students WHERE class_id = c.id AND deleted_at IS NULL AND status = 'active') as student_count,
                    (SELECT COUNT(*) FROM divisions WHERE class_id = c.id) as division_count,
                    (SELECT COUNT(*) FROM class_subjects WHERE class_id = c.id) as subject_count
             FROM classes c
             WHERE c.deleted_at IS NULL
             ORDER BY c.order_index ASC, c.name ASC
             LIMIT ? OFFSET ?"
        )->bind(1, $perPage, PDO::PARAM_INT)->bind(2, $offset, PDO::PARAM_INT)->resultSet();

        return [
            'success' => true,
            'data' => ['classes' => $classes, 'pagination' => $pagination],
            'message' => 'Classes retrieved',
        ];
    }

    private function getClassDetail($id) {
        $class = $this->db->query(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM students WHERE class_id = c.id AND deleted_at IS NULL AND status = 'active') as student_count,
                    (SELECT COUNT(*) FROM divisions WHERE class_id = c.id) as division_count,
                    (SELECT COUNT(*) FROM class_subjects WHERE class_id = c.id) as subject_count,
                    (SELECT COUNT(*) FROM timetables WHERE class_id = c.id) as timetable_entries
             FROM classes c WHERE c.id = ? AND c.deleted_at IS NULL"
        )->bind(1, $id)->single();

        if (!$class) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Class not found'];
        }

        $teachers = $this->db->query(
            "SELECT DISTINCT t.id, CONCAT(t.first_name, ' ', t.last_name) as name,
                    s.name as subject_name
             FROM teacher_subjects ts
             JOIN teachers t ON ts.teacher_id = t.id
             LEFT JOIN subjects s ON ts.subject_id = s.id
             WHERE ts.class_id = ? AND t.deleted_at IS NULL
             ORDER BY t.first_name"
        )->bind(1, $id)->resultSet();

        return [
            'success' => true,
            'data' => ['class' => $class, 'teachers' => $teachers],
            'message' => 'Class details retrieved',
        ];
    }

    private function getClassDivisions($id) {
        $class = $this->db->query("SELECT id, name FROM classes WHERE id = ? AND deleted_at IS NULL")->bind(1, $id)->single();
        if (!$class) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Class not found'];
        }

        $divisions = $this->db->query(
            "SELECT d.*,
                    (SELECT COUNT(*) FROM students WHERE division_id = d.id AND deleted_at IS NULL AND status = 'active') as student_count
             FROM divisions d
             WHERE d.class_id = ?
             ORDER BY d.name ASC"
        )->bind(1, $id)->resultSet();

        return [
            'success' => true,
            'data' => ['class' => $class, 'divisions' => $divisions],
            'message' => 'Divisions retrieved',
        ];
    }

    private function getClassStudents($id) {
        $class = $this->db->query("SELECT id, name FROM classes WHERE id = ? AND deleted_at IS NULL")->bind(1, $id)->single();
        if (!$class) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Class not found'];
        }

        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);
        $divisionId = $_GET['division_id'] ?? null;
        $status = $_GET['status'] ?? 'active';

        $where = "WHERE s.class_id = ? AND s.deleted_at IS NULL";
        $params = [$id];

        if ($divisionId) {
            $where .= " AND s.division_id = ?";
            $params[] = $divisionId;
        }
        if ($status) {
            $where .= " AND s.status = ?";
            $params[] = $status;
        }

        $countSql = "SELECT COUNT(*) as count FROM students s {$where}";
        $total = $this->db->query($countSql);
        foreach ($params as $i => $val) {
            $total->bind($i + 1, $val);
        }
        $totalItems = $total->single()->count;

        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $sql = "SELECT s.*, d.name as division_name
                FROM students s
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
            'data' => ['class' => $class, 'students' => $students, 'pagination' => $pagination],
            'message' => 'Students retrieved',
        ];
    }
}
