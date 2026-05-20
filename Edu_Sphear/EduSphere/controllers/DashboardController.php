<?php
require_once __DIR__ . '/BaseController.php';

class DashboardController extends BaseController {

    public function index() {
        $this->requireAuth();
        $roleId = Session::userRole();
        switch ($roleId) {
            case ROLE_SUPER_ADMIN:
            case ROLE_ADMIN:
                $this->adminDashboard();
                break;
            case ROLE_TEACHER:
            case ROLE_COORDINATOR:
                $this->teacherDashboard();
                break;
            case ROLE_STUDENT:
                $this->studentDashboard();
                break;
            case ROLE_PARENT:
                $this->parentDashboard();
                break;
            default:
                $this->staffDashboard();
        }
    }

    private function adminDashboard() {
        $db = $this->db;
        $stats = [];
        $stats['total_students'] = $db->query("SELECT COUNT(*) as count FROM students WHERE deleted_at IS NULL")->single()->count;
        $stats['total_teachers'] = $db->query("SELECT COUNT(*) as count FROM users WHERE role_id = 3 AND deleted_at IS NULL")->single()->count;
        $stats['total_staff'] = $db->query("SELECT COUNT(*) as count FROM users WHERE role_id = 6 AND deleted_at IS NULL")->single()->count;
        $stats['total_classes'] = $db->query("SELECT COUNT(*) as count FROM classes WHERE deleted_at IS NULL")->single()->count;
        $stats['total_subjects'] = $db->query("SELECT COUNT(*) as count FROM subjects WHERE deleted_at IS NULL")->single()->count;
        $stats['pending_admissions'] = $db->query("SELECT COUNT(*) as count FROM students WHERE status = 'pending' AND deleted_at IS NULL")->single()->count;
        $stats['today_attendance'] = $db->query("SELECT COUNT(*) as count FROM attendance WHERE DATE(attendance_date) = CURDATE()")->single()->count;
        $stats['total_fees_collected'] = $db->query("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE DATE(created_at) = CURDATE()")->single()->total;
        $stats['recent_logins'] = $db->query("SELECT u.full_name, u.avatar, a.created_at FROM audit_logs a JOIN users u ON a.user_id = u.id WHERE a.action = 'login' ORDER BY a.created_at DESC LIMIT 10")->resultSet();
        $stats['recent_students'] = $db->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5")->resultSet();
        $this->viewData['stats'] = $stats;
        $this->viewData['page_title'] = 'Admin Dashboard';
        $this->viewData['page'] = 'dashboard';
        $this->adminView('dashboard/admin');
    }

    private function teacherDashboard() {
        $db = $this->db;
        $teacherId = Session::userId();
        $stats = [];
        $stats['assigned_subjects'] = $db->query("SELECT COUNT(*) as count FROM teacher_subjects WHERE teacher_id = ?")->bind(1, $teacherId)->single()->count;
        $stats['total_students'] = $db->query("SELECT COUNT(DISTINCT se.student_id) as count FROM subject_enrollments se JOIN teacher_subjects ts ON se.subject_id = ts.subject_id WHERE ts.teacher_id = ?")->bind(1, $teacherId)->single()->count;
        $stats['today_classes'] = $db->query("SELECT COUNT(*) as count FROM timetable WHERE teacher_id = ? AND day = DAYNAME(CURDATE())")->bind(1, $teacherId)->single()->count;
        $stats['pending_assignments'] = $db->query("SELECT COUNT(*) as count FROM assignments WHERE created_by = ? AND due_date >= CURDATE()")->bind(1, $teacherId)->single()->count;
        $stats['my_classes'] = $db->query("SELECT DISTINCT c.id, c.name, c.section FROM classes c JOIN teacher_subjects ts ON c.id = ts.class_id WHERE ts.teacher_id = ?")->bind(1, $teacherId)->resultSet();
        $this->viewData['stats'] = $stats;
        $this->viewData['page_title'] = 'Teacher Dashboard';
        $this->viewData['page'] = 'dashboard';
        $this->adminView('dashboard/teacher');
    }

    private function studentDashboard() {
        $db = $this->db;
        $studentId = Session::userId();
        $student = $db->query("SELECT s.*, c.name as class_name, d.name as division_name FROM students s LEFT JOIN classes c ON s.class_id = c.id LEFT JOIN divisions d ON s.division_id = d.id WHERE s.user_id = ?")->bind(1, $studentId)->single();
        $stats = [];
        $stats['attendance'] = $db->query("SELECT ROUND(AVG(CASE WHEN status = 'present' THEN 100 ELSE 0 END), 1) as percentage FROM attendance WHERE student_id = ? AND MONTH(attendance_date) = MONTH(CURDATE())")->bind(1, $student->id ?? 0)->single()->percentage ?? 0;
        $stats['upcoming_exams'] = $db->query("SELECT * FROM exams WHERE class_id = ? AND exam_date >= CURDATE() ORDER BY exam_date LIMIT 5")->bind(1, $student->class_id ?? 0)->resultSet();
        $stats['pending_assignments'] = $db->query("SELECT a.*, s.name as subject_name FROM assignments a JOIN subjects s ON a.subject_id = s.id WHERE a.class_id = ? AND a.due_date >= CURDATE() ORDER BY a.due_date LIMIT 5")->bind(1, $student->class_id ?? 0)->resultSet();
        $stats['recent_results'] = $db->query("SELECT er.*, e.title as exam_name FROM exam_results er JOIN exams e ON er.exam_id = e.id WHERE er.student_id = ? ORDER BY er.created_at DESC LIMIT 5")->bind(1, $student->id ?? 0)->resultSet();
        $this->viewData['student'] = $student;
        $this->viewData['stats'] = $stats;
        $this->viewData['page_title'] = 'Student Dashboard';
        $this->viewData['page'] = 'dashboard';
        $this->adminView('dashboard/student');
    }

    private function parentDashboard() {
        $db = $this->db;
        $parentId = Session::userId();
        $children = $db->query("SELECT s.*, c.name as class_name, d.name as division_name FROM students s LEFT JOIN classes c ON s.class_id = c.id LEFT JOIN divisions d ON s.division_id = d.id WHERE s.parent_id = ? AND s.deleted_at IS NULL")->bind(1, $parentId)->resultSet();
        $this->viewData['children'] = $children;
        $this->viewData['page_title'] = 'Parent Dashboard';
        $this->viewData['page'] = 'dashboard';
        $this->adminView('dashboard/parent');
    }

    private function staffDashboard() {
        $db = $this->db;
        $this->viewData['page_title'] = 'Staff Dashboard';
        $this->viewData['page'] = 'dashboard';
        $this->adminView('dashboard/staff');
    }
}
