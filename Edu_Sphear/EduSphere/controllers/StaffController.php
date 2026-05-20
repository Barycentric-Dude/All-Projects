<?php
require_once __DIR__ . '/BaseController.php';

class StaffController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $pageTitle = 'Manage Staff';
        $departments = $this->db->query("SELECT DISTINCT department FROM staff WHERE deleted_at IS NULL AND department IS NOT NULL ORDER BY department")->resultSet();

        $conditions = ['s.deleted_at IS NULL'];
        $params = [];

        if ($search = $this->getGet('search')) {
            $conditions[] = "(s.first_name LIKE ? OR s.last_name LIKE ? OR CONCAT(s.first_name, ' ', s.last_name) LIKE ? OR s.staff_id LIKE ? OR s.department LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        if ($department = $this->getGet('department')) {
            $conditions[] = 's.department = ?';
            $params[] = $department;
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM staff s WHERE {$where}";
        $query = "SELECT s.*, u.username FROM staff s LEFT JOIN users u ON s.user_id = u.id WHERE {$where} ORDER BY s.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $staff = $result['items'];
        $pagination = $result['pagination'];

        $this->adminView('staff/index', compact('pageTitle', 'staff', 'pagination', 'departments', 'search', 'department'));
    }

    public function add()
    {
        $pageTitle = 'Add Staff';
        $this->adminView('staff/form', compact('pageTitle'));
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
            'department' => 'required|max:100',
            'designation' => 'required|max:100',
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
            $staffId = $this->generateEmployeeId();

            $hashedPassword = Security::hashPassword(DEFAULT_PASSWORD);

            $this->db->query("INSERT INTO users (username, email, password, role_id, full_name, phone, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $staffId)
                ->bind(2, $data['email'] ?: null)
                ->bind(3, $hashedPassword)
                ->bind(4, ROLE_STAFF)
                ->bind(5, $data['first_name'] . ' ' . $data['last_name'])
                ->bind(6, $data['phone'])
                ->execute();
            $userId = $this->db->lastInsertId();

            $this->db->query("INSERT INTO staff (staff_id, user_id, first_name, last_name, email, phone, department, designation, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())")
                ->bind(1, $staffId)
                ->bind(2, $userId)
                ->bind(3, $data['first_name'])
                ->bind(4, $data['last_name'])
                ->bind(5, $data['email'] ?: null)
                ->bind(6, $data['phone'])
                ->bind(7, $data['department'])
                ->bind(8, $data['designation'])
                ->execute();
            $staffDbId = $this->db->lastInsertId();

            Audit::log('create', 'staff', $staffDbId, "Created staff {$staffId} ({$data['first_name']} {$data['last_name']})");

            $this->db->commit();

            showSuccess("Staff {$staffId} created successfully. Default password: " . DEFAULT_PASSWORD);
            redirect('staff');
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to create staff: ' . $e->getMessage());
            $this->add();
        }
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Staff';
        $staff = $this->db->query("SELECT * FROM staff WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$staff) {
            showError('Staff not found');
            redirect('staff');
        }
        $this->adminView('staff/form', compact('pageTitle', 'staff'));
    }

    public function update($id)
    {
        if (!$this->validateCSRF()) return;
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }

        $staff = $this->db->query("SELECT * FROM staff WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$staff) {
            showError('Staff not found');
            redirect('staff');
        }

        $validator = new Validator();
        $rules = [
            'first_name' => 'required|alpha|min:2|max:50',
            'last_name' => 'required|alpha|min:2|max:50',
            'email' => 'email|max:100',
            'phone' => 'required|phone|max:20',
            'department' => 'required|max:100',
            'designation' => 'required|max:100',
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
            $this->db->query("UPDATE staff SET first_name = ?, last_name = ?, email = ?, phone = ?, department = ?, designation = ?, updated_at = NOW() WHERE id = ?")
                ->bind(1, $data['first_name'])
                ->bind(2, $data['last_name'])
                ->bind(3, $data['email'] ?: null)
                ->bind(4, $data['phone'])
                ->bind(5, $data['department'])
                ->bind(6, $data['designation'])
                ->bind(7, $id)
                ->execute();

            if ($staff->user_id) {
                $this->db->query("UPDATE users SET full_name = ?, email = ?, phone = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['first_name'] . ' ' . $data['last_name'])
                    ->bind(2, $data['email'] ?: null)
                    ->bind(3, $data['phone'])
                    ->bind(4, $staff->user_id)
                    ->execute();
            }

            Audit::log('update', 'staff', $id, "Updated staff {$staff->staff_id} ({$data['first_name']} {$data['last_name']})");

            $this->db->commit();

            showSuccess('Staff updated successfully');
            redirect('staff');
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to update staff: ' . $e->getMessage());
            $this->edit($id);
        }
    }

    public function delete($id)
    {
        if (!$this->validateCSRF()) return;

        $staff = $this->db->query("SELECT * FROM staff WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();
        if (!$staff) {
            $this->jsonError('Staff not found');
            return;
        }

        $this->db->beginTransaction();
        try {
            $this->db->query("UPDATE staff SET status = 'inactive', deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();

            if ($staff->user_id) {
                $this->db->query("UPDATE users SET status = 'inactive' WHERE id = ?")
                    ->bind(1, $staff->user_id)->execute();
            }

            Audit::log('delete', 'staff', $id, "Soft deleted staff {$staff->staff_id} ({$staff->first_name} {$staff->last_name})");

            $this->db->commit();

            if (isAjaxRequest()) {
                $this->jsonSuccess(null, 'Staff deleted successfully');
            }
            showSuccess('Staff deleted successfully');
            redirect('staff');
        } catch (Exception $e) {
            $this->db->rollback();
            $msg = 'Failed to delete staff: ' . $e->getMessage();
            if (isAjaxRequest()) {
                $this->jsonError($msg);
            }
            showError($msg);
            redirect('staff');
        }
    }

    private function generateEmployeeId()
    {
        $year = date('Y');
        $result = $this->db->query("SELECT COUNT(*) as count FROM staff WHERE YEAR(created_at) = ?")->bind(1, $year)->single();
        return 'STF' . $year . str_pad($result->count + 1, 4, '0', STR_PAD_LEFT);
    }
}
