<?php
require_once __DIR__ . '/BaseController.php';

class ExamsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $pageTitle = 'Manage Exams';
        $conditions = ['e.deleted_at IS NULL'];
        $params = [];

        if ($classId = $this->getGet('class_id')) {
            $conditions[] = 'e.class_id = ?';
            $params[] = $classId;
        }
        if ($type = $this->getGet('type')) {
            $conditions[] = 'e.type = ?';
            $params[] = $type;
        }
        if (($status = $this->getGet('status')) !== '') {
            if ($status === 'published') {
                $conditions[] = 'e.is_published = 1';
            } elseif ($status === 'draft') {
                $conditions[] = 'e.is_published = 0';
            }
        }
        if ($search = $this->getGet('search')) {
            $conditions[] = 'e.title LIKE ?';
            $params[] = "%{$search}%";
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM exams e WHERE {$where}";
        $query = "SELECT e.*, c.name as class_name,
            (SELECT COUNT(*) FROM exam_subjects es WHERE es.exam_id = e.id) as subject_count,
            (SELECT COUNT(*) FROM exam_results er WHERE er.exam_id = e.id) as result_count
            FROM exams e
            LEFT JOIN classes c ON e.class_id = c.id
            WHERE {$where} ORDER BY e.exam_date DESC, e.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $exams = $result['items'];
        $pagination = $result['pagination'];

        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $this->adminView('exams/index', compact('pageTitle', 'exams', 'pagination', 'classes', 'classId', 'type', 'status', 'search'));
    }

    public function create()
    {
        $pageTitle = 'Create Exam';
        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $academicYears = getAcademicYears();
        $data = [];
        $this->adminView('exams/form', compact('pageTitle', 'classes', 'academicYears', 'data'));
    }

    public function store()
    {
        if (!Security::checkRequestMethod('POST')) {
            showError('Invalid request method');
            redirect('exams/create');
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'title' => 'required|max:300',
            'type' => 'required|in:unit_test,mid_term,final,quiz,monthly,quarterly,half_yearly,annual,entrance,other',
            'class_id' => 'required|integer',
            'max_marks' => 'required|numeric|min:1',
            'pass_marks' => 'required|numeric|min:0',
            'exam_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            setOld($data);
            showError('Please fix the errors below.');
            $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $academicYears = getAcademicYears();
            $this->adminView('exams/form', compact('pageTitle', 'classes', 'academicYears', 'data'));
            return;
        }

        $academicYear = getCurrentAcademicYear();
        if (!$academicYear) {
            showError('No active academic year found');
            redirect('exams/create');
        }

        try {
            $duration = null;
            if (!empty($data['start_time']) && !empty($data['end_time'])) {
                $s = strtotime($data['start_time']);
                $e = strtotime($data['end_time']);
                if ($e > $s) {
                    $duration = round(($e - $s) / 60);
                }
            }

            $this->db->query("INSERT INTO exams (academic_year_id, class_id, title, type, description, max_marks, pass_marks, exam_date, start_time, end_time, duration_minutes, room, is_published, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, NOW(), NOW())")
                ->bind(1, $academicYear->id)
                ->bind(2, $data['class_id'])
                ->bind(3, $data['title'])
                ->bind(4, $data['type'])
                ->bind(5, $data['description'] ?? null)
                ->bind(6, $data['max_marks'])
                ->bind(7, $data['pass_marks'])
                ->bind(8, $data['exam_date'])
                ->bind(9, $data['start_time'])
                ->bind(10, $data['end_time'])
                ->bind(11, $duration)
                ->bind(12, $data['room'] ?? null)
                ->bind(13, $this->viewData['user_id'])
                ->execute();

            $examId = $this->db->lastInsertId();
            Audit::log('create', 'exams', $examId, "Created exam {$data['title']}");

            showSuccess('Exam created successfully');
            redirect('exams/show/' . $examId);
        } catch (Exception $e) {
            showError('Failed to create exam: ' . $e->getMessage());
            $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $academicYears = getAcademicYears();
            $this->adminView('exams/form', compact('pageTitle', 'classes', 'academicYears', 'data'));
        }
    }

    public function show($id)
    {
        $exam = $this->db->query("SELECT e.*, c.name as class_name, ay.name as academic_year_name, u.full_name as created_by_name
            FROM exams e
            LEFT JOIN classes c ON e.class_id = c.id
            LEFT JOIN academic_years ay ON e.academic_year_id = ay.id
            LEFT JOIN users u ON e.created_by = u.id
            WHERE e.id = ? AND e.deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$exam) {
            showError('Exam not found');
            redirect('exams');
        }

        $pageTitle = htmlspecialchars($exam->title);

        $subjects = $this->db->query("SELECT es.*, s.name as subject_name, s.code as subject_code
            FROM exam_subjects es
            LEFT JOIN subjects s ON es.subject_id = s.id
            WHERE es.exam_id = ? ORDER BY s.name")
            ->bind(1, $id)->resultSet();

        $totalStudents = $this->db->query("SELECT COUNT(*) as count FROM students WHERE class_id = ? AND deleted_at IS NULL AND status = 'active'")
            ->bind(1, $exam->class_id)->single()->count;

        $resultCount = $this->db->query("SELECT COUNT(DISTINCT student_id) as count FROM exam_results WHERE exam_id = ?")
            ->bind(1, $id)->single()->count;

        $subjectsAvailable = $this->db->query("SELECT id, name FROM subjects WHERE class_id = ? AND deleted_at IS NULL ORDER BY name")
            ->bind(1, $exam->class_id)->resultSet();

        $this->adminView('exams/view', compact('pageTitle', 'exam', 'subjects', 'totalStudents', 'resultCount', 'subjectsAvailable'));
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Exam';
        $exam = $this->db->query("SELECT * FROM exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$exam) {
            showError('Exam not found');
            redirect('exams');
        }

        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $academicYears = getAcademicYears();

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'title' => 'required|max:300',
                'type' => 'required|in:unit_test,mid_term,final,quiz,monthly,quarterly,half_yearly,annual,entrance,other',
                'class_id' => 'required|integer',
                'max_marks' => 'required|numeric|min:1',
                'pass_marks' => 'required|numeric|min:0',
                'exam_date' => 'required|date',
                'start_time' => 'required',
                'end_time' => 'required',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $this->adminView('exams/form', compact('pageTitle', 'exam', 'classes', 'academicYears', 'data'));
                return;
            }

            try {
                $duration = null;
                if (!empty($data['start_time']) && !empty($data['end_time'])) {
                    $s = strtotime($data['start_time']);
                    $e = strtotime($data['end_time']);
                    if ($e > $s) {
                        $duration = round(($e - $s) / 60);
                    }
                }

                $this->db->query("UPDATE exams SET title = ?, type = ?, class_id = ?, description = ?, max_marks = ?, pass_marks = ?, exam_date = ?, start_time = ?, end_time = ?, duration_minutes = ?, room = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['title'])
                    ->bind(2, $data['type'])
                    ->bind(3, $data['class_id'])
                    ->bind(4, $data['description'] ?? null)
                    ->bind(5, $data['max_marks'])
                    ->bind(6, $data['pass_marks'])
                    ->bind(7, $data['exam_date'])
                    ->bind(8, $data['start_time'])
                    ->bind(9, $data['end_time'])
                    ->bind(10, $duration)
                    ->bind(11, $data['room'] ?? null)
                    ->bind(12, $id)
                    ->execute();

                Audit::log('update', 'exams', $id, "Updated exam {$data['title']}");
                showSuccess('Exam updated successfully');
                redirect('exams/show/' . $id);
            } catch (Exception $e) {
                showError('Failed to update exam: ' . $e->getMessage());
                $this->adminView('exams/form', compact('pageTitle', 'exam', 'classes', 'academicYears', 'data'));
            }
            return;
        }

        $data = [];
        $this->adminView('exams/form', compact('pageTitle', 'exam', 'classes', 'academicYears', 'data'));
    }

    public function update($id)
    {
        $this->edit($id);
    }

    public function delete($id)
    {
        if (!$this->validateCSRF()) return;

        $exam = $this->db->query("SELECT * FROM exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$exam) {
            if (isAjaxRequest()) {
                $this->jsonError('Exam not found');
            }
            showError('Exam not found');
            redirect('exams');
        }

        try {
            $this->db->query("UPDATE exams SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'exams', $id, "Soft deleted exam {$exam->title}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Exam deleted successfully');
            }
            showSuccess('Exam deleted successfully');
            redirect('exams');
        } catch (Exception $e) {
            $msg = 'Failed to delete exam: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('exams');
        }
    }

    public function schedule()
    {
        $pageTitle = 'Exam Schedule';
        $month = $this->getGet('month', date('m'));
        $year = $this->getGet('year', date('Y'));
        $classId = $this->getGet('class_id');

        $conditions = ['e.deleted_at IS NULL', 'MONTH(e.exam_date) = ?', 'YEAR(e.exam_date) = ?'];
        $params = [$month, $year];

        if ($classId) {
            $conditions[] = 'e.class_id = ?';
            $params[] = $classId;
        }

        $where = implode(' AND ', $conditions);

        $exams = $this->db->query("SELECT e.*, c.name as class_name,
            (SELECT GROUP_CONCAT(s.name SEPARATOR ', ') FROM exam_subjects es LEFT JOIN subjects s ON es.subject_id = s.id WHERE es.exam_id = e.id) as subject_names
            FROM exams e
            LEFT JOIN classes c ON e.class_id = c.id
            WHERE {$where} ORDER BY e.exam_date ASC, e.start_time ASC")
            ->resultSet();

        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        $this->adminView('exams/schedule', compact('pageTitle', 'exams', 'month', 'year', 'classId', 'classes'));
    }

    public function addSubject($examId)
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $exam = $this->db->query("SELECT * FROM exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $examId)->single();

        if (!$exam) {
            $this->jsonError('Exam not found');
            return;
        }

        $data = $this->getPost();
        $subjectId = $data['subject_id'] ?? null;
        if (!$subjectId) {
            $this->jsonError('Subject is required');
            return;
        }

        $existing = $this->db->query("SELECT id FROM exam_subjects WHERE exam_id = ? AND subject_id = ?")
            ->bind(1, $examId)->bind(2, $subjectId)->single();

        if ($existing) {
            $this->jsonError('Subject already added to this exam');
            return;
        }

        try {
            $this->db->query("INSERT INTO exam_subjects (exam_id, subject_id, max_marks, pass_marks, exam_date, start_time, end_time, duration_minutes, room, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())")
                ->bind(1, $examId)
                ->bind(2, $subjectId)
                ->bind(3, $data['max_marks'] ?? $exam->max_marks)
                ->bind(4, $data['pass_marks'] ?? $exam->pass_marks)
                ->bind(5, $data['exam_date'] ?? $exam->exam_date)
                ->bind(6, $data['start_time'] ?? $exam->start_time)
                ->bind(7, $data['end_time'] ?? $exam->end_time)
                ->bind(8, $data['duration_minutes'] ?? $exam->duration_minutes)
                ->bind(9, $data['room'] ?? $exam->room)
                ->execute();

            Audit::log('add_subject', 'exam_subjects', $this->db->lastInsertId(), "Added subject to exam {$exam->title}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Subject added successfully');
            }
            showSuccess('Subject added successfully');
            redirect('exams/show/' . $examId);
        } catch (Exception $e) {
            $msg = 'Failed to add subject: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('exams/show/' . $examId);
        }
    }

    public function removeSubject($examId, $subjectId)
    {
        if (!$this->validateCSRF()) return;

        $this->db->query("DELETE FROM exam_subjects WHERE exam_id = ? AND subject_id = ?")
            ->bind(1, $examId)->bind(2, $subjectId)->execute();

        Audit::log('remove_subject', 'exam_subjects', 0, "Removed subject from exam");
        showSuccess('Subject removed successfully');
        redirect('exams/show/' . $examId);
    }

    public function results($examId)
    {
        $exam = $this->db->query("SELECT e.*, c.name as class_name FROM exams e LEFT JOIN classes c ON e.class_id = c.id WHERE e.id = ? AND e.deleted_at IS NULL")
            ->bind(1, $examId)->single();

        if (!$exam) {
            showError('Exam not found');
            redirect('exams');
        }

        $pageTitle = 'Results - ' . htmlspecialchars($exam->title);

        $subjects = $this->db->query("SELECT es.*, s.name as subject_name FROM exam_subjects es LEFT JOIN subjects s ON es.subject_id = s.id WHERE es.exam_id = ? ORDER BY s.name")
            ->bind(1, $examId)->resultSet();

        $selectedSubjectId = $this->getGet('subject_id');
        $results = [];

        if ($selectedSubjectId) {
            $results = $this->db->query("SELECT er.*, s.student_id as student_code, s.first_name, s.last_name, s.roll_number
                FROM exam_results er
                LEFT JOIN students s ON er.student_id = s.id
                WHERE er.exam_id = ? AND (er.exam_subject_id = ? OR ? IS NULL)
                ORDER BY s.roll_number ASC")
                ->bind(1, $examId)->bind(2, $selectedSubjectId)->bind(3, $selectedSubjectId)->resultSet();
        }

        $students = [];
        if ($selectedSubjectId) {
            $existingStudentIds = array_map(function ($r) { return $r->student_id; }, $results);
            $students = $this->db->query("SELECT id, student_id, first_name, last_name, roll_number FROM students WHERE class_id = ? AND deleted_at IS NULL AND status = 'active' ORDER BY roll_number ASC")
                ->bind(1, $exam->class_id)->resultSet();
        }

        $grades = $this->db->query("SELECT * FROM grade_system ORDER BY min_percentage DESC")->resultSet();

        $this->adminView('exams/results', compact('pageTitle', 'exam', 'subjects', 'selectedSubjectId', 'results', 'students', 'grades'));
    }

    public function resultEntry($examId, $subjectId)
    {
        $exam = $this->db->query("SELECT * FROM exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $examId)->single();

        if (!$exam) {
            showError('Exam not found');
            redirect('exams');
        }

        $examSubject = $this->db->query("SELECT es.*, s.name as subject_name FROM exam_subjects es LEFT JOIN subjects s ON es.subject_id = s.id WHERE es.exam_id = ? AND es.subject_id = ?")
            ->bind(1, $examId)->bind(2, $subjectId)->single();

        if (!$examSubject) {
            showError('Subject not found in this exam');
            redirect('exams/show/' . $examId);
        }

        $pageTitle = 'Enter Results - ' . htmlspecialchars($exam->title);

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $marksList = $this->getPost('marks', []);
            $this->db->beginTransaction();
            try {
                foreach ($marksList as $studentId => $totalMarks) {
                    if ($totalMarks === '' || $totalMarks === null) continue;

                    $totalMarks = floatval($totalMarks);
                    $maxMarks = floatval($examSubject->max_marks);
                    $percentage = $maxMarks > 0 ? round(($totalMarks / $maxMarks) * 100, 2) : 0;

                    $grade = null;
                    $gradePoint = null;
                    $gradeRow = $this->db->query("SELECT * FROM grade_system WHERE ? BETWEEN min_percentage AND max_percentage LIMIT 1")
                        ->bind(1, $percentage)->single();
                    if ($gradeRow) {
                        $grade = $gradeRow->grade;
                        $gradePoint = $gradeRow->grade_point;
                    }

                    $existing = $this->db->query("SELECT id FROM exam_results WHERE exam_id = ? AND exam_subject_id = ? AND student_id = ?")
                        ->bind(1, $examId)->bind(2, $this->db->query("SELECT id FROM exam_subjects WHERE exam_id = ? AND subject_id = ?")->bind(1, $examId)->bind(2, $subjectId)->single()->id)
                        ->bind(3, $studentId)->single();

                    $esId = $this->db->query("SELECT id FROM exam_subjects WHERE exam_id = ? AND subject_id = ?")
                        ->bind(1, $examId)->bind(2, $subjectId)->single()->id;

                    if ($existing) {
                        $this->db->query("UPDATE exam_results SET total_marks = ?, max_marks = ?, grade = ?, grade_point = ?, remarks = ?, updated_at = NOW() WHERE id = ?")
                            ->bind(1, $totalMarks)
                            ->bind(2, $maxMarks)
                            ->bind(3, $grade)
                            ->bind(4, $gradePoint)
                            ->bind(5, $this->getPost('remarks_' . $studentId) ?? null)
                            ->bind(6, $existing->id)
                            ->execute();
                    } else {
                        $this->db->query("INSERT INTO exam_results (exam_id, exam_subject_id, student_id, total_marks, max_marks, grade, grade_point, remarks, entered_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                            ->bind(1, $examId)
                            ->bind(2, $esId)
                            ->bind(3, $studentId)
                            ->bind(4, $totalMarks)
                            ->bind(5, $maxMarks)
                            ->bind(6, $grade)
                            ->bind(7, $gradePoint)
                            ->bind(8, $this->getPost('remarks_' . $studentId) ?? null)
                            ->bind(9, $this->viewData['user_id'])
                            ->execute();
                    }
                }

                Audit::log('enter_results', 'exam_results', $examId, "Entered results for exam {$exam->title}");
                $this->db->commit();

                showSuccess('Results saved successfully');
                redirect('exams/results/' . $examId . '?subject_id=' . $subjectId);
            } catch (Exception $e) {
                $this->db->rollback();
                showError('Failed to save results: ' . $e->getMessage());
                redirect('exams/result-entry/' . $examId . '/' . $subjectId);
            }
            return;
        }

        redirect('exams/results/' . $examId . '?subject_id=' . $subjectId);
    }

    public function resultStore()
    {
        $examId = $this->getPost('exam_id');
        $subjectId = $this->getPost('subject_id');
        if ($examId && $subjectId) {
            $this->resultEntry($examId, $subjectId);
        } else {
            showError('Invalid request');
            redirect('exams');
        }
    }

    public function publishResults($examId)
    {
        if (!$this->validateCSRF()) return;

        $exam = $this->db->query("SELECT * FROM exams WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $examId)->single();

        if (!$exam) {
            $this->jsonError('Exam not found');
            return;
        }

        try {
            $this->db->query("UPDATE exams SET is_published = 1, updated_at = NOW() WHERE id = ?")
                ->bind(1, $examId)->execute();

            $this->db->query("UPDATE exam_results SET is_published = 1 WHERE exam_id = ?")
                ->bind(1, $examId)->execute();

            Audit::log('publish_results', 'exams', $examId, "Published results for exam {$exam->title}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Results published successfully');
            }
            showSuccess('Results published successfully');
            redirect('exams/show/' . $examId);
        } catch (Exception $e) {
            $msg = 'Failed to publish results: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('exams/show/' . $examId);
        }
    }

    public function markSheet($examId)
    {
        $exam = $this->db->query("SELECT e.*, c.name as class_name, ay.name as academic_year_name
            FROM exams e
            LEFT JOIN classes c ON e.class_id = c.id
            LEFT JOIN academic_years ay ON e.academic_year_id = ay.id
            WHERE e.id = ? AND e.deleted_at IS NULL")
            ->bind(1, $examId)->single();

        if (!$exam) {
            showError('Exam not found');
            redirect('exams');
        }

        $subjects = $this->db->query("SELECT es.*, s.name as subject_name FROM exam_subjects es LEFT JOIN subjects s ON es.subject_id = s.id WHERE es.exam_id = ? ORDER BY s.name")
            ->bind(1, $examId)->resultSet();

        $results = $this->db->query("SELECT er.*, s.student_id as student_code, s.first_name, s.last_name, s.roll_number
            FROM exam_results er
            LEFT JOIN students s ON er.student_id = s.id
            WHERE er.exam_id = ? AND er.is_published = 1
            ORDER BY s.roll_number ASC")
            ->bind(1, $examId)->resultSet();

        $grouped = [];
        foreach ($results as $r) {
            $sid = $r->student_id;
            if (!isset($grouped[$sid])) {
                $grouped[$sid] = ['student' => $r, 'subjects' => [], 'total' => 0, 'max' => 0];
            }
            $grouped[$sid]['subjects'][] = $r;
            $grouped[$sid]['total'] += $r->total_marks;
            $grouped[$sid]['max'] += $r->max_marks;
        }

        $settings = $this->loadSettings();
        $pageTitle = 'Marksheet - ' . htmlspecialchars($exam->title);

        require_once dirname(__DIR__) . '/views/layouts/admin_header.php';
        ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0"><?= htmlspecialchars($exam->title) ?> - Marksheet</h5>
            <div>
                <button onclick="window.print()" class="btn btn-primary btn-sm">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="<?= baseUrl('exams/show/' . $examId) ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <div class="text-center mb-4">
                    <h4><?= htmlspecialchars($settings['school_name'] ?? SITE_NAME) ?></h4>
                    <h5><?= htmlspecialchars($exam->title) ?></h5>
                    <p class="text-muted">Class: <?= htmlspecialchars($exam->class_name) ?> | Academic Year: <?= htmlspecialchars($exam->academic_year_name) ?></p>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Roll No</th>
                                <th>Student Name</th>
                                <?php foreach ($subjects as $sub): ?>
                                    <th><?= htmlspecialchars($sub->subject_name) ?> <small>(<?= (int)$sub->max_marks ?>)</small></th>
                                <?php endforeach; ?>
                                <th>Total</th>
                                <th>Max</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($grouped as $sid => $g): ?>
                                <?php
                                $pct = $g['max'] > 0 ? round(($g['total'] / $g['max']) * 100, 2) : 0;
                                $gradeRow = $this->db->query("SELECT * FROM grade_system WHERE ? BETWEEN min_percentage AND max_percentage LIMIT 1")
                                    ->bind(1, $pct)->single();
                                ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($g['student']->roll_number ?? '-') ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($g['student']->first_name . ' ' . $g['student']->last_name) ?></td>
                                    <?php foreach ($subjects as $sub): ?>
                                        <?php
                                        $found = null;
                                        foreach ($g['subjects'] as $er) {
                                            if ($er->exam_subject_id == $sub->id) {
                                                $found = $er;
                                                break;
                                            }
                                        }
                                        ?>
                                        <td class="<?= $found && $found->total_marks >= ($sub->pass_marks ?? 0) ? 'text-success' : 'text-danger' ?>">
                                            <?= $found ? (float)$found->total_marks : '-' ?>
                                        </td>
                                    <?php endforeach; ?>
                                    <td class="fw-bold"><?= (float)$g['total'] ?></td>
                                    <td><?= (float)$g['max'] ?></td>
                                    <td class="fw-bold"><?= $pct ?>%</td>
                                    <td><?= $gradeRow ? htmlspecialchars($gradeRow->grade) : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($grouped)): ?>
                                <tr><td colspan="<?= 8 + count($subjects) ?>" class="text-center text-muted py-3">No results published yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php
        require_once dirname(__DIR__) . '/views/layouts/admin_footer.php';
        exit;
    }

    public function reportCard($studentId, $examId)
    {
        $exam = $this->db->query("SELECT e.*, c.name as class_name, ay.name as academic_year_name
            FROM exams e
            LEFT JOIN classes c ON e.class_id = c.id
            LEFT JOIN academic_years ay ON e.academic_year_id = ay.id
            WHERE e.id = ? AND e.deleted_at IS NULL")
            ->bind(1, $examId)->single();

        $student = $this->db->query("SELECT * FROM students WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $studentId)->single();

        if (!$exam || !$student) {
            showError('Exam or Student not found');
            redirect('exams');
        }

        $subjects = $this->db->query("SELECT es.*, s.name as subject_name FROM exam_subjects es LEFT JOIN subjects s ON es.subject_id = s.id WHERE es.exam_id = ? ORDER BY s.name")
            ->bind(1, $examId)->resultSet();

        $results = $this->db->query("SELECT er.* FROM exam_results er WHERE er.exam_id = ? AND er.student_id = ? AND er.is_published = 1")
            ->bind(1, $examId)->bind(2, $studentId)->resultSet();

        $resultMap = [];
        $totalObtained = 0;
        $totalMax = 0;
        foreach ($results as $r) {
            $resultMap[$r->exam_subject_id] = $r;
            $totalObtained += $r->total_marks;
            $totalMax += $r->max_marks;
        }

        $percentage = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 2) : 0;
        $gradeRow = $this->db->query("SELECT * FROM grade_system WHERE ? BETWEEN min_percentage AND max_percentage LIMIT 1")
            ->bind(1, $percentage)->single();

        $settings = $this->loadSettings();
        $pageTitle = 'Report Card - ' . htmlspecialchars($student->first_name . ' ' . $student->last_name);

        require_once dirname(__DIR__) . '/views/layouts/admin_header.php';
        ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Report Card</h5>
            <div>
                <button onclick="window.print()" class="btn btn-primary btn-sm">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="<?= baseUrl('exams/marksheet/' . $examId) ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <div class="text-center mb-4">
                    <h4><?= htmlspecialchars($settings['school_name'] ?? SITE_NAME) ?></h4>
                    <h5>Report Card</h5>
                    <p class="text-muted"><?= htmlspecialchars($exam->title) ?> | <?= htmlspecialchars($exam->academic_year_name) ?></p>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr><th>Student Name:</th><td class="fw-semibold"><?= htmlspecialchars($student->first_name . ' ' . $student->last_name) ?></td></tr>
                            <tr><th>Roll Number:</th><td><?= htmlspecialchars($student->roll_number ?? '-') ?></td></tr>
                            <tr><th>Class:</th><td><?= htmlspecialchars($exam->class_name) ?></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr><th>Student ID:</th><td><?= htmlspecialchars($student->student_id) ?></td></tr>
                            <tr><th>Exam:</th><td><?= htmlspecialchars($exam->title) ?></td></tr>
                            <tr><th>Exam Date:</th><td><?= formatDate($exam->exam_date) ?></td></tr>
                        </table>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Subject</th>
                                <th>Max Marks</th>
                                <th>Marks Obtained</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjects as $sub): ?>
                                <?php $r = $resultMap[$sub->id] ?? null; ?>
                                <tr>
                                    <td><?= htmlspecialchars($sub->subject_name) ?></td>
                                    <td><?= (int)$sub->max_marks ?></td>
                                    <td class="fw-bold <?= $r && $r->total_marks >= $sub->pass_marks ? 'text-success' : 'text-danger' ?>">
                                        <?= $r ? (float)$r->total_marks : '-' ?>
                                    </td>
                                    <td><?= $r ? round(($r->total_marks / $r->max_marks) * 100, 2) . '%' : '-' ?></td>
                                    <td><?= $r ? htmlspecialchars($r->grade ?? '-') : '-' ?></td>
                                    <td><?= $r ? htmlspecialchars($r->remarks ?? '-') : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th class="fw-bold">Total</th>
                                <th><?= (int)$totalMax ?></th>
                                <th class="fw-bold"><?= (float)$totalObtained ?></th>
                                <th class="fw-bold"><?= $percentage ?>%</th>
                                <th><?= $gradeRow ? htmlspecialchars($gradeRow->grade) : '-' ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="text-end mt-3">
                    <p class="text-muted">Generated on: <?= date('d M Y h:i A') ?></p>
                </div>
            </div>
        </div>
        <?php
        require_once dirname(__DIR__) . '/views/layouts/admin_footer.php';
        exit;
    }

    public function gradeSystem()
    {
        $pageTitle = 'Grade System';

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'grade' => 'required|max:10',
                'min_percentage' => 'required|numeric|min:0|max:100',
                'max_percentage' => 'required|numeric|min:0|max:100',
                'grade_point' => 'required|numeric|min:0',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                if (isAjaxRequest()) {
                    $this->jsonValidationError($validator->errorList());
                }
                showError('Please fix the errors below.');
                redirect('exams/grade-system');
                return;
            }

            try {
                $this->db->query("INSERT INTO grade_system (grade, min_percentage, max_percentage, grade_point, description, created_at) VALUES (?, ?, ?, ?, ?, NOW())")
                    ->bind(1, strtoupper($data['grade']))
                    ->bind(2, $data['min_percentage'])
                    ->bind(3, $data['max_percentage'])
                    ->bind(4, $data['grade_point'])
                    ->bind(5, $data['description'] ?? null)
                    ->execute();

                Audit::log('create', 'grade_system', $this->db->lastInsertId(), "Created grade {$data['grade']}");

                if (isAjaxRequest()) {
                    $this->jsonSuccess(null, 'Grade added successfully');
                }
                showSuccess('Grade added successfully');
                redirect('exams/grade-system');
            } catch (Exception $e) {
                $msg = 'Failed to add grade: ' . $e->getMessage();
                if (isAjaxRequest()) {
                    $this->jsonError($msg);
                }
                showError($msg);
                redirect('exams/grade-system');
            }
            return;
        }

        $grades = $this->db->query("SELECT * FROM grade_system ORDER BY min_percentage DESC")->resultSet();
        $this->adminView('exams/grade_system', compact('pageTitle', 'grades'));
    }

    public function gradeSystemEdit($id)
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $grade = $this->db->query("SELECT * FROM grade_system WHERE id = ?")->bind(1, $id)->single();
        if (!$grade) {
            $this->jsonError('Grade not found');
            return;
        }

        $validator = new Validator();
        $rules = [
            'grade' => 'required|max:10',
            'min_percentage' => 'required|numeric|min:0|max:100',
            'max_percentage' => 'required|numeric|min:0|max:100',
            'grade_point' => 'required|numeric|min:0',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        try {
            $this->db->query("UPDATE grade_system SET grade = ?, min_percentage = ?, max_percentage = ?, grade_point = ?, description = ? WHERE id = ?")
                ->bind(1, strtoupper($data['grade']))
                ->bind(2, $data['min_percentage'])
                ->bind(3, $data['max_percentage'])
                ->bind(4, $data['grade_point'])
                ->bind(5, $data['description'] ?? null)
                ->bind(6, $id)
                ->execute();

            Audit::log('update', 'grade_system', $id, "Updated grade {$data['grade']}");
            $this->jsonSuccess(null, 'Grade updated successfully');
        } catch (Exception $e) {
            $this->jsonError('Failed to update grade: ' . $e->getMessage());
        }
    }

    public function gradeSystemDelete($id)
    {
        if (!$this->validateCSRF()) return;

        $grade = $this->db->query("SELECT * FROM grade_system WHERE id = ?")->bind(1, $id)->single();
        if (!$grade) {
            $this->jsonError('Grade not found');
            return;
        }

        try {
            $this->db->query("DELETE FROM grade_system WHERE id = ?")->bind(1, $id)->execute();
            Audit::log('delete', 'grade_system', $id, "Deleted grade {$grade->grade}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Grade deleted successfully');
            }
            showSuccess('Grade deleted successfully');
            redirect('exams/grade-system');
        } catch (Exception $e) {
            $msg = 'Failed to delete grade: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('exams/grade-system');
        }
    }

    public function hallTicket($examId, $studentId)
    {
        $exam = $this->db->query("SELECT e.*, c.name as class_name FROM exams e LEFT JOIN classes c ON e.class_id = c.id WHERE e.id = ? AND e.deleted_at IS NULL")
            ->bind(1, $examId)->single();

        $student = $this->db->query("SELECT * FROM students WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $studentId)->single();

        if (!$exam || !$student) {
            showError('Exam or Student not found');
            redirect('exams');
        }

        $subjects = $this->db->query("SELECT es.*, s.name as subject_name FROM exam_subjects es LEFT JOIN subjects s ON es.subject_id = s.id WHERE es.exam_id = ? ORDER BY s.name")
            ->bind(1, $examId)->resultSet();

        $settings = $this->loadSettings();

        require_once dirname(__DIR__) . '/views/layouts/admin_header.php';
        ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Hall Ticket</h5>
            <div>
                <button onclick="window.print()" class="btn btn-primary btn-sm">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="<?= baseUrl('exams/show/' . $examId) ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <div class="text-center mb-4 border-bottom pb-3">
                    <h3><?= htmlspecialchars($settings['school_name'] ?? SITE_NAME) ?></h3>
                    <h4>Hall Ticket</h4>
                    <p class="text-muted"><?= htmlspecialchars($exam->title) ?> | <?= htmlspecialchars($exam->class_name) ?></p>
                </div>
                <div class="row mb-4">
                    <div class="col-8">
                        <table class="table table-sm table-borderless">
                            <tr><th>Student Name:</th><td class="fw-semibold"><?= htmlspecialchars($student->first_name . ' ' . $student->last_name) ?></td></tr>
                            <tr><th>Roll Number:</th><td><?= htmlspecialchars($student->roll_number ?? '-') ?></td></tr>
                            <tr><th>Student ID:</th><td><?= htmlspecialchars($student->student_id) ?></td></tr>
                            <tr><th>Class:</th><td><?= htmlspecialchars($exam->class_name) ?></td></tr>
                        </table>
                    </div>
                    <div class="col-4 text-center">
                        <div class="border p-2 rounded">
                            <small class="text-muted">Passport Size Photo</small>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Room</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjects as $sub): ?>
                                <tr>
                                    <td><?= htmlspecialchars($sub->subject_name) ?></td>
                                    <td><?= formatDate($sub->exam_date ?? $exam->exam_date) ?></td>
                                    <td><?= $sub->start_time ? date('h:i A', strtotime($sub->start_time)) : ($exam->start_time ? date('h:i A', strtotime($exam->start_time)) : '-') ?></td>
                                    <td><?= htmlspecialchars($sub->room ?? $exam->room ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-4">
                    <p class="text-muted">Generated on: <?= date('d M Y h:i A') ?></p>
                </div>
            </div>
        </div>
        <?php
        require_once dirname(__DIR__) . '/views/layouts/admin_footer.php';
        exit;
    }

    public function seatingArrangement($examId)
    {
        $exam = $this->db->query("SELECT e.*, c.name as class_name FROM exams e LEFT JOIN classes c ON e.class_id = c.id WHERE e.id = ? AND e.deleted_at IS NULL")
            ->bind(1, $examId)->single();

        if (!$exam) {
            showError('Exam not found');
            redirect('exams');
        }

        $pageTitle = 'Seating Arrangement - ' . htmlspecialchars($exam->title);

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $seats = $this->getPost('seats', []);
            try {
                $this->db->query("DELETE FROM exam_seating WHERE exam_id = ?")->bind(1, $examId)->execute();

                foreach ($seats as $studentId => $seatNo) {
                    if (empty($seatNo)) continue;
                    $this->db->query("INSERT INTO exam_seating (exam_id, student_id, seat_number, created_at) VALUES (?, ?, ?, NOW())")
                        ->bind(1, $examId)
                        ->bind(2, $studentId)
                        ->bind(3, $seatNo)
                        ->execute();
                }

                Audit::log('seating', 'exams', $examId, "Updated seating arrangement for exam {$exam->title}");
                showSuccess('Seating arrangement saved successfully');
                redirect('exams/seating/' . $examId);
            } catch (Exception $e) {
                showError('Failed to save seating: ' . $e->getMessage());
                redirect('exams/seating/' . $examId);
            }
            return;
        }

        $students = $this->db->query("SELECT id, student_id, first_name, last_name, roll_number FROM students WHERE class_id = ? AND deleted_at IS NULL AND status = 'active' ORDER BY roll_number ASC")
            ->bind(1, $exam->class_id)->resultSet();

        $existing = $this->db->query("SELECT * FROM exam_seating WHERE exam_id = ?")
            ->bind(1, $examId)->resultSet();
        $seatMap = [];
        foreach ($existing as $s) {
            $seatMap[$s->student_id] = $s->seat_number;
        }

        $this->adminView('exams/seating', compact('pageTitle', 'exam', 'students', 'seatMap'));
    }

    public function questionBank()
    {
        redirect('questions');
    }
}
