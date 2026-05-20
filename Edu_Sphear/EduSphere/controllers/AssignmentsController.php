<?php
require_once __DIR__ . '/BaseController.php';

class AssignmentsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }

    public function index()
    {
        $pageTitle = 'Manage Assignments';
        $conditions = ['a.deleted_at IS NULL'];
        $params = [];

        if (isTeacher()) {
            $conditions[] = 'a.created_by = ?';
            $params[] = $this->viewData['user_id'];
        } elseif (isStudent()) {
            $student = $this->db->query("SELECT class_id FROM students WHERE user_id = ? AND deleted_at IS NULL")
                ->bind(1, $this->viewData['user_id'])->single();
            if ($student) {
                $conditions[] = 'a.class_id = ?';
                $params[] = $student->class_id;
            }
        }

        if ($classId = $this->getGet('class_id')) {
            $conditions[] = 'a.class_id = ?';
            $params[] = $classId;
        }
        if ($subjectId = $this->getGet('subject_id')) {
            $conditions[] = 'a.subject_id = ?';
            $params[] = $subjectId;
        }
        if ($status = $this->getGet('status')) {
            if ($status === 'active') {
                $conditions[] = 'a.due_date >= CURDATE()';
            } elseif ($status === 'overdue') {
                $conditions[] = 'a.due_date < CURDATE()';
            }
        }
        if ($type = $this->getGet('type')) {
            $conditions[] = 'a.assignment_type = ?';
            $params[] = $type;
        }
        if ($search = $this->getGet('search')) {
            $conditions[] = 'a.title LIKE ?';
            $params[] = "%{$search}%";
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM assignments a WHERE {$where}";
        $query = "SELECT a.*, c.name as class_name, s.name as subject_name,
            (SELECT COUNT(*) FROM assignment_submissions asub WHERE asub.assignment_id = a.id AND asub.deleted_at IS NULL) as submission_count,
            (SELECT COUNT(*) FROM assignment_submissions asub WHERE asub.assignment_id = a.id AND asub.status = 'graded') as graded_count
            FROM assignments a
            LEFT JOIN classes c ON a.class_id = c.id
            LEFT JOIN subjects s ON a.subject_id = s.id
            WHERE {$where} ORDER BY a.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $assignments = $result['items'];
        $pagination = $result['pagination'];

        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        $this->adminView('assignments/index', compact('pageTitle', 'assignments', 'pagination', 'classes', 'subjects', 'classId', 'subjectId', 'status', 'type', 'search'));
    }

    public function create()
    {
        if (!isAdmin() && !isTeacher()) {
            showError('Access denied');
            redirect('dashboard');
        }

        $pageTitle = 'Create Assignment';
        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];
        $this->adminView('assignments/form', compact('pageTitle', 'classes', 'data'));
    }

    public function store()
    {
        if (!isAdmin() && !isTeacher()) {
            $this->jsonError('Access denied');
            return;
        }

        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'title' => 'required|max:200',
            'class_id' => 'required|integer',
            'subject_id' => 'required|integer',
            'due_date' => 'required|date',
            'max_marks' => 'required|numeric|min:1|max:1000',
            'assignment_type' => 'required|in:homework,classwork,project,quiz',
            'description' => 'max:5000',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            if (isAjaxRequest()) {
                $this->jsonValidationError($validator->errorList());
            }
            setOld($data);
            showError('Please fix the errors below.');
            $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $this->adminView('assignments/form', compact('pageTitle', 'classes', 'data'));
            return;
        }

        $class = $this->db->query("SELECT id FROM classes WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $data['class_id'])->single();
        if (!$class) {
            showError('Class not found');
            redirect('assignments/create');
        }

        $subject = $this->db->query("SELECT id FROM subjects WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $data['subject_id'])->single();
        if (!$subject) {
            showError('Subject not found');
            redirect('assignments/create');
        }

        $filePath = null;
        $fileName = null;
        if (isset($_FILES['assignment_file']) && $_FILES['assignment_file']['error'] === UPLOAD_ERR_OK) {
            $upload = uploadFile($_FILES['assignment_file'], dirname(__DIR__) . '/uploads/assignments');
            if ($upload['success']) {
                $filePath = 'uploads/assignments/' . $upload['filename'];
                $fileName = $_FILES['assignment_file']['name'];
            } else {
                showError('File upload failed: ' . $upload['message']);
                $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('assignments/form', compact('pageTitle', 'classes', 'data'));
                return;
            }
        }

        try {
            $this->db->query("INSERT INTO assignments (title, description, class_id, subject_id, due_date, max_marks, assignment_type, file_path, file_name, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                ->bind(1, $data['title'])
                ->bind(2, $data['description'] ?? null)
                ->bind(3, $data['class_id'])
                ->bind(4, $data['subject_id'])
                ->bind(5, $data['due_date'])
                ->bind(6, $data['max_marks'])
                ->bind(7, $data['assignment_type'])
                ->bind(8, $filePath)
                ->bind(9, $fileName)
                ->bind(10, $this->viewData['user_id'])
                ->execute();

            $assignmentId = $this->db->lastInsertId();
            Audit::log('create', 'assignments', $assignmentId, "Created assignment {$data['title']}");

            showSuccess('Assignment created successfully');
            redirect('assignments');
        } catch (Exception $e) {
            showError('Failed to create assignment: ' . $e->getMessage());
            $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $this->adminView('assignments/form', compact('pageTitle', 'classes', 'data'));
        }
    }

    public function show($id)
    {
        $assignment = $this->db->query("SELECT a.*, c.name as class_name, s.name as subject_name, u.full_name as teacher_name
            FROM assignments a
            LEFT JOIN classes c ON a.class_id = c.id
            LEFT JOIN subjects s ON a.subject_id = s.id
            LEFT JOIN users u ON a.created_by = u.id
            WHERE a.id = ? AND a.deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$assignment) {
            showError('Assignment not found');
            redirect('assignments');
        }

        $pageTitle = htmlspecialchars($assignment->title);

        $submissions = [];
        if (!isStudent()) {
            $submissions = $this->db->query("
                SELECT asub.*, u.full_name as student_name, u.id as user_id
                FROM assignment_submissions asub
                LEFT JOIN students st ON asub.student_id = st.id
                LEFT JOIN users u ON st.user_id = u.id
                WHERE asub.assignment_id = ? AND asub.deleted_at IS NULL
                ORDER BY asub.submitted_at DESC
            ")->bind(1, $id)->resultSet();
        } else {
            $student = $this->db->query("SELECT id FROM students WHERE user_id = ? AND deleted_at IS NULL")
                ->bind(1, $this->viewData['user_id'])->single();
            if ($student) {
                $submissions = $this->db->query("
                    SELECT * FROM assignment_submissions
                    WHERE assignment_id = ? AND student_id = ? AND deleted_at IS NULL
                    ORDER BY submitted_at DESC
                ")->bind(1, $id)->bind(2, $student->id)->resultSet();
            }
        }

        $totalStudents = $this->db->query("SELECT COUNT(*) as count FROM students WHERE class_id = ? AND deleted_at IS NULL")
            ->bind(1, $assignment->class_id)->single()->count;

        $this->adminView('assignments/view', compact('pageTitle', 'assignment', 'submissions', 'totalStudents'));
    }

    public function edit($id)
    {
        if (!isAdmin() && !isTeacher()) {
            showError('Access denied');
            redirect('dashboard');
        }

        $pageTitle = 'Edit Assignment';
        $assignment = $this->db->query("SELECT * FROM assignments WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$assignment) {
            showError('Assignment not found');
            redirect('assignments');
        }

        if (isTeacher() && $assignment->created_by != $this->viewData['user_id']) {
            showError('You can only edit your own assignments');
            redirect('assignments');
        }

        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'title' => 'required|max:200',
                'class_id' => 'required|integer',
                'subject_id' => 'required|integer',
                'due_date' => 'required|date',
                'max_marks' => 'required|numeric|min:1|max:1000',
                'assignment_type' => 'required|in:homework,classwork,project,quiz',
                'description' => 'max:5000',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $this->adminView('assignments/form', compact('pageTitle', 'assignment', 'classes', 'data'));
                return;
            }

            $filePath = $assignment->file_path;
            $fileName = $assignment->file_name;
            if (isset($_FILES['assignment_file']) && $_FILES['assignment_file']['error'] === UPLOAD_ERR_OK) {
                if ($assignment->file_path) {
                    deleteFile(dirname(__DIR__) . '/' . $assignment->file_path);
                }
                $upload = uploadFile($_FILES['assignment_file'], dirname(__DIR__) . '/uploads/assignments');
                if ($upload['success']) {
                    $filePath = 'uploads/assignments/' . $upload['filename'];
                    $fileName = $_FILES['assignment_file']['name'];
                } else {
                    showError('File upload failed: ' . $upload['message']);
                    $this->adminView('assignments/form', compact('pageTitle', 'assignment', 'classes', 'data'));
                    return;
                }
            }

            try {
                $this->db->query("UPDATE assignments SET title = ?, description = ?, class_id = ?, subject_id = ?, due_date = ?, max_marks = ?, assignment_type = ?, file_path = ?, file_name = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['title'])
                    ->bind(2, $data['description'] ?? null)
                    ->bind(3, $data['class_id'])
                    ->bind(4, $data['subject_id'])
                    ->bind(5, $data['due_date'])
                    ->bind(6, $data['max_marks'])
                    ->bind(7, $data['assignment_type'])
                    ->bind(8, $filePath)
                    ->bind(9, $fileName)
                    ->bind(10, $id)
                    ->execute();

                Audit::log('update', 'assignments', $id, "Updated assignment {$data['title']}");
                showSuccess('Assignment updated successfully');
                redirect('assignments/show/' . $id);
            } catch (Exception $e) {
                showError('Failed to update assignment: ' . $e->getMessage());
                $this->adminView('assignments/form', compact('pageTitle', 'assignment', 'classes', 'data'));
            }
            return;
        }

        $data = [];
        $this->adminView('assignments/form', compact('pageTitle', 'assignment', 'classes', 'data'));
    }

    public function update($id)
    {
        $this->edit($id);
    }

    public function delete($id)
    {
        if (!$this->validateCSRF()) return;

        $assignment = $this->db->query("SELECT * FROM assignments WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$assignment) {
            if (isAjaxRequest()) {
                $this->jsonError('Assignment not found');
            }
            showError('Assignment not found');
            redirect('assignments');
        }

        if (isTeacher() && $assignment->created_by != $this->viewData['user_id']) {
            showError('You can only delete your own assignments');
            redirect('assignments');
        }

        try {
            $this->db->query("UPDATE assignments SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'assignments', $id, "Soft deleted assignment {$assignment->title}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Assignment deleted successfully');
            }
            showSuccess('Assignment deleted successfully');
            redirect('assignments');
        } catch (Exception $e) {
            $msg = 'Failed to delete assignment: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('assignments');
        }
    }

    public function submissions($id)
    {
        if (!isAdmin() && !isTeacher()) {
            showError('Access denied');
            redirect('dashboard');
        }

        $assignment = $this->db->query("SELECT a.*, c.name as class_name, s.name as subject_name
            FROM assignments a
            LEFT JOIN classes c ON a.class_id = c.id
            LEFT JOIN subjects s ON a.subject_id = s.id
            WHERE a.id = ? AND a.deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$assignment) {
            showError('Assignment not found');
            redirect('assignments');
        }

        $pageTitle = 'Submissions - ' . htmlspecialchars($assignment->title);

        $submissions = $this->db->query("
            SELECT asub.*, u.full_name as student_name, u.id as user_id, u.email as student_email
            FROM assignment_submissions asub
            LEFT JOIN students st ON asub.student_id = st.id
            LEFT JOIN users u ON st.user_id = u.id
            WHERE asub.assignment_id = ? AND asub.deleted_at IS NULL
            ORDER BY asub.submitted_at DESC
        ")->bind(1, $id)->resultSet();

        $totalStudents = $this->db->query("SELECT COUNT(*) as count FROM students WHERE class_id = ? AND deleted_at IS NULL")
            ->bind(1, $assignment->class_id)->single()->count;

        $this->adminView('assignments/view', compact('pageTitle', 'assignment', 'submissions', 'totalStudents'));
    }

    public function grade($submissionId)
    {
        if (!isAdmin() && !isTeacher()) {
            showError('Access denied');
            redirect('dashboard');
        }

        $submission = $this->db->query("
            SELECT asub.*, a.title as assignment_title, a.max_marks, a.id as assignment_id,
                   u.full_name as student_name, u.email as student_email
            FROM assignment_submissions asub
            LEFT JOIN assignments a ON asub.assignment_id = a.id
            LEFT JOIN students st ON asub.student_id = st.id
            LEFT JOIN users u ON st.user_id = u.id
            WHERE asub.id = ? AND asub.deleted_at IS NULL
        ")->bind(1, $submissionId)->single();

        if (!$submission) {
            showError('Submission not found');
            redirect('assignments');
        }

        $pageTitle = 'Grade Submission - ' . htmlspecialchars($submission->student_name);

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'marks_obtained' => 'required|numeric|min:0|max:' . $submission->max_marks,
                'feedback' => 'max:2000',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $this->adminView('assignments/grade', compact('pageTitle', 'submission'));
                return;
            }

            try {
                $this->db->query("UPDATE assignment_submissions SET marks_obtained = ?, feedback = ?, status = 'graded', graded_by = ?, graded_at = NOW(), updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['marks_obtained'])
                    ->bind(2, $data['feedback'] ?? null)
                    ->bind(3, $this->viewData['user_id'])
                    ->bind(4, $submissionId)
                    ->execute();

                Audit::log('grade', 'assignment_submissions', $submissionId, "Graded submission for {$submission->student_name}: {$data['marks_obtained']}/{$submission->max_marks}");

                showSuccess('Submission graded successfully');
                redirect('assignments/show/' . $submission->assignment_id);
            } catch (Exception $e) {
                showError('Failed to grade submission: ' . $e->getMessage());
                $this->adminView('assignments/grade', compact('pageTitle', 'submission'));
            }
            return;
        }

        $this->adminView('assignments/grade', compact('pageTitle', 'submission'));
    }

    public function myAssignments()
    {
        if (!isStudent()) {
            showError('Access denied');
            redirect('dashboard');
        }

        $pageTitle = 'My Assignments';
        $student = $this->db->query("SELECT id, class_id FROM students WHERE user_id = ? AND deleted_at IS NULL")
            ->bind(1, $this->viewData['user_id'])->single();

        if (!$student) {
            showError('Student profile not found');
            redirect('dashboard');
        }

        $conditions = ['a.deleted_at IS NULL', 'a.class_id = ?'];
        $params = [$student->class_id];

        if ($subjectId = $this->getGet('subject_id')) {
            $conditions[] = 'a.subject_id = ?';
            $params[] = $subjectId;
        }
        if ($status = $this->getGet('status')) {
            if ($status === 'submitted') {
                $conditions[] = 'EXISTS (SELECT 1 FROM assignment_submissions asub WHERE asub.assignment_id = a.id AND asub.student_id = ? AND asub.deleted_at IS NULL)';
                $params[] = $student->id;
            } elseif ($status === 'pending') {
                $conditions[] = 'NOT EXISTS (SELECT 1 FROM assignment_submissions asub WHERE asub.assignment_id = a.id AND asub.student_id = ? AND asub.deleted_at IS NULL)';
                $params[] = $student->id;
            }
        }

        $where = implode(' AND ', $conditions);

        $assignments = $this->db->query("
            SELECT a.*, s.name as subject_name, u.full_name as teacher_name,
                (SELECT asub.id FROM assignment_submissions asub WHERE asub.assignment_id = a.id AND asub.student_id = ? AND asub.deleted_at IS NULL) as submission_id,
                (SELECT asub.status FROM assignment_submissions asub WHERE asub.assignment_id = a.id AND asub.student_id = ? AND asub.deleted_at IS NULL) as submission_status,
                (SELECT asub.marks_obtained FROM assignment_submissions asub WHERE asub.assignment_id = a.id AND asub.student_id = ? AND asub.deleted_at IS NULL) as marks_obtained,
                (SELECT asub.submitted_at FROM assignment_submissions asub WHERE asub.assignment_id = a.id AND asub.student_id = ? AND asub.deleted_at IS NULL) as submitted_at
            FROM assignments a
            LEFT JOIN subjects s ON a.subject_id = s.id
            LEFT JOIN users u ON a.created_by = u.id
            WHERE {$where}
            ORDER BY a.due_date ASC
        ")->bind(1, $student->id)->bind(2, $student->id)->bind(3, $student->id)->bind(4, $student->id)->resultSet();

        $subjects = $this->db->query("SELECT DISTINCT s.id, s.name FROM subjects s
            INNER JOIN assignments a ON a.subject_id = s.id
            WHERE a.class_id = ? AND a.deleted_at IS NULL ORDER BY s.name")
            ->bind(1, $student->class_id)->resultSet();

        $this->adminView('assignments/my_assignments', compact('pageTitle', 'assignments', 'subjects', 'subjectId', 'status'));
    }

    public function submit($id)
    {
        if (!isStudent()) {
            $this->jsonError('Access denied');
            return;
        }

        $assignment = $this->db->query("SELECT * FROM assignments WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$assignment) {
            showError('Assignment not found');
            redirect('assignments/my');
        }

        $student = $this->db->query("SELECT id FROM students WHERE user_id = ? AND deleted_at IS NULL")
            ->bind(1, $this->viewData['user_id'])->single();

        if (!$student) {
            showError('Student profile not found');
            redirect('dashboard');
        }

        if ($assignment->class_id != $student->id) {
            $studentClass = $this->db->query("SELECT class_id FROM students WHERE id = ?")
                ->bind(1, $student->id)->single();
            if (!$studentClass || $studentClass->class_id != $assignment->class_id) {
                showError('This assignment is not for your class');
                redirect('assignments/my');
            }
        }

        $existing = $this->db->query("SELECT id FROM assignment_submissions WHERE assignment_id = ? AND student_id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->bind(2, $student->id)->single();

        if ($existing) {
            showError('You have already submitted this assignment');
            redirect('assignments/my');
        }

        if (!Security::checkRequestMethod('POST')) {
            $pageTitle = 'Submit Assignment - ' . htmlspecialchars($assignment->title);
            $this->adminView('assignments/submit', compact('pageTitle', 'assignment'));
            return;
        }

        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = ['submission_text' => 'max:10000'];
        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            setOld($data);
            showError('Please fix the errors below.');
            $this->adminView('assignments/submit', compact('pageTitle', 'assignment'));
            return;
        }

        $filePath = null;
        $fileName = null;
        if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] === UPLOAD_ERR_OK) {
            $upload = uploadFile($_FILES['submission_file'], dirname(__DIR__) . '/uploads/submissions');
            if ($upload['success']) {
                $filePath = 'uploads/submissions/' . $upload['filename'];
                $fileName = $_FILES['submission_file']['name'];
            } else {
                showError('File upload failed: ' . $upload['message']);
                $this->adminView('assignments/submit', compact('pageTitle', 'assignment'));
                return;
            }
        }

        if (!$filePath && empty($data['submission_text'])) {
            showError('Please provide either a file or text submission');
            $this->adminView('assignments/submit', compact('pageTitle', 'assignment'));
            return;
        }

        try {
            $this->db->query("INSERT INTO assignment_submissions (assignment_id, student_id, submission_text, file_path, file_name, status, submitted_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 'submitted', NOW(), NOW(), NOW())")
                ->bind(1, $id)
                ->bind(2, $student->id)
                ->bind(3, $data['submission_text'] ?? null)
                ->bind(4, $filePath)
                ->bind(5, $fileName)
                ->execute();

            Audit::log('submit', 'assignment_submissions', $this->db->lastInsertId(), "Submitted assignment {$assignment->title}");

            showSuccess('Assignment submitted successfully');
            redirect('assignments/my');
        } catch (Exception $e) {
            showError('Failed to submit assignment: ' . $e->getMessage());
            $this->adminView('assignments/submit', compact('pageTitle', 'assignment'));
        }
    }

    public function download($id)
    {
        $assignment = $this->db->query("SELECT * FROM assignments WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$assignment || !$assignment->file_path) {
            showError('File not found');
            redirect('assignments');
        }

        $filePath = dirname(__DIR__) . '/' . $assignment->file_path;
        if (!file_exists($filePath)) {
            showError('File not found on server');
            redirect('assignments');
        }

        $downloadName = $assignment->file_name ?: basename($assignment->file_path);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}
