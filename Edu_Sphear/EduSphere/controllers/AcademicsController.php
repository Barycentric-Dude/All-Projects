<?php
require_once __DIR__ . '/BaseController.php';

class AcademicsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function classes()
    {
        $pageTitle = 'Manage Classes';
        $classes = $this->db->query("
            SELECT c.*,
                (SELECT COUNT(*) FROM students s WHERE s.class_id = c.id AND s.deleted_at IS NULL) as student_count
            FROM classes c
            WHERE c.deleted_at IS NULL
            ORDER BY c.name, c.section
        ")->resultSet();

        $categories = $this->db->query("SELECT id, name FROM class_categories WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $this->adminView('academics/classes', compact('pageTitle', 'classes', 'categories'));
    }

    public function classCreate()
    {
        $pageTitle = 'Create Class';

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'name' => 'required|max:100',
                'section' => 'max:50',
                'code' => 'required|max:20',
                'category_id' => 'integer',
                'description' => 'max:500',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $categories = $this->db->query("SELECT id, name FROM class_categories WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/class_form', compact('pageTitle', 'categories', 'data'));
                return;
            }

            $existing = $this->db->query("SELECT id FROM classes WHERE code = ? AND deleted_at IS NULL")->bind(1, $data['code'])->single();
            if ($existing) {
                setOld($data);
                showError('Class code already exists.');
                $categories = $this->db->query("SELECT id, name FROM class_categories WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/class_form', compact('pageTitle', 'categories', 'data'));
                return;
            }

            try {
                $this->db->query("INSERT INTO classes (name, section, code, category_id, description, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())")
                    ->bind(1, $data['name'])
                    ->bind(2, $data['section'] ?: null)
                    ->bind(3, $data['code'])
                    ->bind(4, $data['category_id'] ?: null)
                    ->bind(5, $data['description'] ?: null)
                    ->bind(6, isset($data['is_active']) ? 1 : 0)
                    ->execute();

                $classId = $this->db->lastInsertId();
                Audit::log('create', 'academics_classes', $classId, "Created class {$data['name']} ({$data['code']})");
                showSuccess('Class created successfully');
                redirect('academics/classes');
            } catch (Exception $e) {
                showError('Failed to create class: ' . $e->getMessage());
                $categories = $this->db->query("SELECT id, name FROM class_categories WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/class_form', compact('pageTitle', 'categories', 'data'));
            }
            return;
        }

        $categories = $this->db->query("SELECT id, name FROM class_categories WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];
        $this->adminView('academics/class_form', compact('pageTitle', 'categories', 'data'));
    }

    public function classEdit($id)
    {
        $pageTitle = 'Edit Class';
        $class = $this->db->query("SELECT * FROM classes WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$class) {
            showError('Class not found');
            redirect('academics/classes');
        }

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'name' => 'required|max:100',
                'section' => 'max:50',
                'code' => 'required|max:20',
                'category_id' => 'integer',
                'description' => 'max:500',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $categories = $this->db->query("SELECT id, name FROM class_categories WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/class_form', compact('pageTitle', 'class', 'categories', 'data'));
                return;
            }

            $existing = $this->db->query("SELECT id FROM classes WHERE code = ? AND id != ? AND deleted_at IS NULL")
                ->bind(1, $data['code'])->bind(2, $id)->single();
            if ($existing) {
                setOld($data);
                showError('Class code already in use by another class.');
                $categories = $this->db->query("SELECT id, name FROM class_categories WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/class_form', compact('pageTitle', 'class', 'categories', 'data'));
                return;
            }

            try {
                $this->db->query("UPDATE classes SET name = ?, section = ?, code = ?, category_id = ?, description = ?, is_active = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['name'])
                    ->bind(2, $data['section'] ?: null)
                    ->bind(3, $data['code'])
                    ->bind(4, $data['category_id'] ?: null)
                    ->bind(5, $data['description'] ?: null)
                    ->bind(6, isset($data['is_active']) ? 1 : 0)
                    ->bind(7, $id)
                    ->execute();

                Audit::log('update', 'academics_classes', $id, "Updated class {$data['name']} ({$data['code']})");
                showSuccess('Class updated successfully');
                redirect('academics/classes');
            } catch (Exception $e) {
                showError('Failed to update class: ' . $e->getMessage());
                $categories = $this->db->query("SELECT id, name FROM class_categories WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/class_form', compact('pageTitle', 'class', 'categories', 'data'));
            }
            return;
        }

        $categories = $this->db->query("SELECT id, name FROM class_categories WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];
        $this->adminView('academics/class_form', compact('pageTitle', 'class', 'categories', 'data'));
    }

    public function classDelete($id)
    {
        if (!$this->validateCSRF()) return;

        $class = $this->db->query("SELECT * FROM classes WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$class) {
            $this->jsonError('Class not found');
            return;
        }

        $studentCount = $this->db->query("SELECT COUNT(*) as count FROM students WHERE class_id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single()->count;

        if ($studentCount > 0) {
            $this->jsonError('Cannot delete class with active students. Remove or transfer students first.');
            return;
        }

        try {
            $this->db->query("UPDATE classes SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            $this->db->query("UPDATE subjects SET deleted_at = NOW() WHERE class_id = ? AND deleted_at IS NULL")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'academics_classes', $id, "Soft deleted class {$class->name} ({$class->code}) with its subjects");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Class deleted successfully');
            }
            showSuccess('Class deleted successfully');
            redirect('academics/classes');
        } catch (Exception $e) {
            $msg = 'Failed to delete class: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('academics/classes');
        }
    }

    public function divisions()
    {
        $pageTitle = 'Manage Divisions';
        $divisions = $this->db->query("
            SELECT d.*,
                (SELECT COUNT(*) FROM students s WHERE s.division_id = d.id AND s.deleted_at IS NULL) as student_count
            FROM divisions d
            ORDER BY d.name
        ")->resultSet();

        $this->adminView('academics/divisions', compact('pageTitle', 'divisions'));
    }

    public function divisionCreate()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = ['name' => 'required|max:100'];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        $existing = $this->db->query("SELECT id FROM divisions WHERE name = ?")->bind(1, $data['name'])->single();
        if ($existing) {
            $this->jsonError('Division name already exists');
            return;
        }

        try {
            $this->db->query("INSERT INTO divisions (name, created_at, updated_at) VALUES (?, NOW(), NOW())")
                ->bind(1, $data['name'])->execute();

            $divisionId = $this->db->lastInsertId();
            Audit::log('create', 'academics_divisions', $divisionId, "Created division {$data['name']}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(['id' => $divisionId, 'name' => $data['name']], 'Division created successfully');
            }
            showSuccess('Division created successfully');
            redirect('academics/divisions');
        } catch (Exception $e) {
            $this->jsonError('Failed to create division: ' . $e->getMessage());
        }
    }

    public function divisionEdit($id)
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $division = $this->db->query("SELECT * FROM divisions WHERE id = ?")->bind(1, $id)->single();
        if (!$division) {
            $this->jsonError('Division not found');
            return;
        }

        $validator = new Validator();
        $rules = ['name' => 'required|max:100'];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        $existing = $this->db->query("SELECT id FROM divisions WHERE name = ? AND id != ?")
            ->bind(1, $data['name'])->bind(2, $id)->single();
        if ($existing) {
            $this->jsonError('Division name already in use');
            return;
        }

        try {
            $this->db->query("UPDATE divisions SET name = ?, updated_at = NOW() WHERE id = ?")
                ->bind(1, $data['name'])->bind(2, $id)->execute();

            Audit::log('update', 'academics_divisions', $id, "Updated division to {$data['name']}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(['id' => $id, 'name' => $data['name']], 'Division updated successfully');
            }
            showSuccess('Division updated successfully');
            redirect('academics/divisions');
        } catch (Exception $e) {
            $this->jsonError('Failed to update division: ' . $e->getMessage());
        }
    }

    public function divisionDelete($id)
    {
        if (!$this->validateCSRF()) return;

        $division = $this->db->query("SELECT * FROM divisions WHERE id = ?")->bind(1, $id)->single();
        if (!$division) {
            $this->jsonError('Division not found');
            return;
        }

        $studentCount = $this->db->query("SELECT COUNT(*) as count FROM students WHERE division_id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single()->count;

        if ($studentCount > 0) {
            $this->jsonError('Cannot delete division with assigned students.');
            return;
        }

        try {
            $this->db->query("DELETE FROM divisions WHERE id = ?")->bind(1, $id)->execute();

            Audit::log('delete', 'academics_divisions', $id, "Deleted division {$division->name}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Division deleted successfully');
            }
            showSuccess('Division deleted successfully');
            redirect('academics/divisions');
        } catch (Exception $e) {
            $msg = 'Failed to delete division: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('academics/divisions');
        }
    }

    public function subjects()
    {
        $pageTitle = 'Manage Subjects';

        $conditions = ['sub.deleted_at IS NULL'];
        $params = [];

        if ($classId = $this->getGet('class_id')) {
            $conditions[] = 'sub.class_id = ?';
            $params[] = $classId;
        }
        if ($search = $this->getGet('search')) {
            $conditions[] = '(sub.name LIKE ? OR sub.code LIKE ?)';
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term]);
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM subjects sub WHERE {$where}";
        $query = "SELECT sub.*, c.name as class_name FROM subjects sub LEFT JOIN classes c ON sub.class_id = c.id WHERE {$where} ORDER BY sub.name";

        $result = $this->paginate($query, $countQuery, $params);
        $subjects = $result['items'];
        $pagination = $result['pagination'];

        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $this->adminView('academics/subjects', compact('pageTitle', 'subjects', 'pagination', 'classes', 'classId', 'search'));
    }

    public function subjectCreate()
    {
        $pageTitle = 'Create Subject';

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'name' => 'required|max:100',
                'code' => 'required|max:20',
                'class_id' => 'required|integer',
                'type' => 'required|in:core,elective,language,practical',
                'total_marks' => 'required|numeric|min:0|max:1000',
                'pass_marks' => 'required|numeric|min:0|max:1000',
                'description' => 'max:500',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/subject_form', compact('pageTitle', 'classes', 'data'));
                return;
            }

            $existing = $this->db->query("SELECT id FROM subjects WHERE code = ? AND class_id = ? AND deleted_at IS NULL")
                ->bind(1, $data['code'])->bind(2, $data['class_id'])->single();
            if ($existing) {
                setOld($data);
                showError('Subject code already exists for this class.');
                $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/subject_form', compact('pageTitle', 'classes', 'data'));
                return;
            }

            try {
                $this->db->query("INSERT INTO subjects (name, code, class_id, type, total_marks, pass_marks, description, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                    ->bind(1, $data['name'])
                    ->bind(2, $data['code'])
                    ->bind(3, $data['class_id'])
                    ->bind(4, $data['type'])
                    ->bind(5, $data['total_marks'])
                    ->bind(6, $data['pass_marks'])
                    ->bind(7, $data['description'] ?: null)
                    ->execute();

                $subjectId = $this->db->lastInsertId();
                Audit::log('create', 'academics_subjects', $subjectId, "Created subject {$data['name']} ({$data['code']}) for class {$data['class_id']}");
                showSuccess('Subject created successfully');
                redirect('academics/subjects');
            } catch (Exception $e) {
                showError('Failed to create subject: ' . $e->getMessage());
                $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/subject_form', compact('pageTitle', 'classes', 'data'));
            }
            return;
        }

        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];
        $this->adminView('academics/subject_form', compact('pageTitle', 'classes', 'data'));
    }

    public function subjectEdit($id)
    {
        $pageTitle = 'Edit Subject';
        $subject = $this->db->query("SELECT * FROM subjects WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$subject) {
            showError('Subject not found');
            redirect('academics/subjects');
        }

        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'name' => 'required|max:100',
                'code' => 'required|max:20',
                'class_id' => 'required|integer',
                'type' => 'required|in:core,elective,language,practical',
                'total_marks' => 'required|numeric|min:0|max:1000',
                'pass_marks' => 'required|numeric|min:0|max:1000',
                'description' => 'max:500',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/subject_form', compact('pageTitle', 'subject', 'classes', 'data'));
                return;
            }

            $existing = $this->db->query("SELECT id FROM subjects WHERE code = ? AND class_id = ? AND id != ? AND deleted_at IS NULL")
                ->bind(1, $data['code'])->bind(2, $data['class_id'])->bind(3, $id)->single();
            if ($existing) {
                setOld($data);
                showError('Subject code already in use for this class.');
                $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/subject_form', compact('pageTitle', 'subject', 'classes', 'data'));
                return;
            }

            try {
                $this->db->query("UPDATE subjects SET name = ?, code = ?, class_id = ?, type = ?, total_marks = ?, pass_marks = ?, description = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['name'])
                    ->bind(2, $data['code'])
                    ->bind(3, $data['class_id'])
                    ->bind(4, $data['type'])
                    ->bind(5, $data['total_marks'])
                    ->bind(6, $data['pass_marks'])
                    ->bind(7, $data['description'] ?: null)
                    ->bind(8, $id)
                    ->execute();

                Audit::log('update', 'academics_subjects', $id, "Updated subject {$data['name']} ({$data['code']})");
                showSuccess('Subject updated successfully');
                redirect('academics/subjects');
            } catch (Exception $e) {
                showError('Failed to update subject: ' . $e->getMessage());
                $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
                $this->adminView('academics/subject_form', compact('pageTitle', 'subject', 'classes', 'data'));
            }
            return;
        }

        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];
        $this->adminView('academics/subject_form', compact('pageTitle', 'subject', 'classes', 'data'));
    }

    public function subjectDelete($id)
    {
        if (!$this->validateCSRF()) return;

        $subject = $this->db->query("SELECT * FROM subjects WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$subject) {
            $this->jsonError('Subject not found');
            return;
        }

        try {
            $this->db->query("UPDATE subjects SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            $this->db->query("UPDATE chapters SET deleted_at = NOW() WHERE subject_id = ? AND deleted_at IS NULL")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'academics_subjects', $id, "Soft deleted subject {$subject->name} ({$subject->code}) with its chapters");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Subject deleted successfully');
            }
            showSuccess('Subject deleted successfully');
            redirect('academics/subjects');
        } catch (Exception $e) {
            $msg = 'Failed to delete subject: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('academics/subjects');
        }
    }

    public function chapters($subjectId)
    {
        $pageTitle = 'Manage Chapters';
        $subject = $this->db->query("SELECT sub.*, c.name as class_name FROM subjects sub LEFT JOIN classes c ON sub.class_id = c.id WHERE sub.id = ? AND sub.deleted_at IS NULL")
            ->bind(1, $subjectId)->single();

        if (!$subject) {
            showError('Subject not found');
            redirect('academics/subjects');
        }

        $chapters = $this->db->query("SELECT * FROM chapters WHERE subject_id = ? AND deleted_at IS NULL ORDER BY chapter_number ASC")
            ->bind(1, $subjectId)->resultSet();

        $this->adminView('academics/chapters', compact('pageTitle', 'subject', 'chapters'));
    }

    public function chapterCreate($subjectId)
    {
        $subject = $this->db->query("SELECT * FROM subjects WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $subjectId)->single();

        if (!$subject) {
            $this->jsonError('Subject not found');
            return;
        }

        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'name' => 'required|max:200',
            'chapter_number' => 'required|integer|min:0',
            'description' => 'max:1000',
            'estimated_hours' => 'numeric|min:0|max:999',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        $existing = $this->db->query("SELECT id FROM chapters WHERE subject_id = ? AND chapter_number = ? AND deleted_at IS NULL")
            ->bind(1, $subjectId)->bind(2, $data['chapter_number'])->single();
        if ($existing) {
            $this->jsonError("Chapter number {$data['chapter_number']} already exists for this subject.");
            return;
        }

        try {
            $this->db->query("INSERT INTO chapters (subject_id, name, chapter_number, description, estimated_hours, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())")
                ->bind(1, $subjectId)
                ->bind(2, $data['name'])
                ->bind(3, $data['chapter_number'])
                ->bind(4, $data['description'] ?: null)
                ->bind(5, $data['estimated_hours'] ?: null)
                ->execute();

            $chapterId = $this->db->lastInsertId();
            Audit::log('create', 'academics_chapters', $chapterId, "Created chapter {$data['name']} for subject {$subject->name}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(['id' => $chapterId, 'name' => $data['name'], 'chapter_number' => $data['chapter_number'], 'estimated_hours' => $data['estimated_hours']], 'Chapter created successfully');
            }
            showSuccess('Chapter created successfully');
            redirect('academics/chapters/' . $subjectId);
        } catch (Exception $e) {
            $this->jsonError('Failed to create chapter: ' . $e->getMessage());
        }
    }

    public function chapterEdit($id)
    {
        $chapter = $this->db->query("SELECT * FROM chapters WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$chapter) {
            $this->jsonError('Chapter not found');
            return;
        }

        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'name' => 'required|max:200',
            'chapter_number' => 'required|integer|min:0',
            'description' => 'max:1000',
            'estimated_hours' => 'numeric|min:0|max:999',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        $existing = $this->db->query("SELECT id FROM chapters WHERE subject_id = ? AND chapter_number = ? AND id != ? AND deleted_at IS NULL")
            ->bind(1, $chapter->subject_id)->bind(2, $data['chapter_number'])->bind(3, $id)->single();
        if ($existing) {
            $this->jsonError("Chapter number {$data['chapter_number']} already exists for this subject.");
            return;
        }

        try {
            $this->db->query("UPDATE chapters SET name = ?, chapter_number = ?, description = ?, estimated_hours = ?, updated_at = NOW() WHERE id = ?")
                ->bind(1, $data['name'])
                ->bind(2, $data['chapter_number'])
                ->bind(3, $data['description'] ?: null)
                ->bind(4, $data['estimated_hours'] ?: null)
                ->bind(5, $id)
                ->execute();

            Audit::log('update', 'academics_chapters', $id, "Updated chapter {$data['name']}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(['id' => $id, 'name' => $data['name'], 'chapter_number' => $data['chapter_number'], 'estimated_hours' => $data['estimated_hours']], 'Chapter updated successfully');
            }
            showSuccess('Chapter updated successfully');
            redirect('academics/chapters/' . $chapter->subject_id);
        } catch (Exception $e) {
            $this->jsonError('Failed to update chapter: ' . $e->getMessage());
        }
    }

    public function chapterDelete($id)
    {
        if (!$this->validateCSRF()) return;

        $chapter = $this->db->query("SELECT * FROM chapters WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$chapter) {
            $this->jsonError('Chapter not found');
            return;
        }

        try {
            $this->db->query("UPDATE chapters SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'academics_chapters', $id, "Soft deleted chapter {$chapter->name}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Chapter deleted successfully');
            }
            showSuccess('Chapter deleted successfully');
            redirect('academics/chapters/' . $chapter->subject_id);
        } catch (Exception $e) {
            $msg = 'Failed to delete chapter: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('academics/chapters/' . $chapter->subject_id);
        }
    }

    public function academicYears()
    {
        $pageTitle = 'Academic Years';
        $academicYears = $this->db->query("SELECT * FROM academic_years ORDER BY is_current DESC, start_date DESC")->resultSet();
        $this->adminView('academics/academic_years', compact('pageTitle', 'academicYears'));
    }

    public function academicYearCreate()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'name' => 'required|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        if (strtotime($data['end_date']) <= strtotime($data['start_date'])) {
            $this->jsonError('End date must be after start date');
            return;
        }

        $existing = $this->db->query("SELECT id FROM academic_years WHERE name = ?")
            ->bind(1, $data['name'])->single();
        if ($existing) {
            $this->jsonError('Academic year with this name already exists');
            return;
        }

        try {
            $this->db->query("INSERT INTO academic_years (name, start_date, end_date, is_current, created_at, updated_at) VALUES (?, ?, ?, 0, NOW(), NOW())")
                ->bind(1, $data['name'])
                ->bind(2, $data['start_date'])
                ->bind(3, $data['end_date'])
                ->execute();

            $yearId = $this->db->lastInsertId();
            Audit::log('create', 'academics_years', $yearId, "Created academic year {$data['name']}");

            if (isAjaxRequest()) {
                $this->jsonSuccess(['id' => $yearId, 'name' => $data['name'], 'start_date' => $data['start_date'], 'end_date' => $data['end_date']], 'Academic year created successfully');
            }
            showSuccess('Academic year created successfully');
            redirect('academics/academic-years');
        } catch (Exception $e) {
            $this->jsonError('Failed to create academic year: ' . $e->getMessage());
        }
    }

    public function academicYearSetCurrent($id)
    {
        if (!$this->validateCSRF()) return;

        $year = $this->db->query("SELECT * FROM academic_years WHERE id = ?")->bind(1, $id)->single();
        if (!$year) {
            $this->jsonError('Academic year not found');
            return;
        }

        $this->db->beginTransaction();
        try {
            $this->db->query("UPDATE academic_years SET is_current = 0")->execute();
            $this->db->query("UPDATE academic_years SET is_current = 1, updated_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            Audit::log('update', 'academics_years', $id, "Set academic year {$year->name} as current");

            $this->db->commit();

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Academic year set as current successfully');
            }
            showSuccess('Academic year set as current successfully');
            redirect('academics/academic-years');
        } catch (Exception $e) {
            $this->db->rollback();
            $msg = 'Failed to set academic year: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('academics/academic-years');
        }
    }

    public function timetable()
    {
        $pageTitle = 'Timetable Management';
        $classes = $this->db->query("SELECT id, name, section FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $teachers = $this->db->query("SELECT u.id, u.full_name FROM users u WHERE (u.role_id = 3 OR u.role_id = 4) AND u.status = 'active' ORDER BY u.full_name")->resultSet();

        $classId = $this->getGet('class_id');
        $day = $this->getGet('day', strtoupper(date('l')));

        $timetable = [];
        $days = ['MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];

        if ($classId) {
            $timetable = $this->db->query("
                SELECT t.*, s.name as subject_name, s.code as subject_code, u.full_name as teacher_name
                FROM timetable t
                LEFT JOIN subjects s ON t.subject_id = s.id
                LEFT JOIN users u ON t.teacher_id = u.id
                WHERE t.class_id = ? AND t.day = ?
                ORDER BY t.start_time
            ")->bind(1, $classId)->bind(2, $day)->resultSet();
        }

        $this->adminView('academics/timetable', compact('pageTitle', 'classes', 'teachers', 'classId', 'day', 'days', 'timetable'));
    }

    public function timetableCreate()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'class_id' => 'required|integer',
            'subject_id' => 'required|integer',
            'teacher_id' => 'required|integer',
            'day' => 'required|max:20',
            'start_time' => 'required',
            'end_time' => 'required',
            'room' => 'max:50',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        if (strtotime($data['end_time']) <= strtotime($data['start_time'])) {
            $this->jsonError('End time must be after start time');
            return;
        }

        $conflict = $this->db->query("
            SELECT t.id, s.name as subject_name, u.full_name as teacher_name
            FROM timetable t
            LEFT JOIN subjects s ON t.subject_id = s.id
            LEFT JOIN users u ON t.teacher_id = u.id
            WHERE t.class_id = ? AND t.day = ? AND t.deleted_at IS NULL
            AND (
                (t.start_time < ? AND t.end_time > ?)
                OR (t.start_time < ? AND t.end_time > ?)
                OR (t.start_time >= ? AND t.end_time <= ?)
            )
            LIMIT 1
        ")->bind(1, $data['class_id'])->bind(2, $data['day'])
            ->bind(3, $data['end_time'])->bind(4, $data['start_time'])
            ->bind(5, $data['end_time'])->bind(6, $data['start_time'])
            ->bind(7, $data['start_time'])->bind(8, $data['end_time'])
            ->single();

        if ($conflict) {
            $this->jsonError("Time slot conflicts with existing entry: {$conflict->subject_name} ({$conflict->teacher_name})");
            return;
        }

        $teacherConflict = $this->db->query("
            SELECT id FROM timetable
            WHERE teacher_id = ? AND day = ? AND deleted_at IS NULL
            AND (
                (start_time < ? AND end_time > ?)
                OR (start_time < ? AND end_time > ?)
            )
            LIMIT 1
        ")->bind(1, $data['teacher_id'])->bind(2, $data['day'])
            ->bind(3, $data['end_time'])->bind(4, $data['start_time'])
            ->bind(5, $data['end_time'])->bind(6, $data['start_time'])
            ->single();

        if ($teacherConflict) {
            $this->jsonError('Teacher already has a class scheduled during this time slot');
            return;
        }

        try {
            $this->db->query("INSERT INTO timetable (class_id, subject_id, teacher_id, day, start_time, end_time, room, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                ->bind(1, $data['class_id'])
                ->bind(2, $data['subject_id'])
                ->bind(3, $data['teacher_id'])
                ->bind(4, strtoupper($data['day']))
                ->bind(5, $data['start_time'])
                ->bind(6, $data['end_time'])
                ->bind(7, $data['room'] ?: null)
                ->execute();

            $entryId = $this->db->lastInsertId();
            Audit::log('create', 'academics_timetable', $entryId, "Added timetable entry for class {$data['class_id']} on {$data['day']}");

            $this->jsonSuccess(['id' => $entryId], 'Timetable entry added successfully');
        } catch (Exception $e) {
            $this->jsonError('Failed to add timetable entry: ' . $e->getMessage());
        }
    }

    public function timetableDelete($id)
    {
        if (!$this->validateCSRF()) return;

        $entry = $this->db->query("SELECT * FROM timetable WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$entry) {
            $this->jsonError('Timetable entry not found');
            return;
        }

        try {
            $this->db->query("UPDATE timetable SET deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            Audit::log('delete', 'academics_timetable', $id, "Deleted timetable entry");

            $this->jsonSuccess(null, 'Timetable entry deleted successfully');
        } catch (Exception $e) {
            $this->jsonError('Failed to delete timetable entry: ' . $e->getMessage());
        }
    }

    public function getTimetable($classId, $day)
    {
        $entries = $this->db->query("
            SELECT t.*, s.name as subject_name, s.code as subject_code, u.full_name as teacher_name
            FROM timetable t
            LEFT JOIN subjects s ON t.subject_id = s.id
            LEFT JOIN users u ON t.teacher_id = u.id
            WHERE t.class_id = ? AND t.day = ? AND t.deleted_at IS NULL
            ORDER BY t.start_time
        ")->bind(1, $classId)->bind(2, strtoupper($day))->resultSet();

        $this->jsonSuccess($entries);
    }

    public function calendar()
    {
        $pageTitle = 'Academic Calendar';

        $month = $this->getGet('month', date('m'));
        $year = $this->getGet('year', date('Y'));

        $holidays = $this->db->query("
            SELECT * FROM academic_holidays
            WHERE MONTH(holiday_date) = ? AND YEAR(holiday_date) = ?
            ORDER BY holiday_date
        ")->bind(1, $month)->bind(2, $year)->resultSet();

        $events = $this->db->query("
            SELECT * FROM academic_events
            WHERE (MONTH(event_date) = ? AND YEAR(event_date) = ?)
            OR (MONTH(end_date) = ? AND YEAR(end_date) = ?)
            ORDER BY event_date
        ")->bind(1, $month)->bind(2, $year)->bind(3, $month)->bind(4, $year)->resultSet();

        $this->adminView('academics/calendar', compact('pageTitle', 'holidays', 'events', 'month', 'year'));
    }

    public function holidayCreate()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'title' => 'required|max:200',
            'holiday_date' => 'required|date',
            'type' => 'required|in:holiday,event,break,exam',
            'description' => 'max:500',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->errorList());
            return;
        }

        try {
            $this->db->query("INSERT INTO academic_holidays (title, holiday_date, type, description, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())")
                ->bind(1, $data['title'])
                ->bind(2, $data['holiday_date'])
                ->bind(3, $data['type'])
                ->bind(4, $data['description'] ?: null)
                ->execute();

            $holidayId = $this->db->lastInsertId();
            Audit::log('create', 'academics_holidays', $holidayId, "Created holiday/event {$data['title']} on {$data['holiday_date']}");

            $this->jsonSuccess(['id' => $holidayId, 'title' => $data['title'], 'holiday_date' => $data['holiday_date'], 'type' => $data['type']], 'Holiday/Event added successfully');
        } catch (Exception $e) {
            $this->jsonError('Failed to add holiday: ' . $e->getMessage());
        }
    }
}
