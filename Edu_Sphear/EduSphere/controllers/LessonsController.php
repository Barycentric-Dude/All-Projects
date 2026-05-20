<?php
require_once __DIR__ . '/BaseController.php';

class LessonsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }

    public function plans()
    {
        $pageTitle = 'Lesson Plans';
        $conditions = ['lp.deleted_at IS NULL'];
        $params = [];

        if (isTeacher()) {
            $conditions[] = 'lp.created_by = ?';
            $params[] = $this->viewData['user_id'];
        }

        if ($teacherId = $this->getGet('teacher_id')) {
            $conditions[] = 'lp.created_by = ?';
            $params[] = $teacherId;
        }
        if ($subjectId = $this->getGet('subject_id')) {
            $conditions[] = 'lp.subject_id = ?';
            $params[] = $subjectId;
        }
        if ($classId = $this->getGet('class_id')) {
            $conditions[] = 'lp.class_id = ?';
            $params[] = $classId;
        }
        if ($status = $this->getGet('status')) {
            $conditions[] = 'lp.status = ?';
            $params[] = $status;
        }
        if ($fromDate = $this->getGet('from_date')) {
            $conditions[] = 'lp.planned_date >= ?';
            $params[] = $fromDate;
        }
        if ($toDate = $this->getGet('to_date')) {
            $conditions[] = 'lp.planned_date <= ?';
            $params[] = $toDate;
        }
        if ($search = $this->getGet('search')) {
            $conditions[] = 'lp.title LIKE ?';
            $params[] = "%{$search}%";
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM lesson_plans lp WHERE {$where}";
        $query = "SELECT lp.*, s.name as subject_name, c.name as class_name, u.full_name as teacher_name,
            ch.name as chapter_name
            FROM lesson_plans lp
            LEFT JOIN subjects s ON lp.subject_id = s.id
            LEFT JOIN classes c ON lp.class_id = c.id
            LEFT JOIN users u ON lp.created_by = u.id
            LEFT JOIN chapters ch ON lp.chapter_id = ch.id
            WHERE {$where} ORDER BY lp.planned_date DESC, lp.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $plans = $result['items'];
        $pagination = $result['pagination'];

        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $teachers = $this->db->query("SELECT u.id, u.full_name FROM users u WHERE (u.role_id = 3 OR u.role_id = 4) AND u.status = 'active' ORDER BY u.full_name")->resultSet();

        $this->adminView('lessons/plans', compact('pageTitle', 'plans', 'pagination', 'subjects', 'classes', 'teachers', 'teacherId', 'subjectId', 'classId', 'status', 'fromDate', 'toDate', 'search'));
    }

    public function planCreate()
    {
        if (!isAdmin() && !isTeacher()) {
            showError('Access denied');
            redirect('lessons/plans');
        }

        $pageTitle = 'Create Lesson Plan';
        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];
        $this->adminView('lessons/plan_form', compact('pageTitle', 'subjects', 'classes', 'data'));
    }

    public function planStore()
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
            'subject_id' => 'required|integer',
            'class_id' => 'required|integer',
            'chapter_id' => 'integer',
            'planned_date' => 'required|date',
            'objectives' => 'max:5000',
            'materials' => 'max:5000',
            'activities' => 'max:5000',
            'assessment_method' => 'max:5000',
            'notes' => 'max:5000',
            'status' => 'required|in:draft,published,completed',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            if (isAjaxRequest()) {
                $this->jsonValidationError($validator->errorList());
            }
            setOld($data);
            showError('Please fix the errors below.');
            $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $this->adminView('lessons/plan_form', compact('pageTitle', 'subjects', 'classes', 'data'));
            return;
        }

        try {
            $this->db->query("INSERT INTO lesson_plans (title, subject_id, class_id, chapter_id, planned_date, objectives, materials, activities, assessment_method, notes, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                ->bind(1, $data['title'])
                ->bind(2, $data['subject_id'])
                ->bind(3, $data['class_id'])
                ->bind(4, $data['chapter_id'] ?: null)
                ->bind(5, $data['planned_date'])
                ->bind(6, $data['objectives'] ?? null)
                ->bind(7, $data['materials'] ?? null)
                ->bind(8, $data['activities'] ?? null)
                ->bind(9, $data['assessment_method'] ?? null)
                ->bind(10, $data['notes'] ?? null)
                ->bind(11, $data['status'])
                ->bind(12, $this->viewData['user_id'])
                ->execute();

            $planId = $this->db->lastInsertId();
            Audit::log('create', 'lesson_plans', $planId, "Created lesson plan {$data['title']}");

            showSuccess('Lesson plan created successfully');
            redirect('lessons/plans');
        } catch (Exception $e) {
            showError('Failed to create lesson plan: ' . $e->getMessage());
            $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
            $this->adminView('lessons/plan_form', compact('pageTitle', 'subjects', 'classes', 'data'));
        }
    }

    public function planView($id)
    {
        $plan = $this->db->query("SELECT lp.*, s.name as subject_name, c.name as class_name, u.full_name as teacher_name,
            ch.name as chapter_name, ch.chapter_number
            FROM lesson_plans lp
            LEFT JOIN subjects s ON lp.subject_id = s.id
            LEFT JOIN classes c ON lp.class_id = c.id
            LEFT JOIN users u ON lp.created_by = u.id
            LEFT JOIN chapters ch ON lp.chapter_id = ch.id
            WHERE lp.id = ? AND lp.deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$plan) {
            showError('Lesson plan not found');
            redirect('lessons/plans');
        }

        if (isTeacher() && $plan->created_by != $this->viewData['user_id']) {
            showError('Access denied');
            redirect('lessons/plans');
        }

        $pageTitle = htmlspecialchars($plan->title);
        $this->adminView('lessons/plan_view', compact('pageTitle', 'plan'));
    }

    public function planEdit($id)
    {
        if (!isAdmin() && !isTeacher()) {
            showError('Access denied');
            redirect('lessons/plans');
        }

        $plan = $this->db->query("SELECT * FROM lesson_plans WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$plan) {
            showError('Lesson plan not found');
            redirect('lessons/plans');
        }

        if (isTeacher() && $plan->created_by != $this->viewData['user_id']) {
            showError('You can only edit your own lesson plans');
            redirect('lessons/plans');
        }

        $pageTitle = 'Edit Lesson Plan';
        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];
        $this->adminView('lessons/plan_form', compact('pageTitle', 'plan', 'subjects', 'classes', 'data'));
    }

    public function planUpdate($id)
    {
        $this->planEdit($id);
    }

    public function planDelete($id)
    {
        if (!$this->validateCSRF()) return;

        $plan = $this->db->query("SELECT * FROM lesson_plans WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$plan) {
            if (isAjaxRequest()) {
                $this->jsonError('Lesson plan not found');
            }
            showError('Lesson plan not found');
            redirect('lessons/plans');
        }

        if (isTeacher() && $plan->created_by != $this->viewData['user_id']) {
            showError('You can only delete your own lesson plans');
            redirect('lessons/plans');
        }

        try {
            $this->db->query("UPDATE lesson_plans SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'lesson_plans', $id, "Soft deleted lesson plan {$plan->title}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Lesson plan deleted successfully');
            }
            showSuccess('Lesson plan deleted successfully');
            redirect('lessons/plans');
        } catch (Exception $e) {
            $msg = 'Failed to delete lesson plan: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('lessons/plans');
        }
    }

    public function materials()
    {
        $pageTitle = 'Teaching Materials';
        $conditions = ['tm.deleted_at IS NULL'];
        $params = [];

        if (isTeacher()) {
            $conditions[] = 'tm.uploaded_by = ?';
            $params[] = $this->viewData['user_id'];
        }

        if ($subjectId = $this->getGet('subject_id')) {
            $conditions[] = 'tm.subject_id = ?';
            $params[] = $subjectId;
        }
        if ($type = $this->getGet('type')) {
            $conditions[] = 'tm.file_type = ?';
            $params[] = $type;
        }
        if ($search = $this->getGet('search')) {
            $conditions[] = 'tm.title LIKE ?';
            $params[] = "%{$search}%";
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM teaching_materials tm WHERE {$where}";
        $query = "SELECT tm.*, s.name as subject_name, u.full_name as uploader_name
            FROM teaching_materials tm
            LEFT JOIN subjects s ON tm.subject_id = s.id
            LEFT JOIN users u ON tm.uploaded_by = u.id
            WHERE {$where} ORDER BY tm.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $materials = $result['items'];
        $pagination = $result['pagination'];

        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        $this->adminView('lessons/materials', compact('pageTitle', 'materials', 'pagination', 'subjects', 'subjectId', 'type', 'search'));
    }

    public function materialUpload()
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
            'subject_id' => 'required|integer',
            'file_type' => 'required|in:notes,presentation,video,audio,reference,other',
            'description' => 'max:2000',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            if (isAjaxRequest()) {
                $this->jsonValidationError($validator->errorList());
            }
            showError('Please fix the errors below.');
            redirect('lessons/materials');
            return;
        }

        if (!isset($_FILES['material_file']) || $_FILES['material_file']['error'] !== UPLOAD_ERR_OK) {
            showError('Please select a valid file to upload');
            redirect('lessons/materials');
            return;
        }

        $allowedExtensions = ['pdf', 'ppt', 'pptx', 'doc', 'docx', 'xls', 'xlsx', 'mp4', 'avi', 'mov', 'mp3', 'wav', 'jpg', 'jpeg', 'png', 'gif', 'zip', 'txt'];
        $extension = strtolower(pathinfo($_FILES['material_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions)) {
            showError('File type not allowed. Allowed types: ' . implode(', ', $allowedExtensions));
            redirect('lessons/materials');
            return;
        }

        $uploadDir = dirname(__DIR__) . '/uploads/materials';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $upload = uploadFile($_FILES['material_file'], $uploadDir);
        if (!$upload['success']) {
            showError('File upload failed: ' . $upload['message']);
            redirect('lessons/materials');
            return;
        }

        $fileSize = $_FILES['material_file']['size'];
        $originalName = $_FILES['material_file']['name'];

        try {
            $this->db->query("INSERT INTO teaching_materials (title, subject_id, file_type, file_path, file_name, file_size, original_name, description, uploaded_by, download_count, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, NOW(), NOW())")
                ->bind(1, $data['title'])
                ->bind(2, $data['subject_id'])
                ->bind(3, $data['file_type'])
                ->bind(4, 'uploads/materials/' . $upload['filename'])
                ->bind(5, $upload['filename'])
                ->bind(6, $fileSize)
                ->bind(7, $originalName)
                ->bind(8, $data['description'] ?? null)
                ->bind(9, $this->viewData['user_id'])
                ->execute();

            $materialId = $this->db->lastInsertId();
            Audit::log('create', 'teaching_materials', $materialId, "Uploaded material {$data['title']}");

            showSuccess('Material uploaded successfully');
            redirect('lessons/materials');
        } catch (Exception $e) {
            showError('Failed to save material: ' . $e->getMessage());
            redirect('lessons/materials');
        }
    }

    public function materialDelete($id)
    {
        if (!$this->validateCSRF()) return;

        $material = $this->db->query("SELECT * FROM teaching_materials WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$material) {
            if (isAjaxRequest()) {
                $this->jsonError('Material not found');
            }
            showError('Material not found');
            redirect('lessons/materials');
        }

        if (isTeacher() && $material->uploaded_by != $this->viewData['user_id']) {
            showError('You can only delete your own materials');
            redirect('lessons/materials');
        }

        try {
            $filePath = dirname(__DIR__) . '/' . $material->file_path;
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            $this->db->query("UPDATE teaching_materials SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'teaching_materials', $id, "Deleted material {$material->title}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Material deleted successfully');
            }
            showSuccess('Material deleted successfully');
            redirect('lessons/materials');
        } catch (Exception $e) {
            $msg = 'Failed to delete material: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('lessons/materials');
        }
    }

    public function materialDownload($id)
    {
        $material = $this->db->query("SELECT * FROM teaching_materials WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$material || !$material->file_path) {
            showError('File not found');
            redirect('lessons/materials');
        }

        $filePath = dirname(__DIR__) . '/' . $material->file_path;
        if (!file_exists($filePath)) {
            showError('File not found on server');
            redirect('lessons/materials');
        }

        $this->db->query("UPDATE teaching_materials SET download_count = download_count + 1 WHERE id = ?")
            ->bind(1, $id)->execute();

        $downloadName = $material->original_name ?: basename($material->file_path);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    public function syllabus()
    {
        $pageTitle = 'Syllabus Tracking';
        $conditions = ['sc.deleted_at IS NULL'];
        $params = [];

        if (isTeacher()) {
            $conditions[] = 'sc.teacher_id = ?';
            $params[] = $this->viewData['user_id'];
        }

        if ($teacherId = $this->getGet('teacher_id')) {
            $conditions[] = 'sc.teacher_id = ?';
            $params[] = $teacherId;
        }
        if ($subjectId = $this->getGet('subject_id')) {
            $conditions[] = 'sc.subject_id = ?';
            $params[] = $subjectId;
        }
        if ($classId = $this->getGet('class_id')) {
            $conditions[] = 'c.id = ?';
            $params[] = $classId;
        }

        $where = implode(' AND ', $conditions);

        $syllabus = $this->db->query("
            SELECT sc.*, ch.name as chapter_name, ch.chapter_number, ch.estimated_hours,
                s.name as subject_name, s.code as subject_code,
                c.name as class_name, u.full_name as teacher_name
            FROM syllabus_coverage sc
            INNER JOIN chapters ch ON sc.chapter_id = ch.id AND ch.deleted_at IS NULL
            INNER JOIN subjects s ON sc.subject_id = s.id AND s.deleted_at IS NULL
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN users u ON sc.teacher_id = u.id
            WHERE {$where}
            ORDER BY s.name, ch.chapter_number
        ")->resultSet();

        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $teachers = $this->db->query("SELECT u.id, u.full_name FROM users u WHERE (u.role_id = 3 OR u.role_id = 4) AND u.status = 'active' ORDER BY u.full_name")->resultSet();

        $this->adminView('lessons/syllabus', compact('pageTitle', 'syllabus', 'subjects', 'classes', 'teachers', 'teacherId', 'subjectId', 'classId'));
    }

    public function syllabusUpdate($chapterId)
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
            'status' => 'required|in:not_started,in_progress,completed,revised',
            'hours_spent' => 'numeric|min:0|max:999',
            'notes' => 'max:1000',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        $teacherId = isTeacher() ? $this->viewData['user_id'] : ($data['teacher_id'] ?? null);
        if (!$teacherId) {
            $this->jsonError('Teacher ID is required');
            return;
        }

        $chapter = $this->db->query("SELECT * FROM chapters WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $chapterId)->single();

        if (!$chapter) {
            $this->jsonError('Chapter not found');
            return;
        }

        $existing = $this->db->query("SELECT id FROM syllabus_coverage WHERE chapter_id = ? AND teacher_id = ? AND deleted_at IS NULL")
            ->bind(1, $chapterId)->bind(2, $teacherId)->single();

        try {
            $status = $data['status'];
            $hoursSpent = $data['hours_spent'] ?: null;
            $notes = $data['notes'] ?? null;

            if ($existing) {
                $completionDate = null;
                if ($status === 'completed' || $status === 'revised') {
                    $completionDate = date('Y-m-d');
                }

                $this->db->query("UPDATE syllabus_coverage SET status = ?, hours_spent = ?, notes = ?, completion_date = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $status)
                    ->bind(2, $hoursSpent)
                    ->bind(3, $notes)
                    ->bind(4, $completionDate)
                    ->bind(5, $existing->id)
                    ->execute();
            } else {
                $startDate = null;
                $completionDate = null;
                if ($status === 'in_progress' || $status === 'completed' || $status === 'revised') {
                    $startDate = date('Y-m-d');
                }
                if ($status === 'completed' || $status === 'revised') {
                    $completionDate = date('Y-m-d');
                }

                $this->db->query("INSERT INTO syllabus_coverage (chapter_id, subject_id, teacher_id, status, start_date, completion_date, hours_spent, notes, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                    ->bind(1, $chapterId)
                    ->bind(2, $chapter->subject_id)
                    ->bind(3, $teacherId)
                    ->bind(4, $status)
                    ->bind(5, $startDate)
                    ->bind(6, $completionDate)
                    ->bind(7, $hoursSpent)
                    ->bind(8, $notes)
                    ->execute();
            }

            Audit::log('update', 'syllabus_coverage', $existing->id ?? $this->db->lastInsertId(), "Updated syllabus status for chapter {$chapter->name} to {$status}");

            $this->jsonSuccess(null, 'Syllabus status updated successfully');
        } catch (Exception $e) {
            $this->jsonError('Failed to update syllabus status: ' . $e->getMessage());
        }
    }

    public function syllabusReport()
    {
        $pageTitle = 'Syllabus Completion Report';

        $teacherId = $this->getGet('teacher_id');
        $subjectId = $this->getGet('subject_id');

        $conditions = ['sc.deleted_at IS NULL'];
        $params = [];

        if ($teacherId) {
            $conditions[] = 'sc.teacher_id = ?';
            $params[] = $teacherId;
        }
        if ($subjectId) {
            $conditions[] = 'sc.subject_id = ?';
            $params[] = $subjectId;
        }

        $where = implode(' AND ', $conditions);

        $report = $this->db->query("
            SELECT u.full_name as teacher_name, s.name as subject_name, c.name as class_name,
                COUNT(sc.id) as chapters_covered,
                SUM(CASE WHEN sc.status = 'completed' OR sc.status = 'revised' THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN sc.status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
                SUM(CASE WHEN sc.status = 'not_started' OR sc.status IS NULL THEN 1 ELSE 0 END) as not_started_count,
                ROUND(SUM(CASE WHEN sc.status = 'completed' OR sc.status = 'revised' THEN 1 ELSE 0 END) * 100.0 / COUNT(sc.id), 1) as completion_pct,
                SUM(sc.hours_spent) as total_hours
            FROM syllabus_coverage sc
            INNER JOIN users u ON sc.teacher_id = u.id
            INNER JOIN subjects s ON sc.subject_id = s.id
            LEFT JOIN classes c ON s.class_id = c.id
            WHERE {$where}
            GROUP BY sc.teacher_id, sc.subject_id, u.full_name, s.name, c.name
            ORDER BY u.full_name, s.name
        ")->resultSet();

        $teachers = $this->db->query("SELECT u.id, u.full_name FROM users u WHERE (u.role_id = 3 OR u.role_id = 4) AND u.status = 'active' ORDER BY u.full_name")->resultSet();
        $subjects = $this->db->query("SELECT id, name FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        $this->adminView('lessons/syllabus_report', compact('pageTitle', 'report', 'teachers', 'subjects', 'teacherId', 'subjectId'));
    }

    public function coordinatorDashboard()
    {
        if (!isAdmin() && !isCoordinator()) {
            showError('Access denied');
            redirect('dashboard');
        }

        $pageTitle = 'Faculty Progress Dashboard';

        $totalTeachers = $this->db->query("SELECT COUNT(*) as count FROM users WHERE (role_id = 3 OR role_id = 4) AND status = 'active'")->single()->count;

        $totalSubjects = $this->db->query("SELECT COUNT(*) as count FROM subjects WHERE deleted_at IS NULL")->single()->count;

        $completionStats = $this->db->query("
            SELECT
                ROUND(SUM(CASE WHEN sc.status = 'completed' OR sc.status = 'revised' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(sc.id), 0), 1) as overall_pct,
                COUNT(sc.id) as total_chapters,
                SUM(CASE WHEN sc.status = 'completed' OR sc.status = 'revised' THEN 1 ELSE 0 END) as completed
            FROM syllabus_coverage sc
            WHERE sc.deleted_at IS NULL
        ")->single();

        $teacherProgress = $this->db->query("
            SELECT u.id, u.full_name,
                COUNT(DISTINCT sc.subject_id) as subjects_assigned,
                COUNT(sc.id) as total_chapters,
                SUM(CASE WHEN sc.status = 'completed' OR sc.status = 'revised' THEN 1 ELSE 0 END) as chapters_completed,
                ROUND(SUM(CASE WHEN sc.status = 'completed' OR sc.status = 'revised' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(sc.id), 0), 1) as completion_pct
            FROM users u
            INNER JOIN syllabus_coverage sc ON u.id = sc.teacher_id AND sc.deleted_at IS NULL
            WHERE (u.role_id = 3 OR u.role_id = 4) AND u.status = 'active'
            GROUP BY u.id, u.full_name
            ORDER BY completion_pct DESC
        ")->resultSet();

        $subjectWise = $this->db->query("
            SELECT s.name as subject_name, c.name as class_name,
                COUNT(sc.id) as total_chapters,
                SUM(CASE WHEN sc.status = 'completed' OR sc.status = 'revised' THEN 1 ELSE 0 END) as completed,
                ROUND(SUM(CASE WHEN sc.status = 'completed' OR sc.status = 'revised' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(sc.id), 0), 1) as completion_pct
            FROM subjects s
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN syllabus_coverage sc ON s.id = sc.subject_id AND sc.deleted_at IS NULL
            WHERE s.deleted_at IS NULL
            GROUP BY s.id, s.name, c.name
            ORDER BY completion_pct DESC
        ")->resultSet();

        $this->adminView('lessons/coordinator', compact('pageTitle', 'totalTeachers', 'totalSubjects', 'completionStats', 'teacherProgress', 'subjectWise'));
    }
}
