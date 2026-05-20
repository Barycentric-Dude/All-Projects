<?php
class StaffController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['super_admin', 'secretary', 'chairman']);
    }

    public function index() {
        $societyId = Auth::societyId();
        $staff = $this->db->fetchAll("SELECT * FROM staff WHERE society_id = :sid", ['sid' => $societyId]);
        $this->render('staff.index', ['staff' => $staff]);
    }

    public function create() { $this->render('staff.form', ['staff' => null]); }

    public function store() {
        $societyId = Auth::societyId();
        $this->db->insert('staff', [
            'society_id' => $societyId,
            'staff_name' => $this->getPost('staff_name'),
            'staff_type' => $this->getPost('staff_type'),
            'mobile' => $this->getPost('mobile'),
            'email' => $this->getPost('email'),
            'address' => $this->getPost('address'),
            'aadhaar_no' => $this->getPost('aadhaar_no'),
            'joining_date' => $this->getPost('joining_date'),
            'basic_salary' => $this->getPost('basic_salary', 0),
        ]);
        $this->setFlash('success', 'Staff added');
        $this->redirect('staff');
    }

    public function edit($id) { $staff = $this->db->fetch("SELECT * FROM staff WHERE id = :id", ['id' => $id]); $this->render('staff.form', ['staff' => $staff]); }

    public function update($id) {
        $this->db->update('staff', [
            'staff_name' => $this->getPost('staff_name'),
            'staff_type' => $this->getPost('staff_type'),
            'mobile' => $this->getPost('mobile'),
            'email' => $this->getPost('email'),
            'address' => $this->getPost('address'),
            'aadhaar_no' => $this->getPost('aadhaar_no'),
            'joining_date' => $this->getPost('joining_date'),
            'basic_salary' => $this->getPost('basic_salary', 0),
        ], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Staff updated');
        $this->redirect('staff');
    }

    public function delete($id) { $this->db->delete('staff', 'id = :id', ['id' => $id]); $this->setFlash('success', 'Staff deleted'); $this->redirect('staff'); }

    public function payroll() {
        $societyId = Auth::societyId();
        $payroll = $this->db->fetchAll(
            "SELECT p.*, s.staff_name, s.staff_type FROM payroll p JOIN staff s ON p.staff_id = s.id WHERE p.society_id = :sid ORDER BY p.created_at DESC LIMIT 100",
            ['sid' => $societyId]
        );
        $staff = $this->db->fetchAll("SELECT * FROM staff WHERE society_id = :sid AND is_active = 1", ['sid' => $societyId]);
        $this->render('staff.payroll', ['payroll' => $payroll, 'staff' => $staff]);
    }

    public function storePayroll() {
        $societyId = Auth::societyId();
        $staffId = $this->getPost('staff_id');
        $salary = $this->getPost('basic_salary', 0);
        $allowances = $this->getPost('allowances', 0);
        $deductions = $this->getPost('deductions', 0);
        $net = $salary + $allowances - $deductions;

        $this->db->insert('payroll', [
            'society_id' => $societyId,
            'staff_id' => $staffId,
            'salary_month' => $this->getPost('salary_month') . '-01',
            'basic_salary' => $salary,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'net_salary' => $net,
            'payment_status' => 'pending',
            'created_by' => Auth::userId(),
        ]);
        $this->setFlash('success', 'Payroll entry created');
        $this->redirect('staff/payroll');
    }

    public function attendance() {
        $societyId = Auth::societyId();
        $staff = $this->db->fetchAll("SELECT * FROM staff WHERE society_id = :sid AND is_active = 1", ['sid' => $societyId]);
        $records = $this->db->fetchAll("SELECT sa.*, s.staff_name FROM staff_attendance sa JOIN staff s ON sa.staff_id = s.id WHERE s.society_id = :sid ORDER BY sa.attendance_date DESC LIMIT 100", ['sid' => $societyId]);
        $this->render('staff.attendance', ['staff' => $staff, 'records' => $records]);
    }

    public function storeAttendance() {
        $staffId = $this->getPost('staff_id');
        $date = $this->getPost('attendance_date');
        $existing = $this->db->fetch("SELECT id FROM staff_attendance WHERE staff_id = :sid AND attendance_date = :d", ['sid' => $staffId, 'd' => $date]);
        if ($existing) {
            $this->db->update('staff_attendance', ['status' => $this->getPost('status')], 'id = :id', ['id' => $existing['id']]);
        } else {
            $this->db->insert('staff_attendance', ['staff_id' => $staffId, 'attendance_date' => $date, 'status' => $this->getPost('status')]);
        }
        $this->setFlash('success', 'Attendance marked');
        $this->redirect('staff/attendance');
    }
}
