<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class DashboardApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'admin') {
            return $this->adminDashboard();
        }
        if ($sub === 'teacher') {
            return $this->teacherDashboard();
        }
        if ($sub === 'student') {
            return $this->studentDashboard();
        }
        if ($sub === 'stats') {
            return $this->generalStats();
        }
        http_response_code(404);
        return ['success' => false, 'message' => 'Unknown dashboard type'];
    }

    private function adminDashboard() {
        $today = date('Y-m-d');
        $currentMonth = date('m');
        $currentYear = date('Y');

        $totalStudents = $this->db->query("SELECT COUNT(*) as count FROM students WHERE deleted_at IS NULL")->single()->count;
        $activeStudents = $this->db->query("SELECT COUNT(*) as count FROM students WHERE deleted_at IS NULL AND status = 'active'")->single()->count;
        $totalTeachers = $this->db->query("SELECT COUNT(*) as count FROM teachers WHERE deleted_at IS NULL")->single()->count;
        $totalStaff = $this->db->query("SELECT COUNT(*) as count FROM staff WHERE deleted_at IS NULL")->single()->count;
        $totalClasses = $this->db->query("SELECT COUNT(*) as count FROM classes WHERE deleted_at IS NULL")->single()->count;
        $totalSubjects = $this->db->query("SELECT COUNT(*) as count FROM subjects")->single()->count;

        $presentToday = $this->db->query("SELECT COUNT(*) as count FROM attendance WHERE date = ? AND status = 'present'")->bind(1, $today)->single()->count;
        $absentToday = $this->db->query("SELECT COUNT(*) as count FROM attendance WHERE date = ? AND status = 'absent'")->bind(1, $today)->single()->count;

        $monthlyRevenue = $this->db->query(
            "SELECT COALESCE(SUM(amount), 0) as total FROM fee_payments
             WHERE status = 'paid' AND MONTH(payment_date) = ? AND YEAR(payment_date) = ?"
        )->bind(1, $currentMonth)->bind(2, $currentYear)->single()->total;

        $outstandingFees = $this->db->query(
            "SELECT COALESCE(SUM(fs.amount), 0) - COALESCE(SUM(fp.amount), 0) as outstanding
             FROM fee_structures fs
             CROSS JOIN students s
             LEFT JOIN fee_payments fp ON fp.student_id = s.id AND fp.status = 'paid'
             WHERE s.class_id = fs.class_id AND s.deleted_at IS NULL AND s.status = 'active' AND fs.is_active = 1"
        )->single()->outstanding;

        $upcomingExams = $this->db->query(
            "SELECT e.*, c.name as class_name FROM exams e
             LEFT JOIN classes c ON e.class_id = c.id
             WHERE e.exam_date >= ? AND e.status = 'scheduled'
             ORDER BY e.exam_date ASC LIMIT 5"
        )->bind(1, $today)->resultSet();

        $recentPayments = $this->db->query(
            "SELECT fp.*, CONCAT(s.first_name, ' ', s.last_name) as student_name
             FROM fee_payments fp
             JOIN students s ON fp.student_id = s.id
             ORDER BY fp.created_at DESC LIMIT 10"
        )->resultSet();

        $newAdmissions = $this->db->query(
            "SELECT id, first_name, last_name, student_code, admission_date
             FROM students WHERE deleted_at IS NULL
             ORDER BY created_at DESC LIMIT 10"
        )->resultSet();

        return [
            'success' => true,
            'data' => [
                'stats' => [
                    'total_students' => $totalStudents,
                    'active_students' => $activeStudents,
                    'total_teachers' => $totalTeachers,
                    'total_staff' => $totalStaff,
                    'total_classes' => $totalClasses,
                    'total_subjects' => $totalSubjects,
                ],
                'attendance_today' => [
                    'present' => $presentToday,
                    'absent' => $absentToday,
                    'date' => $today,
                ],
                'fees' => [
                    'monthly_revenue' => $monthlyRevenue,
                    'outstanding' => max(0, $outstandingFees),
                ],
                'upcoming_exams' => $upcomingExams,
                'recent_payments' => $recentPayments,
                'new_admissions' => $newAdmissions,
            ],
            'message' => 'Admin dashboard data retrieved',
        ];
    }

    private function teacherDashboard() {
        $teacherId = Session::userId();

        $teacher = $this->db->query(
            "SELECT id, first_name, last_name, employee_code, email, phone
             FROM teachers WHERE user_id = ? OR id = ? AND deleted_at IS NULL"
        )->bind(1, $teacherId)->bind(2, $teacherId)->single();

        if (!$teacher) {
            $teacher = $this->db->query(
                "SELECT id, first_name, last_name, employee_code, email, phone FROM teachers WHERE deleted_at IS NULL LIMIT 1"
            )->single();
        }

        $teacherId = $teacher ? $teacher->id : 0;

        $subjectCount = $this->db->query(
            "SELECT COUNT(*) as count FROM teacher_subjects WHERE teacher_id = ?"
        )->bind(1, $teacherId)->single()->count;

        $classCount = $this->db->query(
            "SELECT COUNT(DISTINCT class_id) as count FROM teacher_subjects WHERE teacher_id = ?"
        )->bind(1, $teacherId)->single()->count;

        $today = strtolower(date('l'));
        $todayTimetable = $this->db->query(
            "SELECT tt.*, s.name as subject_name, c.name as class_name, d.name as division_name, r.room_number
             FROM timetables tt
             JOIN subjects s ON tt.subject_id = s.id
             LEFT JOIN classes c ON tt.class_id = c.id
             LEFT JOIN divisions d ON tt.division_id = d.id
             LEFT JOIN rooms r ON tt.room_id = r.id
             WHERE tt.teacher_id = ? AND LOWER(tt.day) = LOWER(?)
             ORDER BY tt.start_time"
        )->bind(1, $teacherId)->bind(2, $today)->resultSet();

        $todayDate = date('Y-m-d');
        $classesTaught = $this->db->query(
            "SELECT COUNT(DISTINCT class_id) as count FROM attendance WHERE teacher_id = ? AND date = ?"
        )->bind(1, $teacherId)->bind(2, $todayDate)->single()->count;

        $upcomingExams = $this->db->query(
            "SELECT e.*, c.name as class_name FROM exams e
             JOIN classes c ON e.class_id = c.id
             WHERE e.exam_date >= ? AND (e.class_id IN (SELECT class_id FROM teacher_subjects WHERE teacher_id = ?))
             ORDER BY e.exam_date ASC LIMIT 5"
        )->bind(1, $todayDate)->bind(2, $teacherId)->resultSet();

        return [
            'success' => true,
            'data' => [
                'teacher' => $teacher,
                'stats' => [
                    'subject_count' => $subjectCount,
                    'class_count' => $classCount,
                    'classes_today' => count($todayTimetable),
                    'classes_taught_today' => $classesTaught,
                ],
                'today_timetable' => $todayTimetable,
                'upcoming_exams' => $upcomingExams,
            ],
            'message' => 'Teacher dashboard data retrieved',
        ];
    }

    private function studentDashboard() {
        $userId = Session::userId();
        $studentId = $_GET['student_id'] ?? null;

        if (!$studentId) {
            $student = $this->db->query(
                "SELECT id, first_name, last_name, student_code, class_id, division_id, email, phone, address, dob, gender, status
                 FROM students WHERE user_id = ? AND deleted_at IS NULL LIMIT 1"
            )->bind(1, $userId)->single();

            if (!$student) {
                $student = $this->db->query(
                    "SELECT id, first_name, last_name, student_code, class_id, division_id, email, phone, address, dob, gender, status
                     FROM students WHERE deleted_at IS NULL LIMIT 1"
                )->single();
            }
            $studentId = $student ? $student->id : 0;
        } else {
            $student = $this->db->query(
                "SELECT id, first_name, last_name, student_code, class_id, division_id, email, phone, address, dob, gender, status
                 FROM students WHERE id = ? AND deleted_at IS NULL"
            )->bind(1, $studentId)->single();
        }

        if (!$student) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Student not found'];
        }

        $today = strtolower(date('l'));
        $todayTimetable = $this->db->query(
            "SELECT tt.*, s.name as subject_name, s.code as subject_code,
                    CONCAT(t.first_name, ' ', t.last_name) as teacher_name, r.room_number
             FROM timetables tt
             JOIN subjects s ON tt.subject_id = s.id
             LEFT JOIN teachers t ON tt.teacher_id = t.id
             LEFT JOIN rooms r ON tt.room_id = r.id
             WHERE tt.class_id = ? AND (tt.division_id = ? OR tt.division_id IS NULL) AND LOWER(tt.day) = LOWER(?)
             ORDER BY tt.start_time"
        )->bind(1, $student->class_id)->bind(2, $student->division_id)->bind(3, $today)->resultSet();

        $todayDate = date('Y-m-d');
        $todayAttendance = $this->db->query(
            "SELECT status FROM attendance WHERE student_id = ? AND date = ?"
        )->bind(1, $studentId)->bind(2, $todayDate)->single();

        $month = date('m');
        $year = date('Y');
        $attendanceStats = $this->db->query(
            "SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late
             FROM attendance WHERE student_id = ? AND MONTH(date) = ? AND YEAR(date) = ?"
        )->bind(1, $studentId)->bind(2, $month)->bind(3, $year)->single();

        $attendancePercentage = $attendanceStats->total > 0
            ? round(($attendanceStats->present / $attendanceStats->total) * 100, 2) : 0;

        $upcomingExams = $this->db->query(
            "SELECT e.*, c.name as class_name FROM exams e
             JOIN classes c ON e.class_id = c.id
             WHERE e.class_id = ? AND e.exam_date >= ? AND e.status IN ('scheduled', 'ongoing')
             ORDER BY e.exam_date ASC LIMIT 5"
        )->bind(1, $student->class_id)->bind(2, $todayDate)->resultSet();

        $latestResults = $this->db->query(
            "SELECT er.*, e.title as exam_name, s.name as subject_name
             FROM exam_results er
             JOIN exams e ON er.exam_id = e.id
             JOIN subjects s ON er.subject_id = s.id
             WHERE er.student_id = ?
             ORDER BY e.exam_date DESC LIMIT 10"
        )->bind(1, $studentId)->resultSet();

        $feeStatus = $this->db->query(
            "SELECT COALESCE(SUM(fs.amount), 0) as total_due,
                    COALESCE((SELECT SUM(amount) FROM fee_payments WHERE student_id = ? AND status = 'paid'), 0) as total_paid
             FROM fee_structures fs WHERE fs.class_id = ? AND fs.is_active = 1"
        )->bind(1, $studentId)->bind(2, $student->class_id)->single();

        $unreadNotifications = $this->db->query(
            "SELECT COUNT(*) as count FROM notifications n
             LEFT JOIN notification_reads nr ON n.id = nr.notification_id AND nr.user_id = ?
             WHERE (n.recipient_id = ? OR n.recipient_role = ?) AND (nr.is_read = 0 OR nr.is_read IS NULL)"
        )->bind(1, $userId)->bind(2, $studentId)->bind(3, ROLE_STUDENT)->single()->count;

        return [
            'success' => true,
            'data' => [
                'student' => $student,
                'today_timetable' => $todayTimetable,
                'today_attendance' => $todayAttendance ? $todayAttendance->status : 'not_marked',
                'attendance' => [
                    'stats' => $attendanceStats,
                    'percentage' => $attendancePercentage,
                ],
                'upcoming_exams' => $upcomingExams,
                'latest_results' => $latestResults,
                'fees' => [
                    'total_due' => $feeStatus->total_due,
                    'total_paid' => $feeStatus->total_paid,
                    'outstanding' => max(0, $feeStatus->total_due - $feeStatus->total_paid),
                ],
                'unread_notifications' => $unreadNotifications,
            ],
            'message' => 'Student dashboard data retrieved',
        ];
    }

    private function generalStats() {
        $today = date('Y-m-d');
        $currentMonth = date('m');
        $currentYear = date('Y');

        $stats = [];

        $stats['total_students'] = $this->db->query("SELECT COUNT(*) as count FROM students WHERE deleted_at IS NULL")->single()->count;
        $stats['active_students'] = $this->db->query("SELECT COUNT(*) as count FROM students WHERE deleted_at IS NULL AND status = 'active'")->single()->count;
        $stats['total_teachers'] = $this->db->query("SELECT COUNT(*) as count FROM teachers WHERE deleted_at IS NULL")->single()->count;
        $stats['total_classes'] = $this->db->query("SELECT COUNT(*) as count FROM classes WHERE deleted_at IS NULL")->single()->count;
        $stats['total_subjects'] = $this->db->query("SELECT COUNT(*) as count FROM subjects")->single()->count;

        $stats['attendance_today'] = $this->db->query("SELECT COUNT(*) as count FROM attendance WHERE date = ?")->bind(1, $today)->single()->count;
        $stats['present_today'] = $this->db->query("SELECT COUNT(*) as count FROM attendance WHERE date = ? AND status = 'present'")->bind(1, $today)->single()->count;

        $stats['exams_this_month'] = $this->db->query(
            "SELECT COUNT(*) as count FROM exams WHERE MONTH(exam_date) = ? AND YEAR(exam_date) = ?"
        )->bind(1, $currentMonth)->bind(2, $currentYear)->single()->count;

        $stats['revenue_this_month'] = $this->db->query(
            "SELECT COALESCE(SUM(amount), 0) as total FROM fee_payments WHERE status = 'paid' AND MONTH(payment_date) = ? AND YEAR(payment_date) = ?"
        )->bind(1, $currentMonth)->bind(2, $currentYear)->single()->total;

        $stats['new_admissions_this_month'] = $this->db->query(
            "SELECT COUNT(*) as count FROM students WHERE MONTH(created_at) = ? AND YEAR(created_at) = ? AND deleted_at IS NULL"
        )->bind(1, $currentMonth)->bind(2, $currentYear)->single()->count;

        $genderDistribution = $this->db->query(
            "SELECT gender, COUNT(*) as count FROM students WHERE deleted_at IS NULL GROUP BY gender"
        )->resultSet();

        $classDistribution = $this->db->query(
            "SELECT c.name, COUNT(s.id) as count FROM classes c
             LEFT JOIN students s ON c.id = s.class_id AND s.deleted_at IS NULL AND s.status = 'active'
             WHERE c.deleted_at IS NULL
             GROUP BY c.id, c.name ORDER BY c.order_index"
        )->resultSet();

        return [
            'success' => true,
            'data' => [
                'stats' => $stats,
                'gender_distribution' => $genderDistribution,
                'class_distribution' => $classDistribution,
            ],
            'message' => 'General statistics retrieved',
        ];
    }
}
