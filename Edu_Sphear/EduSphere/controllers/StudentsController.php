<?php
require_once __DIR__ . '/BaseController.php';

class StudentsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $pageTitle = 'Manage Students';
        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $divisions = $this->db->query("SELECT id, name FROM divisions ORDER BY name")->resultSet();

        $conditions = ['s.deleted_at IS NULL'];
        $params = [];

        if ($search = $this->getGet('search')) {
            $conditions[] = "(s.first_name LIKE ? OR s.last_name LIKE ? OR CONCAT(s.first_name, ' ', s.last_name) LIKE ? OR s.student_id LIKE ? OR s.roll_number LIKE ? OR s.phone LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        if ($classId = $this->getGet('class_id')) {
            $conditions[] = 's.class_id = ?';
            $params[] = $classId;
        }
        if ($divisionId = $this->getGet('division_id')) {
            $conditions[] = 's.division_id = ?';
            $params[] = $divisionId;
        }
        if ($status = $this->getGet('status')) {
            $conditions[] = 's.status = ?';
            $params[] = $status;
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM students s WHERE {$where}";
        $query = "SELECT s.*, c.name as class_name, d.name as division_name FROM students s LEFT JOIN classes c ON s.class_id = c.id LEFT JOIN divisions d ON s.division_id = d.id WHERE {$where} ORDER BY s.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $students = $result['items'];
        $pagination = $result['pagination'];

        $this->adminView('students/index', compact('pageTitle', 'students', 'pagination', 'classes', 'divisions', 'search', 'classId', 'divisionId', 'status'));
    }

    public function add()
    {
        $pageTitle = 'Add Student';
        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $divisions = $this->db->query("SELECT id, name FROM divisions ORDER BY name")->resultSet();
        $academicYears = getAcademicYears();
        $this->adminView('students/form', compact('pageTitle', 'classes', 'divisions', 'academicYears'));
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
            'class_id' => 'required|integer',
            'admission_date' => 'required|date',
            'father_name' => 'required|max:100',
            'father_phone' => 'required|phone|max:20',
            'address_line1' => 'required|max:255',
            'city' => 'required|max:100',
            'state' => 'required|max:100',
            'country' => 'required|max:100',
            'zipcode' => 'required|max:20',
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
            $academicYear = getCurrentAcademicYear();
            $year = $academicYear ? date('Y', strtotime($academicYear->start_date)) : date('Y');
            $studentId = generateStudentId($year, $data['class_id']);

            $password = DEFAULT_PASSWORD;
            $hashedPassword = Security::hashPassword($password);

            $this->db->query("INSERT INTO users (username, email, password, role_id, full_name, phone, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $studentId)
                ->bind(2, $data['email'] ?: null)
                ->bind(3, $hashedPassword)
                ->bind(4, ROLE_STUDENT)
                ->bind(5, $data['first_name'] . ' ' . $data['last_name'])
                ->bind(6, $data['phone'])
                ->execute();
            $userId = $this->db->lastInsertId();

            $this->db->query("INSERT INTO students (student_id, user_id, first_name, last_name, email, phone, date_of_birth, gender, blood_group, class_id, division_id, roll_number, admission_date, address_line1, address_line2, city, state, country, zipcode, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $studentId)
                ->bind(2, $userId)
                ->bind(3, $data['first_name'])
                ->bind(4, $data['last_name'])
                ->bind(5, $data['email'] ?: null)
                ->bind(6, $data['phone'])
                ->bind(7, $data['date_of_birth'])
                ->bind(8, $data['gender'])
                ->bind(9, $data['blood_group'] ?: null)
                ->bind(10, $data['class_id'])
                ->bind(11, $data['division_id'] ?: null)
                ->bind(12, $data['roll_number'] ?: null)
                ->bind(13, $data['admission_date'])
                ->bind(14, $data['address_line1'])
                ->bind(15, $data['address_line2'] ?: null)
                ->bind(16, $data['city'])
                ->bind(17, $data['state'])
                ->bind(18, $data['country'])
                ->bind(19, $data['zipcode'])
                ->execute();
            $studentDbId = $this->db->lastInsertId();

            $parentUsername = 'PAR_' . $studentId;
            $parentFullName = $data['father_name'];
            $parentPassword = Security::hashPassword(DEFAULT_PASSWORD);

            $this->db->query("INSERT INTO users (username, email, password, role_id, full_name, phone, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $parentUsername)
                ->bind(2, $data['father_email'] ?: null)
                ->bind(3, $parentPassword)
                ->bind(4, ROLE_PARENT)
                ->bind(5, $parentFullName)
                ->bind(6, $data['father_phone'])
                ->execute();
            $parentUserId = $this->db->lastInsertId();

            $this->db->query("INSERT INTO parents (user_id, father_name, father_phone, father_email, mother_name, mother_phone, mother_email, guardian_name, guardian_phone, guardian_email, address_line1, address_line2, city, state, country, zipcode, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                ->bind(1, $parentUserId)
                ->bind(2, $data['father_name'])
                ->bind(3, $data['father_phone'])
                ->bind(4, $data['father_email'] ?: null)
                ->bind(5, $data['mother_name'] ?: null)
                ->bind(6, $data['mother_phone'] ?: null)
                ->bind(7, $data['mother_email'] ?: null)
                ->bind(8, $data['guardian_name'] ?: null)
                ->bind(9, $data['guardian_phone'] ?: null)
                ->bind(10, $data['guardian_email'] ?: null)
                ->bind(11, $data['address_line1'])
                ->bind(12, $data['address_line2'] ?: null)
                ->bind(13, $data['city'])
                ->bind(14, $data['state'])
                ->bind(15, $data['country'])
                ->bind(16, $data['zipcode'])
                ->execute();
            $parentId = $this->db->lastInsertId();

            $this->db->query("INSERT INTO student_parents (student_id, parent_id, relationship, is_primary, created_at) VALUES (?, ?, 'father', 1, NOW())")
                ->bind(1, $studentDbId)
                ->bind(2, $parentId)
                ->execute();

            if (!empty($data['allergies'])) {
                $this->db->query("INSERT INTO student_medical (student_id, allergies, medical_conditions, emergency_contact, emergency_phone, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())")
                    ->bind(1, $studentDbId)
                    ->bind(2, $data['allergies'] ?: null)
                    ->bind(3, $data['medical_conditions'] ?: null)
                    ->bind(4, $data['emergency_contact'] ?: null)
                    ->bind(5, $data['emergency_phone'] ?: null)
                    ->execute();
            }

            Audit::log('create', 'students', $studentDbId, "Created student {$studentId} ({$data['first_name']} {$data['last_name']})");

            $this->db->commit();

            showSuccess("Student {$studentId} created successfully. Default password: " . DEFAULT_PASSWORD);
            redirect('students');
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to create student: ' . $e->getMessage());
            $this->add();
        }
    }

    public function show($id)
    {
        $pageTitle = 'Student Profile';
        $student = $this->db->query("SELECT s.*, c.name as class_name, d.name as division_name, u.username, u.email as user_email FROM students s LEFT JOIN classes c ON s.class_id = c.id LEFT JOIN divisions d ON s.division_id = d.id LEFT JOIN users u ON s.user_id = u.id WHERE s.id = ? AND s.deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$student) {
            showError('Student not found');
            redirect('students');
        }

        $parents = $this->db->query("SELECT p.*, sp.relationship, sp.is_primary FROM parents p JOIN student_parents sp ON p.id = sp.parent_id WHERE sp.student_id = ?")
            ->bind(1, $id)->resultSet();

        $medical = $this->db->query("SELECT * FROM student_medical WHERE student_id = ? LIMIT 1")
            ->bind(1, $id)->single();

        $documents = $this->db->query("SELECT * FROM student_documents WHERE student_id = ? ORDER BY created_at DESC")
            ->bind(1, $id)->resultSet();

        $feeSummary = $this->db->query("SELECT COUNT(*) as total_invoices, SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_invoices, SUM(CASE WHEN status = 'unpaid' THEN 1 ELSE 0 END) as unpaid_invoices, SUM(total_amount) as total_amount, SUM(paid_amount) as paid_amount, SUM(due_amount) as due_amount FROM fee_invoices WHERE student_id = ?")
            ->bind(1, $id)->single();

        $attendanceSummary = $this->db->query("SELECT COUNT(*) as total_days, SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days, SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days, SUM(CASE WHEN status = 'leave' THEN 1 ELSE 0 END) as leave_days FROM attendance WHERE student_id = ? AND MONTH(attendance_date) = MONTH(CURRENT_DATE()) AND YEAR(attendance_date) = YEAR(CURRENT_DATE())")
            ->bind(1, $id)->single();

        Audit::log('view', 'students', $id, "Viewed student profile: {$student->first_name} {$student->last_name}");

        $this->adminView('students/view', compact('pageTitle', 'student', 'parents', 'medical', 'documents', 'feeSummary', 'attendanceSummary'));
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Student';
        $student = $this->db->query("SELECT * FROM students WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$student) {
            showError('Student not found');
            redirect('students');
        }

        $parentLink = $this->db->query("SELECT p.*, sp.relationship, sp.is_primary FROM parents p JOIN student_parents sp ON p.id = sp.parent_id WHERE sp.student_id = ?")
            ->bind(1, $id)->single();

        $medical = $this->db->query("SELECT * FROM student_medical WHERE student_id = ? LIMIT 1")
            ->bind(1, $id)->single();

        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $divisions = $this->db->query("SELECT id, name FROM divisions ORDER BY name")->resultSet();
        $academicYears = getAcademicYears();

        $this->adminView('students/form', compact('pageTitle', 'student', 'parentLink', 'medical', 'classes', 'divisions', 'academicYears'));
    }

    public function update($id)
    {
        if (!$this->validateCSRF()) return;
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }

        $student = $this->db->query("SELECT * FROM students WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$student) {
            showError('Student not found');
            redirect('students');
        }

        $validator = new Validator();
        $rules = [
            'first_name' => 'required|alpha|min:2|max:50',
            'last_name' => 'required|alpha|min:2|max:50',
            'email' => 'email|max:100',
            'phone' => 'required|phone|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'class_id' => 'required|integer',
            'admission_date' => 'required|date',
            'father_name' => 'required|max:100',
            'father_phone' => 'required|phone|max:20',
            'address_line1' => 'required|max:255',
            'city' => 'required|max:100',
            'state' => 'required|max:100',
            'country' => 'required|max:100',
            'zipcode' => 'required|max:20',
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
            $this->db->query("UPDATE students SET first_name = ?, last_name = ?, email = ?, phone = ?, date_of_birth = ?, gender = ?, blood_group = ?, class_id = ?, division_id = ?, roll_number = ?, admission_date = ?, address_line1 = ?, address_line2 = ?, city = ?, state = ?, country = ?, zipcode = ?, updated_at = NOW() WHERE id = ?")
                ->bind(1, $data['first_name'])
                ->bind(2, $data['last_name'])
                ->bind(3, $data['email'] ?: null)
                ->bind(4, $data['phone'])
                ->bind(5, $data['date_of_birth'])
                ->bind(6, $data['gender'])
                ->bind(7, $data['blood_group'] ?: null)
                ->bind(8, $data['class_id'])
                ->bind(9, $data['division_id'] ?: null)
                ->bind(10, $data['roll_number'] ?: null)
                ->bind(11, $data['admission_date'])
                ->bind(12, $data['address_line1'])
                ->bind(13, $data['address_line2'] ?: null)
                ->bind(14, $data['city'])
                ->bind(15, $data['state'])
                ->bind(16, $data['country'])
                ->bind(17, $data['zipcode'])
                ->bind(18, $id)
                ->execute();

            if ($student->user_id) {
                $this->db->query("UPDATE users SET full_name = ?, email = ?, phone = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['first_name'] . ' ' . $data['last_name'])
                    ->bind(2, $data['email'] ?: null)
                    ->bind(3, $data['phone'])
                    ->bind(4, $student->user_id)
                    ->execute();
            }

            $parentLink = $this->db->query("SELECT p.id, p.user_id FROM parents p JOIN student_parents sp ON p.id = sp.parent_id WHERE sp.student_id = ?")
                ->bind(1, $id)->single();

            if ($parentLink) {
                $this->db->query("UPDATE parents SET father_name = ?, father_phone = ?, father_email = ?, mother_name = ?, mother_phone = ?, mother_email = ?, guardian_name = ?, guardian_phone = ?, guardian_email = ?, address_line1 = ?, address_line2 = ?, city = ?, state = ?, country = ?, zipcode = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['father_name'])
                    ->bind(2, $data['father_phone'])
                    ->bind(3, $data['father_email'] ?: null)
                    ->bind(4, $data['mother_name'] ?: null)
                    ->bind(5, $data['mother_phone'] ?: null)
                    ->bind(6, $data['mother_email'] ?: null)
                    ->bind(7, $data['guardian_name'] ?: null)
                    ->bind(8, $data['guardian_phone'] ?: null)
                    ->bind(9, $data['guardian_email'] ?: null)
                    ->bind(10, $data['address_line1'])
                    ->bind(11, $data['address_line2'] ?: null)
                    ->bind(12, $data['city'])
                    ->bind(13, $data['state'])
                    ->bind(14, $data['country'])
                    ->bind(15, $data['zipcode'])
                    ->bind(16, $parentLink->id)
                    ->execute();

                if ($parentLink->user_id) {
                    $this->db->query("UPDATE users SET full_name = ?, phone = ?, updated_at = NOW() WHERE id = ?")
                        ->bind(1, $data['father_name'])
                        ->bind(2, $data['father_phone'])
                        ->bind(3, $parentLink->user_id)
                        ->execute();
                }
            }

            if (!empty($data['allergies']) || !empty($data['medical_conditions']) || !empty($data['emergency_contact'])) {
                $existingMedical = $this->db->query("SELECT id FROM student_medical WHERE student_id = ? LIMIT 1")
                    ->bind(1, $id)->single();
                if ($existingMedical) {
                    $this->db->query("UPDATE student_medical SET allergies = ?, medical_conditions = ?, emergency_contact = ?, emergency_phone = ?, updated_at = NOW() WHERE student_id = ?")
                        ->bind(1, $data['allergies'] ?: null)
                        ->bind(2, $data['medical_conditions'] ?: null)
                        ->bind(3, $data['emergency_contact'] ?: null)
                        ->bind(4, $data['emergency_phone'] ?: null)
                        ->bind(5, $id)
                        ->execute();
                } else {
                    $this->db->query("INSERT INTO student_medical (student_id, allergies, medical_conditions, emergency_contact, emergency_phone, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())")
                        ->bind(1, $id)
                        ->bind(2, $data['allergies'] ?: null)
                        ->bind(3, $data['medical_conditions'] ?: null)
                        ->bind(4, $data['emergency_contact'] ?: null)
                        ->bind(5, $data['emergency_phone'] ?: null)
                        ->execute();
                }
            }

            Audit::log('update', 'students', $id, "Updated student {$student->student_id} ({$data['first_name']} {$data['last_name']})");

            $this->db->commit();

            showSuccess('Student updated successfully');
            redirect('students/show/' . $id);
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to update student: ' . $e->getMessage());
            $this->edit($id);
        }
    }

    public function delete($id)
    {
        if (!$this->validateCSRF()) return;

        $student = $this->db->query("SELECT * FROM students WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$student) {
            $this->jsonError('Student not found');
            return;
        }

        $this->db->beginTransaction();
        try {
            $this->db->query("UPDATE students SET status = 'inactive', deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            if ($student->user_id) {
                $this->db->query("UPDATE users SET status = 'inactive' WHERE id = ?")
                    ->bind(1, $student->user_id)->execute();
            }

            Audit::log('delete', 'students', $id, "Soft deleted student {$student->student_id} ({$student->first_name} {$student->last_name})");

            $this->db->commit();

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Student deleted successfully');
            }
            showSuccess('Student deleted successfully');
            redirect('students');
        } catch (Exception $e) {
            $this->db->rollback();
            $msg = 'Failed to delete student: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('students');
        }
    }

    public function documents($id)
    {
        $student = $this->db->query("SELECT id, student_id, first_name, last_name FROM students WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$student) {
            showError('Student not found');
            redirect('students');
        }
        $documents = $this->db->query("SELECT * FROM student_documents WHERE student_id = ? ORDER BY created_at DESC")
            ->bind(1, $id)->resultSet();
        $pageTitle = 'Documents - ' . $student->first_name . ' ' . $student->last_name;
        $this->adminView('students/documents', compact('pageTitle', 'student', 'documents'));
    }

    public function uploadDocument($id)
    {
        if (!$this->validateCSRF()) return;
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }

        $student = $this->db->query("SELECT id, student_id, first_name, last_name FROM students WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$student) {
            $this->jsonError('Student not found');
            return;
        }

        if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
            $this->jsonError('No file uploaded or upload error');
            return;
        }

        $targetDir = dirname(__DIR__) . '/uploads/students/' . $id;
        $result = uploadFile($_FILES['document'], $targetDir, ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);

        if (!$result['success']) {
            $this->jsonError($result['message']);
            return;
        }

        $docType = $this->getPost('document_type', 'other');
        $docName = $this->getPost('document_name', $_FILES['document']['name']);
        $notes = $this->getPost('notes');

        $this->db->query("INSERT INTO student_documents (student_id, document_name, document_type, file_name, file_path, file_size, file_type, notes, uploaded_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())")
            ->bind(1, $id)
            ->bind(2, $docName)
            ->bind(3, $docType)
            ->bind(4, $result['filename'])
            ->bind(5, $result['path'])
            ->bind(6, $result['size'])
            ->bind(7, $result['type'])
            ->bind(8, $notes ?: null)
            ->bind(9, Session::userId())
            ->execute();

        $docId = $this->db->lastInsertId();

        Audit::log('upload_document', 'students', $id, "Uploaded document '{$docName}' for student {$student->student_id}");

        $this->jsonSuccess(['id' => $docId, 'filename' => $result['filename'], 'name' => $docName, 'type' => $docType, 'size' => $result['size']], 'Document uploaded successfully');
    }

    public function deleteDocument($docId)
    {
        if (!$this->validateCSRF()) return;

        $doc = $this->db->query("SELECT * FROM student_documents WHERE id = ?")
            ->bind(1, $docId)->single();
        if (!$doc) {
            $this->jsonError('Document not found');
            return;
        }

        deleteFile($doc->file_path);

        $this->db->query("DELETE FROM student_documents WHERE id = ?")
            ->bind(1, $docId)->execute();

        Audit::log('delete_document', 'students', $doc->student_id, "Deleted document '{$doc->document_name}'");

        $this->jsonSuccess(null, 'Document deleted successfully');
    }

    public function search()
    {
        $query = $this->getGet('q', '');
        $classId = $this->getGet('class_id');
        $limit = $this->getGet('limit', 20);

        $conditions = ['s.deleted_at IS NULL'];
        $params = [];

        if (!empty($query)) {
            $conditions[] = "(s.first_name LIKE ? OR s.last_name LIKE ? OR CONCAT(s.first_name, ' ', s.last_name) LIKE ? OR s.student_id LIKE ? OR s.roll_number LIKE ? OR s.phone LIKE ?)";
            $term = "%{$query}%";
            $params = array_merge($params, [$term, $term, $term, $term, $term, $term]);
        }
        if ($classId) {
            $conditions[] = 's.class_id = ?';
            $params[] = $classId;
        }

        $where = implode(' AND ', $conditions);

        $students = $this->db->query("SELECT s.id, s.student_id, s.first_name, s.last_name, s.roll_number, s.phone, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE {$where} ORDER BY s.first_name ASC LIMIT ?")
            ->bind(1, $limit, PDO::PARAM_INT);

        foreach ($params as $i => $param) {
            $students->bind($i + 1, $param);
        }
        if (!empty($params)) {
            $students->bind(count($params) + 1, $limit, PDO::PARAM_INT);
        } else {
            $students->bind(1, $limit, PDO::PARAM_INT);
        }

        $results = $students->resultSet();
        $this->jsonSuccess($results);
    }

    public function getByClass($classId)
    {
        $students = $this->db->query("SELECT s.id, s.student_id, s.first_name, s.last_name, s.roll_number FROM students s WHERE s.class_id = ? AND s.deleted_at IS NULL AND s.status = 'active' ORDER BY s.first_name ASC")
            ->bind(1, $classId)->resultSet();
        $this->jsonSuccess($students);
    }
}
