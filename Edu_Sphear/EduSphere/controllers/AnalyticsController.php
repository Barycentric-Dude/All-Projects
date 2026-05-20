<?php
require_once __DIR__ . '/BaseController.php';

class AnalyticsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }

    public function adminDashboard()
    {
        $this->requireAdmin();
        $db = $this->db;

        $stats = [];
        $stats['total_revenue'] = $db->query("SELECT COALESCE(SUM(amount),0) as total FROM fee_payments WHERE status='completed'")->single()->total;
        $stats['total_students'] = $db->query("SELECT COUNT(*) as count FROM students WHERE deleted_at IS NULL")->single()->count;
        $stats['total_teachers'] = $db->query("SELECT COUNT(*) as count FROM users WHERE role_id=? AND deleted_at IS NULL")->bind(1, ROLE_TEACHER)->single()->count;
        $stats['total_staff'] = $db->query("SELECT COUNT(*) as count FROM users WHERE role_id IN (?,?) AND deleted_at IS NULL")->bind(1, ROLE_STAFF)->bind(2, ROLE_COORDINATOR)->single()->count;
        $stats['avg_attendance'] = $db->query("SELECT ROUND(AVG(CASE WHEN status='present' THEN 100 ELSE 0 END),1) as pct FROM attendance WHERE DATE(attendance_date)=CURDATE()")->single()->pct ?? 0;

        $classes = $db->query("SELECT id,name FROM classes ORDER BY name")->resultSet();
        $classDist = [];
        foreach ($classes as $c) {
            $cnt = $db->query("SELECT COUNT(*) as count FROM students WHERE class_id=? AND deleted_at IS NULL")->bind(1, $c->id)->single()->count;
            if ($cnt > 0) $classDist[] = ['label' => $c->name, 'count' => $cnt];
        }

        $genderDist = $db->query("SELECT gender, COUNT(*) as count FROM students WHERE deleted_at IS NULL GROUP BY gender")->resultSet();

        $topClasses = $db->query("SELECT c.name, ROUND(AVG(CASE WHEN a.status='present' THEN 100 ELSE 0 END),1) as pct FROM attendance a JOIN students s ON a.student_id=s.id JOIN classes c ON s.class_id=c.id GROUP BY c.id ORDER BY pct DESC LIMIT 5")->resultSet();

        $feeStatus = $db->query("SELECT
            (SELECT COUNT(DISTINCT student_id) FROM fee_invoices WHERE status='paid' AND deleted_at IS NULL) as paid,
            (SELECT COUNT(DISTINCT student_id) FROM fee_invoices WHERE status='partial' AND deleted_at IS NULL) as partial,
            (SELECT COUNT(DISTINCT student_id) FROM fee_invoices WHERE status='unpaid' AND deleted_at IS NULL) as unpaid")->single();

        $this->viewData['stats'] = $stats;
        $this->viewData['class_distribution'] = $classDist;
        $this->viewData['gender_distribution'] = $genderDist;
        $this->viewData['top_classes'] = $topClasses;
        $this->viewData['fee_status'] = $feeStatus;
        $this->viewData['page_title'] = 'Analytics Dashboard';
        $this->viewData['page'] = 'analytics';

        $this->adminView('analytics/admin');
    }

    public function revenueChart()
    {
        $this->requireAdmin();
        $db = $this->db;
        $year = date('Y');
        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $total = $db->query("SELECT COALESCE(SUM(amount),0) as total FROM fee_payments WHERE status='completed' AND MONTH(created_at)=? AND YEAR(created_at)=?")
                ->bind(1, $m)->bind(2, $year)->single()->total;
            $data[] = ['month' => date('M', mktime(0, 0, 0, $m, 1)), 'total' => (float)$total];
        }
        $this->json($data);
    }

    public function admissionChart()
    {
        $this->requireAdmin();
        $db = $this->db;
        $year = date('Y');
        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $cnt = $db->query("SELECT COUNT(*) as count FROM students WHERE YEAR(created_at)=? AND MONTH(created_at)=? AND deleted_at IS NULL")
                ->bind(1, $year)->bind(2, $m)->single()->count;
            $data[] = ['month' => date('M', mktime(0, 0, 0, $m, 1)), 'count' => (int)$cnt];
        }
        $this->json($data);
    }

    public function attendanceChart($classId)
    {
        $this->requireAuth();
        $db = $this->db;
        $days = 30;
        $data = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $total = $db->query("SELECT COUNT(*) as count FROM attendance WHERE attendance_date=?")->bind(1, $date)->single()->count;
            $present = 0;
            if ($total > 0) {
                $present = $db->query("SELECT COUNT(*) as count FROM attendance WHERE attendance_date=? AND status='present'")
                    ->bind(1, $date)->single()->count;
            }
            $pct = $total > 0 ? round(($present / $total) * 100, 1) : 0;
            $data[] = ['date' => $date, 'percentage' => $pct, 'total' => (int)$total, 'present' => (int)$present];
        }
        $this->json($data);
    }

    public function examPerformance($examId)
    {
        $this->requireAuth();
        $db = $this->db;
        $results = $db->query("SELECT er.total_marks, es.max_marks FROM exam_results er JOIN exam_subjects es ON er.exam_subject_id=es.id WHERE er.exam_id=?")
            ->bind(1, $examId)->resultSet();

        $ranges = ['0-20' => 0, '21-40' => 0, '41-60' => 0, '61-80' => 0, '81-100' => 0];
        foreach ($results as $r) {
            $pct = $r->max_marks > 0 ? round(($r->total_marks / $r->max_marks) * 100) : 0;
            if ($pct <= 20) $ranges['0-20']++;
            elseif ($pct <= 40) $ranges['21-40']++;
            elseif ($pct <= 60) $ranges['41-60']++;
            elseif ($pct <= 80) $ranges['61-80']++;
            else $ranges['81-100']++;
        }
        $data = [];
        foreach ($ranges as $range => $count) {
            $data[] = ['range' => $range, 'count' => $count];
        }
        $this->json($data);
    }

    public function studentDashboard($studentId)
    {
        $db = $this->db;
        if (!isAdmin() && Session::userRole() != ROLE_STUDENT) {
            showError('Access denied');
            redirect('dashboard');
        }

        $student = $db->query("SELECT s.*, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id=c.id WHERE s.id=? AND s.deleted_at IS NULL")
            ->bind(1, $studentId)->single();

        if (!$student) {
            showError('Student not found');
            redirect('dashboard');
        }

        $stats = [];
        $stats['attendance_pct'] = $db->query("SELECT ROUND(AVG(CASE WHEN status='present' THEN 100 ELSE 0 END),1) as pct FROM attendance WHERE student_id=?")
            ->bind(1, $student->id)->single()->pct ?? 0;

        $avgResult = $db->query("SELECT ROUND(AVG(er.total_marks/er.max_marks*100),1) as avg FROM exam_results er JOIN exam_subjects es ON er.exam_subject_id=es.id WHERE er.student_id=?")
            ->bind(1, $student->id)->single();
        $stats['avg_marks'] = $avgResult ? $avgResult->avg : 0;

        $stats['rank'] = $db->query("SELECT COUNT(*)+1 as rank FROM (SELECT AVG(total_marks/max_marks*100) as avg FROM exam_results er JOIN exam_subjects es ON er.exam_subject_id=es.id GROUP BY student_id) t WHERE t.avg > (SELECT AVG(total_marks/max_marks*100) FROM exam_results er2 JOIN exam_subjects es2 ON er2.exam_subject_id=es2.id WHERE er2.student_id=?)")
            ->bind(1, $student->id)->single()->rank ?? 0;

        $stats['assignments_completed'] = $db->query("SELECT COUNT(*) as count FROM assignment_submissions WHERE student_id=? AND status='submitted'")
            ->bind(1, $student->id)->single()->count;

        $subjectPerformance = $db->query("SELECT s.name as subject, ROUND(AVG(er.total_marks/er.max_marks*100),1) as pct FROM exam_results er JOIN exam_subjects es ON er.exam_subject_id=es.id JOIN subjects s ON es.subject_id=s.id WHERE er.student_id=? GROUP BY s.name ORDER BY s.name")
            ->bind(1, $student->id)->resultSet();

        $examScores = $db->query("SELECT e.title, ROUND(AVG(er.total_marks/er.max_marks*100),1) as pct, e.exam_date FROM exam_results er JOIN exams e ON er.exam_id=e.id JOIN exam_subjects es ON er.exam_subject_id=es.id WHERE er.student_id=? GROUP BY e.id ORDER BY e.exam_date")
            ->bind(1, $student->id)->resultSet();

        $this->viewData['student'] = $student;
        $this->viewData['stats'] = $stats;
        $this->viewData['subject_performance'] = $subjectPerformance;
        $this->viewData['exam_scores'] = $examScores;
        $this->viewData['page_title'] = 'Student Analytics - ' . $student->first_name . ' ' . $student->last_name;
        $this->viewData['page'] = 'analytics';

        $this->adminView('analytics/student');
    }

    public function teacherDashboard($teacherId)
    {
        $db = $this->db;
        if (!isAdmin() && Session::userRole() != ROLE_TEACHER) {
            showError('Access denied');
            redirect('dashboard');
        }

        $teacher = $db->query("SELECT * FROM users WHERE id=? AND role_id=? AND deleted_at IS NULL")
            ->bind(1, $teacherId)->bind(2, ROLE_TEACHER)->single();

        if (!$teacher) {
            showError('Teacher not found');
            redirect('dashboard');
        }

        $stats = [];
        $stats['my_students'] = $db->query("SELECT COUNT(DISTINCT se.student_id) as count FROM subject_enrollments se JOIN teacher_subjects ts ON se.subject_id=ts.subject_id WHERE ts.teacher_id=?")
            ->bind(1, $teacherId)->single()->count;

        $stats['avg_attendance'] = $db->query("SELECT ROUND(AVG(CASE WHEN a.status='present' THEN 100 ELSE 0 END),1) as pct FROM attendance a JOIN subject_enrollments se ON a.student_id=se.student_id JOIN teacher_subjects ts ON se.subject_id=ts.subject_id WHERE ts.teacher_id=?")
            ->bind(1, $teacherId)->single()->pct ?? 0;

        $stats['avg_performance'] = $db->query("SELECT ROUND(AVG(er.total_marks/er.max_marks*100),1) as avg FROM exam_results er JOIN exam_subjects es ON er.exam_subject_id=es.id JOIN teacher_subjects ts ON es.subject_id=ts.subject_id WHERE ts.teacher_id=?")
            ->bind(1, $teacherId)->single()->avg ?? 0;

        $stats['pending_work'] = $db->query("SELECT COUNT(*) as count FROM assignments WHERE created_by=? AND due_date>=CURDATE()")
            ->bind(1, $teacherId)->single()->count;

        $classPerformance = $db->query("SELECT c.name as class, ROUND(AVG(er.total_marks/er.max_marks*100),1) as pct FROM exam_results er JOIN exam_subjects es ON er.exam_subject_id=es.id JOIN teacher_subjects ts ON es.subject_id=ts.subject_id JOIN classes c ON ts.class_id=c.id WHERE ts.teacher_id=? GROUP BY c.id")
            ->bind(1, $teacherId)->resultSet();

        $attendanceTrend = $db->query("SELECT a.attendance_date, ROUND(AVG(CASE WHEN a.status='present' THEN 100 ELSE 0 END),1) as pct FROM attendance a JOIN subject_enrollments se ON a.student_id=se.student_id JOIN teacher_subjects ts ON se.subject_id=ts.subject_id WHERE ts.teacher_id=? GROUP BY a.attendance_date ORDER BY a.attendance_date DESC LIMIT 30")
            ->bind(1, $teacherId)->resultSet();

        $studentPerformance = $db->query("SELECT s.id, s.first_name, s.last_name, s.student_id, s.roll_number, ROUND(AVG(CASE WHEN a.status='present' THEN 100 ELSE 0 END),1) as att_pct, ROUND(AVG(er.total_marks/er.max_marks*100),1) as perf_pct FROM students s LEFT JOIN subject_enrollments se ON s.id=se.student_id LEFT JOIN teacher_subjects ts ON se.subject_id=ts.subject_id LEFT JOIN attendance a ON a.student_id=s.id LEFT JOIN exam_results er ON er.student_id=s.id JOIN exam_subjects es ON er.exam_subject_id=es.id AND es.subject_id=ts.subject_id WHERE ts.teacher_id=? GROUP BY s.id ORDER BY perf_pct DESC")
            ->bind(1, $teacherId)->resultSet();

        $this->viewData['teacher'] = $teacher;
        $this->viewData['stats'] = $stats;
        $this->viewData['class_performance'] = $classPerformance;
        $this->viewData['attendance_trend'] = $attendanceTrend;
        $this->viewData['student_performance'] = $studentPerformance;
        $this->viewData['page_title'] = 'Teacher Analytics - ' . $teacher->full_name;
        $this->viewData['page'] = 'analytics';

        $this->adminView('analytics/teacher');
    }

    public function exportAnalytics($type)
    {
        $this->requireAdmin();
        $db = $this->db;

        $filename = 'analytics_' . $type . '_' . date('Ymd') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');

        switch ($type) {
            case 'revenue':
                fputcsv($output, ['Month', 'Total Revenue']);
                $year = date('Y');
                for ($m = 1; $m <= 12; $m++) {
                    $total = $db->query("SELECT COALESCE(SUM(amount),0) as total FROM fee_payments WHERE status='completed' AND MONTH(created_at)=? AND YEAR(created_at)=?")
                        ->bind(1, $m)->bind(2, $year)->single()->total;
                    fputcsv($output, [date('M', mktime(0, 0, 0, $m, 1)), $total]);
                }
                break;

            case 'admissions':
                fputcsv($output, ['Month', 'Admissions']);
                $year = date('Y');
                for ($m = 1; $m <= 12; $m++) {
                    $cnt = $db->query("SELECT COUNT(*) as count FROM students WHERE YEAR(created_at)=? AND MONTH(created_at)=? AND deleted_at IS NULL")
                        ->bind(1, $year)->bind(2, $m)->single()->count;
                    fputcsv($output, [date('M', mktime(0, 0, 0, $m, 1)), $cnt]);
                }
                break;

            case 'attendance':
                fputcsv($output, ['Class', 'Average Attendance %']);
                $classes = $db->query("SELECT c.id,c.name FROM classes c ORDER BY c.name")->resultSet();
                foreach ($classes as $c) {
                    $pct = $db->query("SELECT ROUND(AVG(CASE WHEN a.status='present' THEN 100 ELSE 0 END),1) as pct FROM attendance a JOIN students s ON a.student_id=s.id WHERE s.class_id=?")
                        ->bind(1, $c->id)->single()->pct ?? 0;
                    fputcsv($output, [$c->name, $pct]);
                }
                break;

            case 'fees':
                fputcsv($output, ['Class', 'Paid', 'Partial', 'Unpaid']);
                $classes = $db->query("SELECT c.id,c.name FROM classes c ORDER BY c.name")->resultSet();
                foreach ($classes as $c) {
                    $paid = $db->query("SELECT COUNT(DISTINCT fi.student_id) as count FROM fee_invoices fi JOIN students s ON fi.student_id=s.id WHERE s.class_id=? AND fi.status='paid'")
                        ->bind(1, $c->id)->single()->count;
                    $partial = $db->query("SELECT COUNT(DISTINCT fi.student_id) as count FROM fee_invoices fi JOIN students s ON fi.student_id=s.id WHERE s.class_id=? AND fi.status='partial'")
                        ->bind(1, $c->id)->single()->count;
                    $unpaid = $db->query("SELECT COUNT(DISTINCT fi.student_id) as count FROM fee_invoices fi JOIN students s ON fi.student_id=s.id WHERE s.class_id=? AND fi.status='unpaid'")
                        ->bind(1, $c->id)->single()->count;
                    fputcsv($output, [$c->name, $paid, $partial, $unpaid]);
                }
                break;

            default:
                fputcsv($output, ['Error', 'Invalid export type']);
        }

        fclose($output);
        exit;
    }
}
