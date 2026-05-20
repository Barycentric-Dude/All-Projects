<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class TeacherApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($id && $sub) {
            switch ($sub) {
                case 'subjects': return $this->getTeacherSubjects($id);
                case 'timetable': return $this->getTeacherTimetable($id);
                default:
                    http_response_code(404);
                    return ['success' => false, 'message' => 'Unknown endpoint'];
            }
        }
        if ($id) {
            return $this->getTeacherDetail($id);
        }
        return $this->listTeachers();
    }

    private function listTeachers() {
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';

        $where = "WHERE t.deleted_at IS NULL";
        $params = [];

        if ($search) {
            $where .= " AND (t.first_name LIKE ? OR t.last_name LIKE ? OR t.employee_code LIKE ? OR t.email LIKE ?)";
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term, $term, $term]);
        }
        if ($status) {
            $where .= " AND t.status = ?";
            $params[] = $status;
        }

        $countQuery = "SELECT COUNT(*) as count FROM teachers t {$where}";
        $total = $this->db->query($countQuery);
        foreach ($params as $i => $val) {
            $total->bind($i + 1, $val);
        }
        $totalItems = $total->single()->count;

        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $sql = "SELECT t.*, CONCAT(t.first_name, ' ', t.last_name) as full_name
                FROM teachers t {$where}
                ORDER BY t.first_name ASC
                LIMIT ? OFFSET ?";

        $query = $this->db->query($sql);
        foreach ($params as $i => $val) {
            $query->bind($i + 1, $val);
        }
        $query->bind(count($params) + 1, $perPage, PDO::PARAM_INT);
        $query->bind(count($params) + 2, $offset, PDO::PARAM_INT);
        $teachers = $query->resultSet();

        return [
            'success' => true,
            'data' => ['teachers' => $teachers, 'pagination' => $pagination],
            'message' => 'Teachers retrieved successfully',
        ];
    }

    private function getTeacherDetail($id) {
        $sql = "SELECT t.*, CONCAT(t.first_name, ' ', t.last_name) as full_name
                FROM teachers t WHERE t.id = ? AND t.deleted_at IS NULL";
        $teacher = $this->db->query($sql)->bind(1, $id)->single();

        if (!$teacher) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Teacher not found'];
        }

        $subjectCount = $this->db->query(
            "SELECT COUNT(*) as count FROM teacher_subjects WHERE teacher_id = ?"
        )->bind(1, $id)->single()->count;

        $classCount = $this->db->query(
            "SELECT COUNT(DISTINCT class_id) as count FROM timetables WHERE teacher_id = ?"
        )->bind(1, $id)->single()->count;

        $teacher->subject_count = $subjectCount;
        $teacher->class_count = $classCount;

        return [
            'success' => true,
            'data' => ['teacher' => $teacher],
            'message' => 'Teacher details retrieved',
        ];
    }

    private function getTeacherSubjects($id) {
        $teacher = $this->db->query("SELECT id FROM teachers WHERE id = ? AND deleted_at IS NULL")->bind(1, $id)->single();
        if (!$teacher) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Teacher not found'];
        }

        $subjects = $this->db->query(
            "SELECT s.*, ts.subject_type, c.name as class_name
             FROM teacher_subjects ts
             JOIN subjects s ON ts.subject_id = s.id
             LEFT JOIN classes c ON ts.class_id = c.id
             WHERE ts.teacher_id = ?
             ORDER BY c.name, s.name"
        )->bind(1, $id)->resultSet();

        return [
            'success' => true,
            'data' => ['subjects' => $subjects],
            'message' => 'Subjects retrieved',
        ];
    }

    private function getTeacherTimetable($id) {
        $teacher = $this->db->query("SELECT id FROM teachers WHERE id = ? AND deleted_at IS NULL")->bind(1, $id)->single();
        if (!$teacher) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Teacher not found'];
        }

        $timetable = $this->db->query(
            "SELECT tt.*, s.name as subject_name, s.code as subject_code,
                    c.name as class_name, d.name as division_name,
                    r.room_number
             FROM timetables tt
             JOIN subjects s ON tt.subject_id = s.id
             LEFT JOIN classes c ON tt.class_id = c.id
             LEFT JOIN divisions d ON tt.division_id = d.id
             LEFT JOIN rooms r ON tt.room_id = r.id
             WHERE tt.teacher_id = ?
             ORDER BY FIELD(tt.day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), tt.start_time"
        )->bind(1, $id)->resultSet();

        return [
            'success' => true,
            'data' => ['timetable' => $timetable],
            'message' => 'Timetable retrieved',
        ];
    }
}
