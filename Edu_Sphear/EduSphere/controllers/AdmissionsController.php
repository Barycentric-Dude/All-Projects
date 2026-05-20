<?php
require_once __DIR__ . '/BaseController.php';

class AdmissionsController extends BaseController
{
    public function apply()
    {
        if (Security::checkRequestMethod('POST')) {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'first_name' => 'required|alpha|min:2|max:50',
                'last_name' => 'required|alpha|min:2|max:50',
                'date_of_birth' => 'required|date',
                'gender' => 'required|in:male,female,other',
                'class_applying_for' => 'required|integer',
                'father_name' => 'required|max:100',
                'father_phone' => 'required|phone|max:20',
                'mother_name' => 'max:100',
                'mother_phone' => 'phone|max:20',
                'address_line1' => 'required|max:255',
                'city' => 'required|max:100',
                'state' => 'required|max:100',
                'country' => 'required|max:100',
                'zipcode' => 'required|max:20',
                'phone' => 'required|phone|max:20',
                'email' => 'email|max:100',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                $pageTitle = 'Apply for Admission';
                $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
                $errors = $validator->errorList();
                $this->viewSimple('admissions/apply', compact('pageTitle', 'classes', 'errors', 'data'));
                return;
            }

            try {
                $applicationNo = 'APP' . date('Ymd') . strtoupper(substr(uniqid(), -4));

                $this->db->query("INSERT INTO admission_applications (application_no, first_name, last_name, date_of_birth, gender, class_applying_for, father_name, father_phone, father_email, mother_name, mother_phone, mother_email, guardian_name, guardian_phone, guardian_email, address_line1, address_line2, city, state, country, zipcode, phone, email, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW(), NOW())")
                    ->bind(1, $applicationNo)
                    ->bind(2, $data['first_name'])
                    ->bind(3, $data['last_name'])
                    ->bind(4, $data['date_of_birth'])
                    ->bind(5, $data['gender'])
                    ->bind(6, $data['class_applying_for'])
                    ->bind(7, $data['father_name'])
                    ->bind(8, $data['father_phone'])
                    ->bind(9, $data['father_email'] ?: null)
                    ->bind(10, $data['mother_name'] ?: null)
                    ->bind(11, $data['mother_phone'] ?: null)
                    ->bind(12, $data['mother_email'] ?: null)
                    ->bind(13, $data['guardian_name'] ?: null)
                    ->bind(14, $data['guardian_phone'] ?: null)
                    ->bind(15, $data['guardian_email'] ?: null)
                    ->bind(16, $data['address_line1'])
                    ->bind(17, $data['address_line2'] ?: null)
                    ->bind(18, $data['city'])
                    ->bind(19, $data['state'])
                    ->bind(20, $data['country'])
                    ->bind(21, $data['zipcode'])
                    ->bind(22, $data['phone'])
                    ->bind(23, $data['email'] ?: null)
                    ->execute();

                $appId = $this->db->lastInsertId();

                $adminEmail = getSetting('admin_email', SITE_EMAIL);
                $subject = 'New Admission Application - ' . $applicationNo;
                $body = "<h3>New Admission Application</h3>
                        <p><strong>Application No:</strong> {$applicationNo}</p>
                        <p><strong>Student Name:</strong> {$data['first_name']} {$data['last_name']}</p>
                        <p><strong>Phone:</strong> {$data['phone']}</p>
                        <p><a href='" . baseUrl("admissions/detail/{$appId}") . "'>View Application</a></p>";
                sendEmail($adminEmail, $subject, $body);

                Audit::log('apply', 'admissions', $appId, "New admission application {$applicationNo} for {$data['first_name']} {$data['last_name']}");

                $pageTitle = 'Application Submitted';
                $applicationNo = $applicationNo;
                $submitted = true;
                $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
                $this->viewSimple('admissions/apply', compact('pageTitle', 'classes', 'submitted', 'applicationNo'));
                return;
            } catch (Exception $e) {
                $pageTitle = 'Apply for Admission';
                $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
                $errors = ['An error occurred while submitting your application. Please try again.'];
                $this->viewSimple('admissions/apply', compact('pageTitle', 'classes', 'errors', 'data'));
                return;
            }
        }

        $pageTitle = 'Apply for Admission';
        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $this->viewSimple('admissions/apply', compact('pageTitle', 'classes'));
    }

    public function index()
    {
        $this->requireAdmin();
        $pageTitle = 'Admission Applications';

        $conditions = ['1=1'];
        $params = [];

        if ($status = $this->getGet('status')) {
            $conditions[] = 'a.status = ?';
            $params[] = $status;
        }
        if ($search = $this->getGet('search')) {
            $conditions[] = "(a.first_name LIKE ? OR a.last_name LIKE ? OR CONCAT(a.first_name, ' ', a.last_name) LIKE ? OR a.application_no LIKE ?)";
            $term = "%{$search}%";
            $params = array_merge($params, [$term, $term, $term, $term]);
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM admission_applications a WHERE {$where}";
        $query = "SELECT a.*, c.name as class_name FROM admission_applications a LEFT JOIN classes c ON a.class_applying_for = c.id WHERE {$where} ORDER BY a.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $applications = $result['items'];
        $pagination = $result['pagination'];

        $this->adminView('admissions/index', compact('pageTitle', 'applications', 'pagination', 'status', 'search'));
    }

    public function detail($id)
    {
        $this->requireAdmin();
        $pageTitle = 'Application Detail';
        $application = $this->db->query("SELECT a.*, c.name as class_name FROM admission_applications a LEFT JOIN classes c ON a.class_applying_for = c.id WHERE a.id = ?")
            ->bind(1, $id)->single();
        if (!$application) {
            showError('Application not found');
            redirect('admissions');
        }
        $this->adminView('admissions/view', compact('pageTitle', 'application'));
    }

    public function approve($id)
    {
        $this->requireAdmin();
        if (!$this->validateCSRF()) return;

        $application = $this->db->query("SELECT * FROM admission_applications WHERE id = ? AND status = 'pending'")
            ->bind(1, $id)->single();
        if (!$application) {
            showError('Application not found or already processed');
            redirect('admissions');
        }

        $this->db->beginTransaction();
        try {
            $this->db->query("UPDATE admission_applications SET status = 'approved', reviewed_by = ?, reviewed_at = NOW(), updated_at = NOW() WHERE id = ?")
                ->bind(1, Session::userId())
                ->bind(2, $id)
                ->execute();

            $academicYear = getCurrentAcademicYear();
            $year = $academicYear ? date('Y', strtotime($academicYear->start_date)) : date('Y');
            $studentId = generateStudentId($year, $application->class_applying_for);

            $password = DEFAULT_PASSWORD;
            $hashedPassword = Security::hashPassword($password);

            $fullName = $application->first_name . ' ' . $application->last_name;

            $this->db->query("INSERT INTO users (username, email, password, role_id, full_name, phone, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $studentId)
                ->bind(2, $application->email ?: null)
                ->bind(3, $hashedPassword)
                ->bind(4, ROLE_STUDENT)
                ->bind(5, $fullName)
                ->bind(6, $application->phone)
                ->execute();
            $userId = $this->db->lastInsertId();

            $this->db->query("INSERT INTO students (student_id, user_id, first_name, last_name, email, phone, date_of_birth, gender, class_id, admission_date, address_line1, address_line2, city, state, country, zipcode, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $studentId)
                ->bind(2, $userId)
                ->bind(3, $application->first_name)
                ->bind(4, $application->last_name)
                ->bind(5, $application->email ?: null)
                ->bind(6, $application->phone)
                ->bind(7, $application->date_of_birth)
                ->bind(8, $application->gender)
                ->bind(9, $application->class_applying_for)
                ->bind(10, date('Y-m-d'))
                ->bind(11, $application->address_line1)
                ->bind(12, $application->address_line2 ?: null)
                ->bind(13, $application->city)
                ->bind(14, $application->state)
                ->bind(15, $application->country)
                ->bind(16, $application->zipcode)
                ->execute();
            $studentDbId = $this->db->lastInsertId();

            $parentUsername = 'PAR_' . $studentId;
            $parentPassword = Security::hashPassword(DEFAULT_PASSWORD);

            $this->db->query("INSERT INTO users (username, email, password, role_id, full_name, phone, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $parentUsername)
                ->bind(2, $application->father_email ?: null)
                ->bind(3, $parentPassword)
                ->bind(4, ROLE_PARENT)
                ->bind(5, $application->father_name)
                ->bind(6, $application->father_phone)
                ->execute();
            $parentUserId = $this->db->lastInsertId();

            $this->db->query("INSERT INTO parents (user_id, father_name, father_phone, father_email, mother_name, mother_phone, mother_email, guardian_name, guardian_phone, guardian_email, address_line1, address_line2, city, state, country, zipcode, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                ->bind(1, $parentUserId)
                ->bind(2, $application->father_name)
                ->bind(3, $application->father_phone)
                ->bind(4, $application->father_email ?: null)
                ->bind(5, $application->mother_name ?: null)
                ->bind(6, $application->mother_phone ?: null)
                ->bind(7, $application->mother_email ?: null)
                ->bind(8, $application->guardian_name ?: null)
                ->bind(9, $application->guardian_phone ?: null)
                ->bind(10, $application->guardian_email ?: null)
                ->bind(11, $application->address_line1)
                ->bind(12, $application->address_line2 ?: null)
                ->bind(13, $application->city)
                ->bind(14, $application->state)
                ->bind(15, $application->country)
                ->bind(16, $application->zipcode)
                ->execute();
            $parentId = $this->db->lastInsertId();

            $this->db->query("INSERT INTO student_parents (student_id, parent_id, relationship, is_primary, created_at) VALUES (?, ?, 'father', 1, NOW())")
                ->bind(1, $studentDbId)
                ->bind(2, $parentId)
                ->execute();

            Audit::log('approve', 'admissions', $id, "Approved application {$application->application_no}, created student {$studentId}");

            $this->db->commit();

            $subject = 'Admission Approved - ' . SITE_NAME;
            $body = "<h3>Congratulations!</h3>
                    <p>Your admission application ({$application->application_no}) has been approved.</p>
                    <p><strong>Student ID:</strong> {$studentId}</p>
                    <p><strong>Username:</strong> {$studentId}</p>
                    <p><strong>Password:</strong> {$password}</p>
                    <p>Please login to the portal to complete your profile.</p>";
            sendEmail($application->email ?: SITE_EMAIL, $subject, $body);

            showSuccess("Application approved. Student {$studentId} created successfully.");
            redirect('admissions');
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to approve application: ' . $e->getMessage());
            redirect('admissions/detail/' . $id);
        }
    }

    public function reject($id)
    {
        $this->requireAdmin();
        if (!$this->validateCSRF()) return;

        $application = $this->db->query("SELECT * FROM admission_applications WHERE id = ? AND status = 'pending'")
            ->bind(1, $id)->single();
        if (!$application) {
            showError('Application not found or already processed');
            redirect('admissions');
        }

        $remarks = $this->getPost('remarks', '');

        $this->db->query("UPDATE admission_applications SET status = 'rejected', remarks = ?, reviewed_by = ?, reviewed_at = NOW(), updated_at = NOW() WHERE id = ?")
            ->bind(1, $remarks ?: null)
            ->bind(2, Session::userId())
            ->bind(3, $id)
            ->execute();

        Audit::log('reject', 'admissions', $id, "Rejected application {$application->application_no} for {$application->first_name} {$application->last_name}");

        showSuccess('Application rejected successfully');
        redirect('admissions');
    }

    public function pending()
    {
        $this->requireAdmin();
        $pageTitle = 'Pending Applications';
        $applications = $this->db->query("SELECT a.*, c.name as class_name FROM admission_applications a LEFT JOIN classes c ON a.class_applying_for = c.id WHERE a.status = 'pending' ORDER BY a.created_at DESC")->resultSet();
        $pagination = null;
        $status = 'pending';
        $this->adminView('admissions/index', compact('pageTitle', 'applications', 'pagination', 'status'));
    }
}
