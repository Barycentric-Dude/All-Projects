<?php
require_once __DIR__ . '/BaseController.php';

class ReportsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }

    public function index()
    {
        $this->viewData['page_title'] = 'Report Center';
        $this->viewData['page'] = 'reports';
        $this->adminView('reports/index');
    }

    public function studentList()
    {
        $this->requireAdmin();
        $db = $this->db;

        $classId = $this->getGet('class_id');
        $status = $this->getGet('status', 'active');
        $format = $this->getGet('format', 'html');

        $conditions = ['s.deleted_at IS NULL'];
        $params = [];

        if ($classId) {
            $conditions[] = 's.class_id = ?';
            $params[] = $classId;
        }
        if ($status) {
            $conditions[] = 's.status = ?';
            $params[] = $status;
        }

        $where = implode(' AND ', $conditions);
        $students = $db->query("SELECT s.*, c.name as class_name, d.name as division_name FROM students s LEFT JOIN classes c ON s.class_id=c.id LEFT JOIN divisions d ON s.division_id=d.id WHERE {$where} ORDER BY c.name, s.roll_number")
            ->resultSet();

        $classes = $db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();

        if ($format === 'csv') {
            $filename = 'student_list_' . date('Ymd') . '.csv';
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Student ID', 'Roll No', 'First Name', 'Last Name', 'Class', 'Division', 'Gender', 'DOB', 'Phone', 'Email', 'Status']);
            foreach ($students as $s) {
                fputcsv($output, [$s->student_id, $s->roll_number, $s->first_name, $s->last_name, $s->class_name, $s->division_name, $s->gender, $s->dob, $s->phone, $s->email, $s->status]);
            }
            fclose($output);
            exit;
        }

        $this->viewData['page_title'] = 'Student List Report';
        $this->viewData['students'] = $students;
        $this->viewData['classes'] = $classes;
        $this->viewData['classId'] = $classId;
        $this->viewData['status'] = $status;
        $this->adminView('reports/student_list');
    }

    public function feeReport()
    {
        $this->requireAdmin();
        $db = $this->db;

        $classId = $this->getGet('class_id');
        $dateFrom = $this->getGet('date_from');
        $dateTo = $this->getGet('date_to');
        $format = $this->getGet('format', 'html');

        $conditions = ['fp.status = ?'];
        $params = ['completed'];

        if ($classId) {
            $conditions[] = 's.class_id = ?';
            $params[] = $classId;
        }
        if ($dateFrom) {
            $conditions[] = 'DATE(fp.created_at) >= ?';
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $conditions[] = 'DATE(fp.created_at) <= ?';
            $params[] = $dateTo;
        }

        $where = implode(' AND ', $conditions);
        $payments = $db->query("SELECT fp.*, s.student_id as student_code, s.first_name, s.last_name, c.name as class_name FROM fee_payments fp LEFT JOIN students s ON fp.student_id=s.id LEFT JOIN classes c ON s.class_id=c.id WHERE {$where} ORDER BY fp.created_at DESC")
            ->resultSet();

        $totalCollected = array_sum(array_map(function ($p) { return $p->amount; }, $payments));

        $classes = $db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();

        if ($format === 'csv') {
            $filename = 'fee_report_' . date('Ymd') . '.csv';
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Receipt No', 'Student Code', 'Student Name', 'Class', 'Amount', 'Method', 'Date']);
            foreach ($payments as $p) {
                fputcsv($output, [$p->receipt_no, $p->student_code, $p->first_name . ' ' . $p->last_name, $p->class_name, $p->amount, $p->payment_method, $p->created_at]);
            }
            fclose($output);
            exit;
        }

        $this->viewData['page_title'] = 'Fee Collection Report';
        $this->viewData['payments'] = $payments;
        $this->viewData['total_collected'] = $totalCollected;
        $this->viewData['classes'] = $classes;
        $this->viewData['classId'] = $classId;
        $this->viewData['dateFrom'] = $dateFrom;
        $this->viewData['dateTo'] = $dateTo;
        $this->adminView('reports/fee_report');
    }

    public function attendanceReport()
    {
        $this->requireAdmin();
        $db = $this->db;

        $classId = $this->getGet('class_id');
        $dateFrom = $this->getGet('date_from');
        $dateTo = $this->getGet('date_to');
        $format = $this->getGet('format', 'html');

        $conditions = ['1=1'];
        $params = [];

        if ($classId) {
            $conditions[] = 's.class_id = ?';
            $params[] = $classId;
        }
        if ($dateFrom) {
            $conditions[] = 'a.attendance_date >= ?';
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $conditions[] = 'a.attendance_date <= ?';
            $params[] = $dateTo;
        }

        $where = implode(' AND ', $conditions);
        $records = $db->query("SELECT a.*, s.first_name, s.last_name, s.student_id as student_code, s.roll_number, c.name as class_name FROM attendance a JOIN students s ON a.student_id=s.id LEFT JOIN classes c ON s.class_id=c.id WHERE {$where} ORDER BY a.attendance_date DESC, c.name")
            ->resultSet();

        $classes = $db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();

        if ($format === 'csv') {
            $filename = 'attendance_report_' . date('Ymd') . '.csv';
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Date', 'Student Code', 'Student Name', 'Roll No', 'Class', 'Status', 'Remarks']);
            foreach ($records as $r) {
                fputcsv($output, [$r->attendance_date, $r->student_code, $r->first_name . ' ' . $r->last_name, $r->roll_number, $r->class_name, $r->status, $r->remarks]);
            }
            fclose($output);
            exit;
        }

        $this->viewData['page_title'] = 'Attendance Report';
        $this->viewData['records'] = $records;
        $this->viewData['classes'] = $classes;
        $this->viewData['classId'] = $classId;
        $this->viewData['dateFrom'] = $dateFrom;
        $this->viewData['dateTo'] = $dateTo;
        $this->adminView('reports/attendance_report');
    }

    public function examReport($examId)
    {
        $this->requireAuth();
        $db = $this->db;

        $exam = $db->query("SELECT * FROM exams WHERE id=? AND deleted_at IS NULL")->bind(1, $examId)->single();
        if (!$exam) {
            showError('Exam not found');
            redirect('reports');
        }

        $subjects = $db->query("SELECT es.*, s.name as subject_name FROM exam_subjects es JOIN subjects s ON es.subject_id=s.id WHERE es.exam_id=? ORDER BY s.name")
            ->bind(1, $examId)->resultSet();

        $results = $db->query("SELECT er.*, s.first_name, s.last_name, s.student_id as student_code, s.roll_number FROM exam_results er JOIN students s ON er.student_id=s.id WHERE er.exam_id=? ORDER BY s.roll_number")
            ->bind(1, $examId)->resultSet();

        $format = $this->getGet('format', 'html');

        if ($format === 'csv') {
            $filename = 'exam_report_' . $examId . '_' . date('Ymd') . '.csv';
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            $headers = ['Student Code', 'Roll No', 'Student Name'];
            foreach ($subjects as $sub) {
                $headers[] = $sub->subject_name . ' (' . $sub->max_marks . ')';
            }
            $headers[] = 'Total';
            $headers[] = 'Percentage';
            $headers[] = 'Grade';
            fputcsv($output, $headers);

            foreach ($results as $r) {
                $row = [$r->student_code, $r->roll_number, $r->first_name . ' ' . $r->last_name];
                $subjectMarks = $db->query("SELECT es.max_marks, er2.total_marks, es.subject_id FROM exam_results er2 JOIN exam_subjects es ON er2.exam_subject_id=es.id WHERE er2.student_id=? AND er2.exam_id=?")
                    ->bind(1, $r->student_id)->bind(2, $examId)->resultSet();
                $total = 0;
                $maxTotal = 0;
                $marksBySubject = [];
                foreach ($subjectMarks as $sm) {
                    $marksBySubject[$sm->subject_id] = $sm->total_marks;
                    $total += $sm->total_marks;
                    $maxTotal += $sm->max_marks;
                }
                foreach ($subjects as $sub) {
                    $row[] = $marksBySubject[$sub->subject_id] ?? '-';
                }
                $row[] = $total;
                $pct = $maxTotal > 0 ? round(($total / $maxTotal) * 100, 2) : 0;
                $row[] = $pct . '%';
                $grade = $db->query("SELECT grade FROM grade_system WHERE ? BETWEEN min_percentage AND max_percentage LIMIT 1")->bind(1, $pct)->single();
                $row[] = $grade ? $grade->grade : '-';
                fputcsv($output, $row);
            }
            fclose($output);
            exit;
        }

        $this->viewData['page_title'] = 'Exam Report - ' . $exam->title;
        $this->viewData['exam'] = $exam;
        $this->viewData['subjects'] = $subjects;
        $this->viewData['results'] = $results;
        $this->adminView('reports/exam_report');
    }

    public function teacherReport()
    {
        $this->requireAdmin();
        $db = $this->db;

        $format = $this->getGet('format', 'html');
        $teachers = $db->query("SELECT u.*, GROUP_CONCAT(DISTINCT c.name SEPARATOR ', ') as assigned_classes FROM users u LEFT JOIN teacher_subjects ts ON u.id=ts.teacher_id LEFT JOIN classes c ON ts.class_id=c.id WHERE u.role_id=? AND u.deleted_at IS NULL GROUP BY u.id ORDER BY u.full_name")
            ->bind(1, ROLE_TEACHER)->resultSet();

        if ($format === 'csv') {
            $filename = 'teacher_report_' . date('Ymd') . '.csv';
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Full Name', 'Email', 'Phone', 'Qualification', 'Experience', 'Assigned Classes', 'Status']);
            foreach ($teachers as $t) {
                fputcsv($output, [$t->full_name, $t->email, $t->phone, $t->qualification, $t->experience_years, $t->assigned_classes, $t->status]);
            }
            fclose($output);
            exit;
        }

        $this->viewData['page_title'] = 'Teacher List Report';
        $this->viewData['teachers'] = $teachers;
        $this->adminView('reports/teacher_report');
    }

    public function classReport($classId)
    {
        $this->requireAdmin();
        $db = $this->db;

        $class = $db->query("SELECT * FROM classes WHERE id=? AND deleted_at IS NULL")->bind(1, $classId)->single();
        if (!$class) {
            showError('Class not found');
            redirect('reports');
        }

        $students = $db->query("SELECT * FROM students WHERE class_id=? AND deleted_at IS NULL ORDER BY roll_number")->bind(1, $classId)->resultSet();
        $subjects = $db->query("SELECT s.* FROM subjects s JOIN class_subjects cs ON s.id=cs.subject_id WHERE cs.class_id=? ORDER BY s.name")->bind(1, $classId)->resultSet();

        $attendanceSummary = $db->query("SELECT ROUND(AVG(CASE WHEN status='present' THEN 100 ELSE 0 END),1) as pct FROM attendance a JOIN students s ON a.student_id=s.id WHERE s.class_id=?")
            ->bind(1, $classId)->single()->pct ?? 0;

        $feeSummary = $db->query("SELECT COALESCE(SUM(total_amount),0) as total, COALESCE(SUM(paid_amount),0) as paid, COALESCE(SUM(due_amount),0) as due FROM fee_invoices fi JOIN students s ON fi.student_id=s.id WHERE s.class_id=? AND fi.deleted_at IS NULL")
            ->bind(1, $classId)->single();

        $this->viewData['page_title'] = 'Class Report - ' . $class->name;
        $this->viewData['class'] = $class;
        $this->viewData['students'] = $students;
        $this->viewData['subjects'] = $subjects;
        $this->viewData['attendance_summary'] = $attendanceSummary;
        $this->viewData['fee_summary'] = $feeSummary;
        $this->adminView('reports/class_report');
    }

    public function generateReportCard($studentId, $examId)
    {
        $db = $this->db;

        $student = $db->query("SELECT s.*, c.name as class_name, d.name as division_name FROM students s LEFT JOIN classes c ON s.class_id=c.id LEFT JOIN divisions d ON s.division_id=d.id WHERE s.id=? AND s.deleted_at IS NULL")
            ->bind(1, $studentId)->single();

        $exam = $db->query("SELECT * FROM exams WHERE id=? AND deleted_at IS NULL")->bind(1, $examId)->single();

        if (!$student || !$exam) {
            showError('Student or Exam not found');
            redirect('reports');
        }

        $subjects = $db->query("SELECT es.*, s.name as subject_name FROM exam_subjects es JOIN subjects s ON es.subject_id=s.id WHERE es.exam_id=? ORDER BY s.name")
            ->bind(1, $examId)->resultSet();

        $results = $db->query("SELECT * FROM exam_results WHERE student_id=? AND exam_id=?")
            ->bind(1, $studentId)->bind(2, $examId)->resultSet();

        $resultsBySubject = [];
        foreach ($results as $r) {
            $resultsBySubject[$r->exam_subject_id] = $r;
        }

        $totalMarks = 0;
        $maxMarks = 0;
        $subjectRows = [];
        foreach ($subjects as $sub) {
            $marks = isset($resultsBySubject[$sub->id]) ? $resultsBySubject[$sub->id]->total_marks : '-';
            $max = $sub->max_marks;
            $pct = $marks !== '-' && $max > 0 ? round(($marks / $max) * 100, 2) : 0;
            $gradeRow = $pct > 0 ? $db->query("SELECT * FROM grade_system WHERE ? BETWEEN min_percentage AND max_percentage LIMIT 1")->bind(1, $pct)->single() : null;
            $subjectRows[] = [
                'name' => $sub->subject_name,
                'max_marks' => $max,
                'marks' => $marks,
                'percentage' => $pct,
                'grade' => $gradeRow ? $gradeRow->grade : '-',
            ];
            if ($marks !== '-') {
                $totalMarks += $marks;
                $maxMarks += $max;
            }
        }

        $overallPct = $maxMarks > 0 ? round(($totalMarks / $maxMarks) * 100, 2) : 0;
        $overallGrade = $overallPct > 0 ? $db->query("SELECT * FROM grade_system WHERE ? BETWEEN min_percentage AND max_percentage LIMIT 1")->bind(1, $overallPct)->single() : null;

        $rank = $db->query("SELECT COUNT(*)+1 as rank FROM (SELECT AVG(total_marks/es.max_marks*100) as avg FROM exam_results er JOIN exam_subjects es ON er.exam_subject_id=es.id WHERE er.exam_id=? GROUP BY er.student_id) t WHERE t.avg > ?")
            ->bind(1, $examId)->bind(2, $overallPct)->single()->rank ?? '-';

        $this->viewData['page_title'] = 'Report Card';
        $this->viewData['student'] = $student;
        $this->viewData['exam'] = $exam;
        $this->viewData['subject_rows'] = $subjectRows;
        $this->viewData['total_marks'] = $totalMarks;
        $this->viewData['max_marks'] = $maxMarks;
        $this->viewData['overall_pct'] = $overallPct;
        $this->viewData['overall_grade'] = $overallGrade;
        $this->viewData['rank'] = $rank;
        $this->viewData['settings'] = $this->loadSettings();
        $this->viewSimple('reports/report_card');
    }

    public function generateIDCard($studentId)
    {
        $db = $this->db;

        $student = $db->query("SELECT s.*, c.name as class_name, d.name as division_name FROM students s LEFT JOIN classes c ON s.class_id=c.id LEFT JOIN divisions d ON s.division_id=d.id WHERE s.id=? AND s.deleted_at IS NULL")
            ->bind(1, $studentId)->single();

        if (!$student) {
            showError('Student not found');
            redirect('reports');
        }

        $this->viewData['page_title'] = 'ID Card';
        $this->viewData['student'] = $student;
        $this->viewData['settings'] = $this->loadSettings();
        $this->viewSimple('reports/id_card');
    }

    public function generateCertificate($studentId, $type)
    {
        $db = $this->db;

        $student = $db->query("SELECT s.*, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id=c.id WHERE s.id=? AND s.deleted_at IS NULL")
            ->bind(1, $studentId)->single();

        if (!$student) {
            showError('Student not found');
            redirect('reports');
        }

        $validTypes = ['tc', 'character', 'bonafide', 'transfer'];
        if (!in_array($type, $validTypes)) {
            showError('Invalid certificate type');
            redirect('reports');
        }

        $this->viewData['page_title'] = 'Generate Certificate';
        $this->viewData['student'] = $student;
        $this->viewData['certificate_type'] = $type;
        $this->viewData['settings'] = $this->loadSettings();
        $this->viewSimple('reports/certificate');
    }

    public function exportToExcel($type, $filters = [])
    {
        $this->requireAdmin();
        redirect('reports/' . $type . '?format=csv&' . http_build_query($filters));
    }

    public function exportToPDF($type, $filters = [])
    {
        $this->requireAdmin();
        $hash = md5(time());
        Session::set('pdf_export_' . $hash, ['type' => $type, 'filters' => $filters]);
        redirect('reports/print/' . $type . '/' . $hash);
    }

    public function printReport($type, $hash)
    {
        $data = Session::get('pdf_export_' . $hash);
        if (!$data) {
            showError('Invalid print request');
            redirect('reports');
        }

        $this->viewData['print_mode'] = true;
        $this->viewData['page_title'] = 'Print Report';

        switch ($data['type']) {
            case 'student-list':
                $this->studentList();
                break;
            case 'fee-report':
                $this->feeReport();
                break;
            case 'attendance-report':
                $this->attendanceReport();
                break;
            default:
                showError('Invalid report type');
                redirect('reports');
        }
    }
}
