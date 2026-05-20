<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class TimetableApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'day') {
            return $this->getDayTimetable();
        }
        if ($sub === 'teacher' && $id) {
            return $this->getTeacherTimetable($id);
        }
        if ($id && !$sub) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Use class_id query parameter for class timetable'];
        }
        return $this->getClassTimetable();
    }

    private function getClassTimetable() {
        $classId = $_GET['class_id'] ?? null;
        $divisionId = $_GET['division_id'] ?? null;

        if (!$classId) {
            http_response_code(422);
            return ['success' => false, 'message' => 'class_id is required'];
        }

        $where = "WHERE tt.class_id = ?";
        $params = [$classId];

        if ($divisionId) {
            $where .= " AND tt.division_id = ?";
            $params[] = $divisionId;
        }

        $timetable = $this->db->query(
            "SELECT tt.*, s.name as subject_name, s.code as subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                    r.room_number
             FROM timetables tt
             JOIN subjects s ON tt.subject_id = s.id
             LEFT JOIN teachers t ON tt.teacher_id = t.id
             LEFT JOIN rooms r ON tt.room_id = r.id
             {$where}
             ORDER BY FIELD(tt.day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), tt.start_time"
        );
        foreach ($params as $i => $val) {
            $timetable->bind($i + 1, $val);
        }
        $entries = $timetable->resultSet();

        $grouped = [];
        foreach ($entries as $e) {
            $day = $e->day;
            if (!isset($grouped[$day])) {
                $grouped[$day] = [];
            }
            $grouped[$day][] = $e;
        }

        return [
            'success' => true,
            'data' => ['timetable' => $entries, 'grouped_by_day' => $grouped],
            'message' => 'Timetable retrieved',
        ];
    }

    private function getTeacherTimetable($teacherId) {
        $teacher = $this->db->query("SELECT id FROM teachers WHERE id = ? AND deleted_at IS NULL")->bind(1, $teacherId)->single();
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
        )->bind(1, $teacherId)->resultSet();

        $grouped = [];
        foreach ($timetable as $e) {
            $day = $e->day;
            if (!isset($grouped[$day])) {
                $grouped[$day] = [];
            }
            $grouped[$day][] = $e;
        }

        return [
            'success' => true,
            'data' => ['timetable' => $timetable, 'grouped_by_day' => $grouped],
            'message' => 'Teacher timetable retrieved',
        ];
    }

    private function getDayTimetable() {
        $classId = $_GET['class_id'] ?? null;
        $divisionId = $_GET['division_id'] ?? null;
        $day = $_GET['day'] ?? strtolower(date('l'));

        if (!$classId) {
            http_response_code(422);
            return ['success' => false, 'message' => 'class_id is required'];
        }

        $where = "WHERE tt.class_id = ? AND LOWER(tt.day) = LOWER(?)";
        $params = [$classId, $day];

        if ($divisionId) {
            $where .= " AND (tt.division_id = ? OR tt.division_id IS NULL)";
            $params[] = $divisionId;
        }

        $timetable = $this->db->query(
            "SELECT tt.*, s.name as subject_name, s.code as subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name,
                    r.room_number, c.name as class_name, d.name as division_name
             FROM timetables tt
             JOIN subjects s ON tt.subject_id = s.id
             LEFT JOIN teachers t ON tt.teacher_id = t.id
             LEFT JOIN rooms r ON tt.room_id = r.id
             LEFT JOIN classes c ON tt.class_id = c.id
             LEFT JOIN divisions d ON tt.division_id = d.id
             {$where}
             ORDER BY tt.start_time"
        );
        foreach ($params as $i => $val) {
            $timetable->bind($i + 1, $val);
        }
        $entries = $timetable->resultSet();

        return [
            'success' => true,
            'data' => ['day' => ucfirst($day), 'timetable' => $entries],
            'message' => 'Day timetable retrieved',
        ];
    }
}
