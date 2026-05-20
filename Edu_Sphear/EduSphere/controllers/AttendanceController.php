<?php
require_once __DIR__ . '/BaseController.php';

class AttendanceController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $pageTitle = 'Mark Attendance';

        $classes = $this->db->query("SELECT id, name, section FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $divisions = $this->db->query("SELECT id, name FROM divisions ORDER BY name")->resultSet();
        $selectedClass = $this->getGet('class_id');
        $selectedDivision = $this->getGet('division_id');
        $selectedDate = $this->getGet('attendance_date', date('Y-m-d'));
        $selectedSubject = $this->getGet('subject_id');

        $subjects = [];
        $students = [];

        if ($selectedClass) {
            $subjects = $this->db->query("SELECT id, name, code FROM subjects WHERE class_id = ? AND deleted_at IS NULL ORDER BY name")
                ->bind(1, $selectedClass)->resultSet();
        }

        if ($selectedClass && $selectedDivision) {
            $students = $this->db->query("
                SELECT s.id, s.roll_number, CONCAT(s.first_name, ' ', s.last_name) as full_name
                FROM students s
                WHERE s.class_id = ? AND s.division_id = ? AND s.deleted_at IS NULL
                ORDER BY s.roll_number ASC
            ")->bind(1, $selectedClass)->bind(2, $selectedDivision)->resultSet();
        }

        $existingAttendance = [];
        if ($selectedClass && $selectedDivision && $selectedDate) {
            $existing = $this->db->query("
                SELECT student_id, status, remarks FROM attendance
                WHERE class_id = ? AND division_id = ? AND attendance_date = ?
            ")->bind(1, $selectedClass)->bind(2, $selectedDivision)->bind(3, $selectedDate)->resultSet();

            foreach ($existing as $a) {
                $existingAttendance[$a->student_id] = ['status' => $a->status, 'remarks' => $a->remarks];
            }
        }

        $this->adminView('attendance/index', compact(
            'pageTitle', 'classes', 'divisions', 'subjects',
            'selectedClass', 'selectedDivision', 'selectedDate', 'selectedSubject',
            'students', 'existingAttendance'
        ));
    }

    public function mark()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'class_id' => 'required|integer',
            'division_id' => 'required|integer',
            'attendance_date' => 'required|date',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        $studentStatuses = $data['attendance'] ?? [];
        if (empty($studentStatuses)) {
            $this->jsonError('No attendance data provided');
            return;
        }

        $classId = (int)$data['class_id'];
        $divisionId = (int)$data['division_id'];
        $subjectId = !empty($data['subject_id']) ? (int)$data['subject_id'] : null;
        $attendanceDate = $data['attendance_date'];
        $userId = Session::userId();

        $this->db->beginTransaction();
        try {
            foreach ($studentStatuses as $studentId => $record) {
                $status = $record['status'] ?? 'absent';
                $remarks = $record['remarks'] ?? '';

                $this->db->query("
                    INSERT INTO attendance (student_id, class_id, division_id, subject_id, attendance_date, status, remarks, marked_by, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE
                        status = VALUES(status),
                        remarks = VALUES(remarks),
                        subject_id = VALUES(subject_id),
                        marked_by = VALUES(marked_by),
                        updated_at = NOW()
                ")
                    ->bind(1, (int)$studentId)
                    ->bind(2, $classId)
                    ->bind(3, $divisionId)
                    ->bind(4, $subjectId)
                    ->bind(5, $attendanceDate)
                    ->bind(6, $status)
                    ->bind(7, $remarks)
                    ->bind(8, $userId)
                    ->execute();
            }

            $this->db->commit();

            Audit::log('create', 'attendance', $classId, "Attendance marked for class {$classId} on {$attendanceDate}");
            $this->jsonSuccess(null, 'Attendance saved successfully');
        } catch (Exception $e) {
            $this->db->rollback();
            $this->jsonError('Failed to save attendance: ' . $e->getMessage());
        }
    }

    public function bulk()
    {
        $pageTitle = 'Bulk Attendance Entry';

        $classes = $this->db->query("SELECT id, name, section FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $divisions = $this->db->query("SELECT id, name FROM divisions ORDER BY name")->resultSet();

        $selectedClass = $this->getGet('class_id');
        $selectedDivision = $this->getGet('division_id');
        $selectedDate = $this->getGet('attendance_date', date('Y-m-d'));
        $selectedSubject = $this->getGet('subject_id');

        $subjects = [];
        $students = [];

        if ($selectedClass) {
            $subjects = $this->db->query("SELECT id, name, code FROM subjects WHERE class_id = ? AND deleted_at IS NULL ORDER BY name")
                ->bind(1, $selectedClass)->resultSet();
        }

        if ($selectedClass && $selectedDivision) {
            $students = $this->db->query("
                SELECT s.id, s.roll_number, CONCAT(s.first_name, ' ', s.last_name) as full_name
                FROM students s
                WHERE s.class_id = ? AND s.division_id = ? AND s.deleted_at IS NULL
                ORDER BY s.roll_number ASC
            ")->bind(1, $selectedClass)->bind(2, $selectedDivision)->resultSet();
        }

        $existingAttendance = [];
        if ($selectedClass && $selectedDivision && $selectedDate && $selectedSubject) {
            $existing = $this->db->query("
                SELECT student_id, status, remarks FROM attendance
                WHERE class_id = ? AND division_id = ? AND subject_id = ? AND attendance_date = ?
            ")->bind(1, $selectedClass)->bind(2, $selectedDivision)->bind(3, $selectedSubject)->bind(4, $selectedDate)->resultSet();

            foreach ($existing as $a) {
                $existingAttendance[$a->student_id] = ['status' => $a->status, 'remarks' => $a->remarks];
            }
        }

        $this->adminView('attendance/bulk', compact(
            'pageTitle', 'classes', 'divisions', 'subjects',
            'selectedClass', 'selectedDivision', 'selectedDate', 'selectedSubject',
            'students', 'existingAttendance'
        ));
    }

    public function report()
    {
        $pageTitle = 'Attendance Report';

        $classes = $this->db->query("SELECT id, name, section FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $divisions = $this->db->query("SELECT id, name FROM divisions ORDER BY name")->resultSet();

        $conditions = ['1=1'];
        $params = [];

        $classId = $this->getGet('class_id');
        $divisionId = $this->getGet('division_id');
        $dateFrom = $this->getGet('date_from');
        $dateTo = $this->getGet('date_to');
        $studentId = $this->getGet('student_id');
        $status = $this->getGet('status');

        $students = [];
        if ($classId && $divisionId) {
            $students = $this->db->query("
                SELECT s.id, s.roll_number, CONCAT(s.first_name, ' ', s.last_name) as full_name
                FROM students s
                WHERE s.class_id = ? AND s.division_id = ? AND s.deleted_at IS NULL
                ORDER BY s.roll_number
            ")->bind(1, $classId)->bind(2, $divisionId)->resultSet();
        }

        if ($classId) {
            $conditions[] = 'a.class_id = ?';
            $params[] = $classId;
        }
        if ($divisionId) {
            $conditions[] = 'a.division_id = ?';
            $params[] = $divisionId;
        }
        if ($dateFrom) {
            $conditions[] = 'a.attendance_date >= ?';
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $conditions[] = 'a.attendance_date <= ?';
            $params[] = $dateTo;
        }
        if ($studentId) {
            $conditions[] = 'a.student_id = ?';
            $params[] = $studentId;
        }
        if ($status) {
            $conditions[] = 'a.status = ?';
            $params[] = $status;
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM attendance a WHERE {$where}";
        $query = "
            SELECT a.*,
                CONCAT(s.first_name, ' ', s.last_name) as student_name,
                s.roll_number,
                c.name as class_name,
                sub.name as subject_name,
                u.full_name as marked_by_name
            FROM attendance a
            LEFT JOIN students s ON a.student_id = s.id
            LEFT JOIN classes c ON a.class_id = c.id
            LEFT JOIN subjects sub ON a.subject_id = sub.id
            LEFT JOIN users u ON a.marked_by = u.id
            WHERE {$where}
            ORDER BY a.attendance_date DESC, s.roll_number ASC
        ";

        $result = $this->paginate($query, $countQuery, $params);
        $records = $result['items'];
        $pagination = $result['pagination'];

        $summary = [];
        if ($classId && $divisionId) {
            $summary = $this->db->query("
                SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count,
                    SUM(CASE WHEN status = 'half-day' THEN 1 ELSE 0 END) as half_day_count
                FROM attendance a
                WHERE a.class_id = ? AND a.division_id = ?
            ")->bind(1, $classId)->bind(2, $divisionId)->single();
        }

        $this->adminView('attendance/report', compact(
            'pageTitle', 'classes', 'divisions', 'students',
            'records', 'pagination',
            'classId', 'divisionId', 'dateFrom', 'dateTo',
            'studentId', 'status', 'summary'
        ));
    }

    public function studentReport($studentId)
    {
        $pageTitle = 'Student Attendance Report';

        $student = $this->db->query("
            SELECT s.*, c.name as class_name, d.name as division_name
            FROM students s
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN divisions d ON s.division_id = d.id
            WHERE s.id = ? AND s.deleted_at IS NULL
        ")->bind(1, $studentId)->single();

        if (!$student) {
            showError('Student not found');
            redirect('attendance/report');
        }

        $monthlyData = $this->db->query("
            SELECT
                DATE_FORMAT(a.attendance_date, '%Y-%m') as month,
                DATE_FORMAT(a.attendance_date, '%M %Y') as month_label,
                COUNT(*) as total_days,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN a.status = 'half-day' THEN 1 ELSE 0 END) as half_day
            FROM attendance a
            WHERE a.student_id = ?
            GROUP BY DATE_FORMAT(a.attendance_date, '%Y-%m')
            ORDER BY month DESC
        ")->bind(1, $studentId)->resultSet();

        $subjectBreakdown = $this->db->query("
            SELECT
                sub.name as subject_name,
                COUNT(*) as total_classes,
                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as attended,
                SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as missed
            FROM attendance a
            LEFT JOIN subjects sub ON a.subject_id = sub.id
            WHERE a.student_id = ? AND a.subject_id IS NOT NULL
            GROUP BY a.subject_id
            ORDER BY sub.name
        ")->bind(1, $studentId)->resultSet();

        $this->adminView('attendance/student_report', compact(
            'pageTitle', 'student', 'monthlyData', 'subjectBreakdown'
        ));
    }

    public function monthlyReport()
    {
        $pageTitle = 'Monthly Attendance Summary';

        $month = $this->getGet('month', date('m'));
        $year = $this->getGet('year', date('Y'));
        $classId = $this->getGet('class_id');

        $classes = $this->db->query("SELECT id, name, section FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        $summary = [];
        if ($classId) {
            $summary = $this->db->query("
                SELECT
                    s.id as student_id,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.roll_number,
                    COUNT(a.id) as total_days,
                    SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent,
                    ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as percentage
                FROM students s
                LEFT JOIN attendance a ON s.id = a.student_id
                    AND MONTH(a.attendance_date) = ?
                    AND YEAR(a.attendance_date) = ?
                WHERE s.class_id = ? AND s.deleted_at IS NULL
                GROUP BY s.id
                ORDER BY s.roll_number
            ")->bind(1, $month)->bind(2, $year)->bind(3, $classId)->resultSet();
        }

        $this->adminView('attendance/monthly_report', compact(
            'pageTitle', 'classes', 'summary', 'month', 'year', 'classId'
        ));
    }

    public function defaulterList()
    {
        $pageTitle = 'Defaulter List';

        $threshold = (int)$this->getGet('threshold', 75);
        $classId = $this->getGet('class_id');
        $month = $this->getGet('month', date('m'));
        $year = $this->getGet('year', date('Y'));

        $classes = $this->db->query("SELECT id, name, section FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        $defaulters = [];
        if ($classId) {
            $defaulters = $this->db->query("
                SELECT
                    s.id as student_id,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.roll_number,
                    c.name as class_name,
                    COUNT(a.id) as total_days,
                    SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent,
                    ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as percentage
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN attendance a ON s.id = a.student_id
                    AND MONTH(a.attendance_date) = ?
                    AND YEAR(a.attendance_date) = ?
                WHERE s.class_id = ? AND s.deleted_at IS NULL
                GROUP BY s.id
                HAVING percentage < ? OR percentage IS NULL
                ORDER BY percentage ASC
            ")->bind(1, $month)->bind(2, $year)->bind(3, $classId)->bind(4, $threshold)->resultSet();
        }

        $this->adminView('attendance/defaulter_list', compact(
            'pageTitle', 'classes', 'defaulters', 'threshold', 'classId', 'month', 'year'
        ));
    }

    public function getStudents($classId)
    {
        $divisionId = $this->getGet('division_id');

        if (!$classId || !$divisionId) {
            $this->jsonError('Class and Division are required');
            return;
        }

        $students = $this->db->query("
            SELECT s.id, s.roll_number, CONCAT(s.first_name, ' ', s.last_name) as full_name
            FROM students s
            WHERE s.class_id = ? AND s.division_id = ? AND s.deleted_at IS NULL
            ORDER BY s.roll_number ASC
        ")->bind(1, $classId)->bind(2, $divisionId)->resultSet();

        $this->jsonSuccess($students);
    }

    public function staffAttendance()
    {
        $pageTitle = 'Staff Attendance';
        $staffId = Session::userId();

        $today = date('Y-m-d');
        $todayRecord = $this->db->query("
            SELECT * FROM staff_attendance WHERE user_id = ? AND DATE(attendance_date) = ?
        ")->bind(1, $staffId)->bind(2, $today)->single();

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $action = $this->getPost('action');

            if ($action === 'checkin') {
                $currentTime = date('H:i:s');
                try {
                    $this->db->query("
                        INSERT INTO staff_attendance (user_id, attendance_date, check_in, status, created_at, updated_at)
                        VALUES (?, CURDATE(), ?, 'present', NOW(), NOW())
                    ")->bind(1, $staffId)->bind(2, $currentTime)->execute();

                    Audit::log('create', 'staff_attendance', $staffId, 'Staff check-in');
                    showSuccess('Check-in successful at ' . date('h:i A'));
                    redirect('attendance/staff-attendance');
                } catch (Exception $e) {
                    showError('Already checked in today');
                    redirect('attendance/staff-attendance');
                }
            } elseif ($action === 'checkout') {
                $currentTime = date('H:i:s');
                try {
                    $this->db->query("
                        UPDATE staff_attendance SET check_out = ?, updated_at = NOW()
                        WHERE user_id = ? AND DATE(attendance_date) = CURDATE()
                    ")->bind(1, $currentTime)->bind(2, $staffId)->execute();

                    Audit::log('update', 'staff_attendance', $staffId, 'Staff check-out');
                    showSuccess('Check-out successful at ' . date('h:i A'));
                    redirect('attendance/staff-attendance');
                } catch (Exception $e) {
                    showError('Failed to check out: ' . $e->getMessage());
                    redirect('attendance/staff-attendance');
                }
            }
        }

        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));

        $weekRecords = $this->db->query("
            SELECT * FROM staff_attendance
            WHERE user_id = ? AND attendance_date BETWEEN ? AND ?
            ORDER BY attendance_date DESC
        ")->bind(1, $staffId)->bind(2, $weekStart)->bind(3, $weekEnd)->resultSet();

        $this->adminView('attendance/staff', compact(
            'pageTitle', 'todayRecord', 'weekRecords'
        ));
    }

    public function staffReport()
    {
        $pageTitle = 'Staff Attendance Report';

        $staffMembers = $this->db->query("
            SELECT u.id, u.full_name FROM users u
            WHERE (u.role_id = ? OR u.role_id = ?) AND u.status = 'active'
            ORDER BY u.full_name
        ")->bind(1, ROLE_STAFF)->bind(2, ROLE_TEACHER)->resultSet();

        $conditions = ['1=1'];
        $params = [];

        $staffId = $this->getGet('staff_id');
        $dateFrom = $this->getGet('date_from');
        $dateTo = $this->getGet('date_to');
        $status = $this->getGet('status');

        if ($staffId) {
            $conditions[] = 'sa.user_id = ?';
            $params[] = $staffId;
        }
        if ($dateFrom) {
            $conditions[] = 'sa.attendance_date >= ?';
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $conditions[] = 'sa.attendance_date <= ?';
            $params[] = $dateTo;
        }
        if ($status) {
            $conditions[] = 'sa.status = ?';
            $params[] = $status;
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM staff_attendance sa WHERE {$where}";
        $query = "
            SELECT sa.*, u.full_name
            FROM staff_attendance sa
            LEFT JOIN users u ON sa.user_id = u.id
            WHERE {$where}
            ORDER BY sa.attendance_date DESC
        ";

        $result = $this->paginate($query, $countQuery, $params);
        $records = $result['items'];
        $pagination = $result['pagination'];

        $this->adminView('attendance/staff_report', compact(
            'pageTitle', 'staffMembers', 'records', 'pagination',
            'staffId', 'dateFrom', 'dateTo', 'status'
        ));
    }

    public function leave()
    {
        $pageTitle = 'Leave Management';
        $userId = Session::userId();
        $roleId = Session::userRole();

        $leaves = $this->db->query("
            SELECT l.*, u.full_name as applied_by_name
            FROM leaves l
            LEFT JOIN users u ON l.user_id = u.id
            WHERE l.user_id = ? OR ? IN (1, 2)
            ORDER BY l.created_at DESC
        ")->bind(1, $userId)->bind(2, $roleId)->resultSet();

        $leaveTypes = $this->db->query("SELECT DISTINCT type FROM leaves ORDER BY type")->resultSet();
        if (empty($leaveTypes)) {
            $leaveTypes = [
                (object)['type' => 'sick'],
                (object)['type' => 'casual'],
                (object)['type' => 'earned'],
                (object)['type' => 'emergency'],
                (object)['type' => 'other'],
            ];
        }

        $this->adminView('attendance/leave', compact('pageTitle', 'leaves', 'leaveTypes'));
    }

    public function leaveCreate()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'type' => 'required|max:50',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'reason' => 'required|max:1000',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        if (strtotime($data['end_date']) < strtotime($data['start_date'])) {
            $this->jsonError('End date must be on or after start date');
            return;
        }

        $days = (strtotime($data['end_date']) - strtotime($data['start_date'])) / (60 * 60 * 24) + 1;

        try {
            $this->db->query("
                INSERT INTO leaves (user_id, type, start_date, end_date, days, reason, status, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW(), NOW())
            ")
                ->bind(1, Session::userId())
                ->bind(2, $data['type'])
                ->bind(3, $data['start_date'])
                ->bind(4, $data['end_date'])
                ->bind(5, (int)$days)
                ->bind(6, $data['reason'])
                ->execute();

            $leaveId = $this->db->lastInsertId();
            Audit::log('create', 'leaves', $leaveId, "Applied for {$data['type']} leave ({$days} days)");

            showSuccess('Leave application submitted successfully');
            redirect('attendance/leave');
        } catch (Exception $e) {
            showError('Failed to submit leave: ' . $e->getMessage());
            redirect('attendance/leave');
        }
    }

    public function leaveApprove($id)
    {
        if (!$this->validateCSRF()) return;

        $leave = $this->db->query("SELECT * FROM leaves WHERE id = ?")->bind(1, $id)->single();
        if (!$leave) {
            $this->jsonError('Leave record not found');
            return;
        }

        $status = $this->getPost('status', 'approved');
        if (!in_array($status, ['approved', 'rejected'])) {
            $this->jsonError('Invalid status');
            return;
        }

        try {
            $this->db->query("UPDATE leaves SET status = ?, reviewed_by = ?, reviewed_at = NOW(), updated_at = NOW() WHERE id = ?")
                ->bind(1, $status)
                ->bind(2, Session::userId())
                ->bind(3, $id)
                ->execute();

            Audit::log('update', 'leaves', $id, "Leave {$status}");

            showSuccess('Leave ' . $status . ' successfully');
            redirect('attendance/leave');
        } catch (Exception $e) {
            showError('Failed to update leave: ' . $e->getMessage());
            redirect('attendance/leave');
        }
    }

    public function holidays()
    {
        $pageTitle = 'Manage Holidays';
        $year = $this->getGet('year', date('Y'));

        $holidays = $this->db->query("
            SELECT * FROM academic_holidays
            WHERE YEAR(holiday_date) = ?
            ORDER BY holiday_date
        ")->bind(1, $year)->resultSet();

        $this->adminView('attendance/holidays', compact('pageTitle', 'holidays', 'year'));
    }
}
