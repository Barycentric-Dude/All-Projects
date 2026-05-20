<?php
require_once __DIR__ . '/BaseController.php';

class TeachersController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $pageTitle = 'Manage Teachers';
        $departments = $this->db->query("SELECT DISTINCT department FROM teachers WHERE deleted_at IS NULL AND department IS NOT NULL ORDER BY department")->resultSet();

        $conditions = ['t.deleted_at IS NULL'];
        $params = [];

        if ($search = $this->getGet('search')) {
            $conditions[] = "(t.first_name LIKE ? OR t.last_name LIKE ? OR CONCAT(t.first_name, ' ', t.last_name) LIKE ? OR t.teacher_id LIKE ? OR t.department LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        if ($department = $this->getGet('department')) {
            $conditions[] = 't.department = ?';
            $params[] = $department;
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM teachers t WHERE {$where}";
        $query = "SELECT t.*, u.username FROM teachers t LEFT JOIN users u ON t.user_id = u.id WHERE {$where} ORDER BY t.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $teachers = $result['items'];
        $pagination = $result['pagination'];

        $this->adminView('teachers/index', compact('pageTitle', 'teachers', 'pagination', 'departments', 'search', 'department'));
    }

    public function add()
    {
        $pageTitle = 'Add Teacher';
        $departments = $this->db->query("SELECT DISTINCT department FROM teachers WHERE deleted_at IS NULL AND department IS NOT NULL ORDER BY department")->resultSet();
        $this->adminView('teachers/form', compact('pageTitle', 'departments'));
    }

    public function store()
    {
        if (!$this->validateCSRF()) return;
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }

        $validator = new Validator();
        $rules = [
            'first_name' => 'required|alpha|min:2|max:50',
            'last_name' => 'required|alpha|min:2|max:50',
            'email' => 'email|max:100',
            'phone' => 'required|phone|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'department' => 'required|max:100',
            'designation' => 'required|max:100',
            'joining_date' => 'required|date',
            'employment_type' => 'required|in:permanent,contract,probation,part_time,visiting',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            setOld($data);
            showError('Please fix the errors below.');
            $this->add();
            return;
        }

        $this->db->beginTransaction();
        try {
            $teacherId = $this->generateEmployeeId();

            $hashedPassword = Security::hashPassword(DEFAULT_PASSWORD);

            $this->db->query("INSERT INTO users (username, email, password, role_id, full_name, phone, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $teacherId)
                ->bind(2, $data['email'] ?: null)
                ->bind(3, $hashedPassword)
                ->bind(4, ROLE_TEACHER)
                ->bind(5, $data['first_name'] . ' ' . $data['last_name'])
                ->bind(6, $data['phone'])
                ->execute();
            $userId = $this->db->lastInsertId();

            $this->db->query("INSERT INTO teachers (teacher_id, user_id, first_name, last_name, email, phone, date_of_birth, gender, qualification, specialization, experience_years, joining_date, employment_type, department, designation, address, photo, bank_name, bank_account, bank_ifsc, pan_number, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $teacherId)
                ->bind(2, $userId)
                ->bind(3, $data['first_name'])
                ->bind(4, $data['last_name'])
                ->bind(5, $data['email'] ?: null)
                ->bind(6, $data['phone'])
                ->bind(7, $data['date_of_birth'])
                ->bind(8, $data['gender'])
                ->bind(9, $data['qualification'] ?: null)
                ->bind(10, $data['specialization'] ?: null)
                ->bind(11, $data['experience_years'] ?: null)
                ->bind(12, $data['joining_date'])
                ->bind(13, $data['employment_type'])
                ->bind(14, $data['department'])
                ->bind(15, $data['designation'])
                ->bind(16, $data['address'] ?: null)
                ->bind(17, null)
                ->bind(18, $data['bank_name'] ?: null)
                ->bind(19, $data['bank_account'] ?: null)
                ->bind(20, $data['bank_ifsc'] ?: null)
                ->bind(21, $data['pan_number'] ?: null)
                ->execute();
            $teacherDbId = $this->db->lastInsertId();

            Audit::log('create', 'teachers', $teacherDbId, "Created teacher {$teacherId} ({$data['first_name']} {$data['last_name']})");

            $this->db->commit();

            showSuccess("Teacher {$teacherId} created successfully. Default password: " . DEFAULT_PASSWORD);
            redirect('teachers');
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to create teacher: ' . $e->getMessage());
            $this->add();
        }
    }

    public function show($id)
    {
        $pageTitle = 'Teacher Profile';
        $teacher = $this->db->query("SELECT t.*, u.username, u.email as user_email FROM teachers t LEFT JOIN users u ON t.user_id = u.id WHERE t.id = ? AND t.deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$teacher) {
            showError('Teacher not found');
            redirect('teachers');
        }

        $subjects = $this->db->query("SELECT ts.*, s.name as subject_name, s.code as subject_code, c.name as class_name, d.name as division_name FROM teacher_subjects ts LEFT JOIN subjects s ON ts.subject_id = s.id LEFT JOIN classes c ON ts.class_id = c.id LEFT JOIN divisions d ON ts.division_id = d.id WHERE ts.teacher_id = ? ORDER BY c.name, d.name")
            ->bind(1, $id)->resultSet();

        $attendanceSummary = $this->db->query("SELECT COUNT(*) as total_days, SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days, SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days, SUM(CASE WHEN status = 'leave' THEN 1 ELSE 0 END) as leave_days FROM staff_attendance WHERE staff_type = 'teacher' AND staff_id = ? AND MONTH(attendance_date) = MONTH(CURRENT_DATE()) AND YEAR(attendance_date) = YEAR(CURRENT_DATE())")
            ->bind(1, $id)->single();

        $leaveSummary = $this->db->query("SELECT COUNT(*) as total_leaves, SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved, SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending FROM leave_requests WHERE user_id = ? AND YEAR(created_at) = YEAR(CURRENT_DATE())")
            ->bind(1, $teacher->user_id)->single();

        Audit::log('view', 'teachers', $id, "Viewed teacher profile: {$teacher->first_name} {$teacher->last_name}");

        $this->adminView('teachers/view', compact('pageTitle', 'teacher', 'subjects', 'attendanceSummary', 'leaveSummary'));
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Teacher';
        $teacher = $this->db->query("SELECT * FROM teachers WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$teacher) {
            showError('Teacher not found');
            redirect('teachers');
        }
        $departments = $this->db->query("SELECT DISTINCT department FROM teachers WHERE deleted_at IS NULL AND department IS NOT NULL ORDER BY department")->resultSet();
        $this->adminView('teachers/form', compact('pageTitle', 'teacher', 'departments'));
    }

    public function update($id)
    {
        if (!$this->validateCSRF()) return;
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }

        $teacher = $this->db->query("SELECT * FROM teachers WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$teacher) {
            showError('Teacher not found');
            redirect('teachers');
        }

        $validator = new Validator();
        $rules = [
            'first_name' => 'required|alpha|min:2|max:50',
            'last_name' => 'required|alpha|min:2|max:50',
            'email' => 'email|max:100',
            'phone' => 'required|phone|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'department' => 'required|max:100',
            'designation' => 'required|max:100',
            'joining_date' => 'required|date',
            'employment_type' => 'required|in:permanent,contract,probation,part_time,visiting',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            setOld($data);
            showError('Please fix the errors below.');
            $this->edit($id);
            return;
        }

        $this->db->beginTransaction();
        try {
            $this->db->query("UPDATE teachers SET first_name = ?, last_name = ?, email = ?, phone = ?, date_of_birth = ?, gender = ?, qualification = ?, specialization = ?, experience_years = ?, joining_date = ?, employment_type = ?, department = ?, designation = ?, address = ?, bank_name = ?, bank_account = ?, bank_ifsc = ?, pan_number = ?, updated_at = NOW() WHERE id = ?")
                ->bind(1, $data['first_name'])
                ->bind(2, $data['last_name'])
                ->bind(3, $data['email'] ?: null)
                ->bind(4, $data['phone'])
                ->bind(5, $data['date_of_birth'])
                ->bind(6, $data['gender'])
                ->bind(7, $data['qualification'] ?: null)
                ->bind(8, $data['specialization'] ?: null)
                ->bind(9, $data['experience_years'] ?: null)
                ->bind(10, $data['joining_date'])
                ->bind(11, $data['employment_type'])
                ->bind(12, $data['department'])
                ->bind(13, $data['designation'])
                ->bind(14, $data['address'] ?: null)
                ->bind(15, $data['bank_name'] ?: null)
                ->bind(16, $data['bank_account'] ?: null)
                ->bind(17, $data['bank_ifsc'] ?: null)
                ->bind(18, $data['pan_number'] ?: null)
                ->bind(19, $id)
                ->execute();

            if ($teacher->user_id) {
                $this->db->query("UPDATE users SET full_name = ?, email = ?, phone = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['first_name'] . ' ' . $data['last_name'])
                    ->bind(2, $data['email'] ?: null)
                    ->bind(3, $data['phone'])
                    ->bind(4, $teacher->user_id)
                    ->execute();
            }

            Audit::log('update', 'teachers', $id, "Updated teacher {$teacher->teacher_id} ({$data['first_name']} {$data['last_name']})");

            $this->db->commit();

            showSuccess('Teacher updated successfully');
            redirect('teachers/show/' . $id);
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to update teacher: ' . $e->getMessage());
            $this->edit($id);
        }
    }

    public function delete($id)
    {
        if (!$this->validateCSRF()) return;

        $teacher = $this->db->query("SELECT * FROM teachers WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$teacher) {
            $this->jsonError('Teacher not found');
            return;
        }

        $this->db->beginTransaction();
        try {
            $this->db->query("UPDATE teachers SET status = 'inactive', deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            if ($teacher->user_id) {
                $this->db->query("UPDATE users SET status = 'inactive' WHERE id = ?")
                    ->bind(1, $teacher->user_id)->execute();
            }

            Audit::log('delete', 'teachers', $id, "Soft deleted teacher {$teacher->teacher_id} ({$teacher->first_name} {$teacher->last_name})");

            $this->db->commit();

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Teacher deleted successfully');
            }
            showSuccess('Teacher deleted successfully');
            redirect('teachers');
        } catch (Exception $e) {
            $this->db->rollback();
            $msg = 'Failed to delete teacher: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('teachers');
        }
    }

    public function allocate()
    {
        $pageTitle = 'Subject Allocation';
        $teachers = $this->db->query("SELECT id, teacher_id, first_name, last_name FROM teachers WHERE deleted_at IS NULL AND status = 'active' ORDER BY first_name")->resultSet();
        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $subjects = $this->db->query("SELECT id, name, code FROM subjects ORDER BY name")->resultSet();
        $divisions = $this->db->query("SELECT id, name FROM divisions ORDER BY name")->resultSet();
        $this->adminView('teachers/allocate', compact('pageTitle', 'teachers', 'classes', 'subjects', 'divisions'));
    }

    public function allocationStore()
    {
        if (!$this->validateCSRF()) return;
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }

        $teacherId = $this->getPost('teacher_id');
        $subjectId = $this->getPost('subject_id');
        $classId = $this->getPost('class_id');
        $divisionId = $this->getPost('division_id');
        $isClassTeacher = $this->getPost('is_class_teacher') ? 1 : 0;

        if (!$teacherId || !$subjectId || !$classId) {
            showError('Please fill all required fields');
            $this->allocate();
            return;
        }

        $teacher = $this->db->query("SELECT id, teacher_id, first_name, last_name FROM teachers WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $teacherId)->single();
        if (!$teacher) {
            showError('Teacher not found');
            $this->allocate();
            return;
        }

        $existing = $this->db->query("SELECT id FROM teacher_subjects WHERE teacher_id = ? AND subject_id = ? AND class_id = ? AND (division_id = ? OR (division_id IS NULL AND ? IS NULL))")
            ->bind(1, $teacherId)
            ->bind(2, $subjectId)
            ->bind(3, $classId)
            ->bind(4, $divisionId ?: null)
            ->bind(5, $divisionId ?: null)
            ->single();

        if ($existing) {
            showWarning('This subject is already allocated to this teacher for the selected class/division');
            $this->allocate();
            return;
        }

        try {
            if ($isClassTeacher) {
                $this->db->query("UPDATE teacher_subjects SET is_class_teacher = 0 WHERE teacher_id = ? AND class_id = ? AND (division_id = ? OR (division_id IS NULL AND ? IS NULL))")
                    ->bind(1, $teacherId)
                    ->bind(2, $classId)
                    ->bind(3, $divisionId ?: null)
                    ->bind(4, $divisionId ?: null)
                    ->execute();
            }

            $this->db->query("INSERT INTO teacher_subjects (teacher_id, subject_id, class_id, division_id, is_class_teacher, created_at) VALUES (?, ?, ?, ?, ?, NOW())")
                ->bind(1, $teacherId)
                ->bind(2, $subjectId)
                ->bind(3, $classId)
                ->bind(4, $divisionId ?: null)
                ->bind(5, $isClassTeacher)
                ->execute();

            Audit::log('allocate_subject', 'teachers', $teacherId, "Allocated subject ID {$subjectId} to teacher {$teacher->teacher_id} ({$teacher->first_name} {$teacher->last_name}) for class ID {$classId}");

            showSuccess('Subject allocated successfully');
            redirect('teachers/allocate');
        } catch (Exception $e) {
            showError('Failed to allocate subject: ' . $e->getMessage());
            $this->allocate();
        }
    }

    public function getSubjects($teacherId)
    {
        $subjects = $this->db->query("SELECT ts.*, s.name as subject_name, s.code as subject_code, c.name as class_name, d.name as division_name FROM teacher_subjects ts LEFT JOIN subjects s ON ts.subject_id = s.id LEFT JOIN classes c ON ts.class_id = c.id LEFT JOIN divisions d ON ts.division_id = d.id WHERE ts.teacher_id = ? ORDER BY c.name, d.name, s.name")
            ->bind(1, $teacherId)->resultSet();
        $this->jsonSuccess($subjects);
    }

    public function search()
    {
        $query = $this->getGet('q', '');
        $department = $this->getGet('department');
        $limit = $this->getGet('limit', 20);

        $conditions = ['t.deleted_at IS NULL'];
        $params = [];

        if (!empty($query)) {
            $conditions[] = "(t.first_name LIKE ? OR t.last_name LIKE ? OR CONCAT(t.first_name, ' ', t.last_name) LIKE ? OR t.teacher_id LIKE ? OR t.department LIKE ?)";
            $term = "%{$query}%";
            $params = array_merge($params, [$term, $term, $term, $term, $term]);
        }
        if ($department) {
            $conditions[] = 't.department = ?';
            $params[] = $department;
        }

        $where = implode(' AND ', $conditions);

        $sql = "SELECT t.id, t.teacher_id, t.first_name, t.last_name, t.department, t.designation, t.email, t.phone FROM teachers t WHERE {$where} ORDER BY t.first_name ASC LIMIT ?";

        $queryStmt = $this->db->query($sql);
        foreach ($params as $i => $param) {
            $queryStmt->bind($i + 1, $param);
        }
        $queryStmt->bind(count($params) + 1, $limit, PDO::PARAM_INT);

        $results = $queryStmt->resultSet();
        $this->jsonSuccess($results);
    }

    public function removeAllocation($allocationId)
    {
        if (!$this->validateCSRF()) return;

        $allocation = $this->db->query("SELECT ts.*, t.teacher_id, t.first_name, t.last_name FROM teacher_subjects ts JOIN teachers t ON ts.teacher_id = t.id WHERE ts.id = ?")
            ->bind(1, $allocationId)->single();
        if (!$allocation) {
            $this->jsonError('Allocation not found');
            return;
        }

        $this->db->query("DELETE FROM teacher_subjects WHERE id = ?")
            ->bind(1, $allocationId)->execute();

        Audit::log('remove_allocation', 'teachers', $allocation->teacher_id, "Removed subject allocation ID {$allocationId} for teacher {$allocation->teacher_id} ({$allocation->first_name} {$allocation->last_name})");

        $this->jsonSuccess(null, 'Subject allocation removed successfully');
    }

    private function generateEmployeeId()
    {
        $year = date('Y');
        $result = $this->db->query("SELECT COUNT(*) as count FROM teachers WHERE YEAR(created_at) = ?")->bind(1, $year)->single();
        return 'TCH' . $year . str_pad($result->count + 1, 4, '0', STR_PAD_LEFT);
    }
}
