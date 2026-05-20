<?php
require_once __DIR__ . '/BaseController.php';

class FeesController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $pageTitle = 'Fees Dashboard';

        $today = date('Y-m-d');
        $currentYear = date('Y');
        $currentMonth = date('m');

        $totalCollectedToday = $this->db->query("SELECT COALESCE(SUM(amount), 0) as total FROM fee_payments WHERE DATE(created_at) = ? AND status = 'completed'")
            ->bind(1, $today)->single()->total;

        $totalCollectedMonth = $this->db->query("SELECT COALESCE(SUM(amount), 0) as total FROM fee_payments WHERE MONTH(created_at) = ? AND YEAR(created_at) = ? AND status = 'completed'")
            ->bind(1, $currentMonth)->bind(2, $currentYear)->single()->total;

        $totalCollectedYear = $this->db->query("SELECT COALESCE(SUM(amount), 0) as total FROM fee_payments WHERE YEAR(created_at) = ? AND status = 'completed'")
            ->bind(1, $currentYear)->single()->total;

        $outstandingAmount = $this->db->query("SELECT COALESCE(SUM(due_amount), 0) as total FROM fee_invoices WHERE status IN ('unpaid','partial')")->single()->total;

        $paidStudents = $this->db->query("SELECT COUNT(DISTINCT student_id) as count FROM fee_invoices WHERE status = 'paid'")->single()->count;

        $defaulters = $this->db->query("SELECT COUNT(DISTINCT student_id) as count FROM fee_invoices WHERE status IN ('unpaid','partial') AND due_date < ?")
            ->bind(1, $today)->single()->count;

        $recentPayments = $this->db->query("SELECT fp.*, s.first_name, s.last_name, s.student_id, u.username FROM fee_payments fp LEFT JOIN students s ON fp.student_id = s.id LEFT JOIN users u ON s.user_id = u.id WHERE fp.status = 'completed' ORDER BY fp.created_at DESC LIMIT 10")->resultSet();

        $this->adminView('fees/index', compact('pageTitle', 'totalCollectedToday', 'totalCollectedMonth', 'totalCollectedYear', 'outstandingAmount', 'paidStudents', 'defaulters', 'recentPayments'));
    }

    public function structure()
    {
        $pageTitle = 'Fee Structure';

        $academicYearId = $this->getGet('academic_year_id');
        $classId = $this->getGet('class_id');

        $conditions = ['fs.deleted_at IS NULL'];
        $params = [];

        if ($academicYearId) {
            $conditions[] = 'fs.academic_year_id = ?';
            $params[] = $academicYearId;
        }
        if ($classId) {
            $conditions[] = 'fs.class_id = ?';
            $params[] = $classId;
        }

        $where = implode(' AND ', $conditions);

        $structures = $this->db->query("SELECT fs.*, c.name as class_name, ay.name as academic_year_name, fc.name as category_name FROM fee_structures fs LEFT JOIN classes c ON fs.class_id = c.id LEFT JOIN academic_years ay ON fs.academic_year_id = ay.id LEFT JOIN fee_categories fc ON fs.fee_category_id = fc.id WHERE {$where} ORDER BY c.name, fc.name")
            ->resultSet();

        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $academicYears = getAcademicYears();

        $this->adminView('fees/structure', compact('pageTitle', 'structures', 'classes', 'academicYears', 'academicYearId', 'classId'));
    }

    public function structureCreate()
    {
        $pageTitle = 'Add Fee Structure';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'academic_year_id' => 'required|integer',
                'class_id' => 'required|integer',
                'fee_category_id' => 'required|integer',
                'amount' => 'required|numeric|min:1',
                'due_date' => 'required|date',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $this->adminView('fees/structure_form', compact('pageTitle'));
                return;
            }

            $this->db->beginTransaction();
            try {
                $this->db->query("INSERT INTO fee_structures (academic_year_id, class_id, fee_category_id, amount, is_installment, installment_count, due_date, description, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())")
                    ->bind(1, $data['academic_year_id'])
                    ->bind(2, $data['class_id'])
                    ->bind(3, $data['fee_category_id'])
                    ->bind(4, $data['amount'])
                    ->bind(5, $data['is_installment'] ?? 0)
                    ->bind(6, $data['installment_count'] ?? null)
                    ->bind(7, $data['due_date'])
                    ->bind(8, $data['description'] ?? null)
                    ->execute();

                $id = $this->db->lastInsertId();
                Audit::log('create', 'fee_structures', $id, 'Created fee structure');
                $this->db->commit();

                showSuccess('Fee structure created successfully');
                redirect('fees/structure');
            } catch (Exception $e) {
                $this->db->rollback();
                showError('Failed to create fee structure: ' . $e->getMessage());
                $this->adminView('fees/structure_form', compact('pageTitle'));
            }
            return;
        }

        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $academicYears = getAcademicYears();
        $categories = $this->db->query("SELECT id, name FROM fee_categories ORDER BY name")->resultSet();
        $this->adminView('fees/structure_form', compact('pageTitle', 'classes', 'academicYears', 'categories'));
    }

    public function structureEdit($id)
    {
        $pageTitle = 'Edit Fee Structure';
        $structure = $this->db->query("SELECT * FROM fee_structures WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$structure) {
            showError('Fee structure not found');
            redirect('fees/structure');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'academic_year_id' => 'required|integer',
                'class_id' => 'required|integer',
                'fee_category_id' => 'required|integer',
                'amount' => 'required|numeric|min:1',
                'due_date' => 'required|date',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                setOld($data);
                showError('Please fix the errors below.');
                $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
                $academicYears = getAcademicYears();
                $categories = $this->db->query("SELECT id, name FROM fee_categories ORDER BY name")->resultSet();
                $this->adminView('fees/structure_form', compact('pageTitle', 'structure', 'classes', 'academicYears', 'categories'));
                return;
            }

            $this->db->beginTransaction();
            try {
                $this->db->query("UPDATE fee_structures SET academic_year_id = ?, class_id = ?, fee_category_id = ?, amount = ?, is_installment = ?, installment_count = ?, due_date = ?, description = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $data['academic_year_id'])
                    ->bind(2, $data['class_id'])
                    ->bind(3, $data['fee_category_id'])
                    ->bind(4, $data['amount'])
                    ->bind(5, $data['is_installment'] ?? 0)
                    ->bind(6, $data['installment_count'] ?? null)
                    ->bind(7, $data['due_date'])
                    ->bind(8, $data['description'] ?? null)
                    ->bind(9, $id)
                    ->execute();

                Audit::log('update', 'fee_structures', $id, 'Updated fee structure');
                $this->db->commit();

                showSuccess('Fee structure updated successfully');
                redirect('fees/structure');
            } catch (Exception $e) {
                $this->db->rollback();
                showError('Failed to update fee structure: ' . $e->getMessage());
            }
            return;
        }

        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $academicYears = getAcademicYears();
        $categories = $this->db->query("SELECT id, name FROM fee_categories ORDER BY name")->resultSet();
        $this->adminView('fees/structure_form', compact('pageTitle', 'structure', 'classes', 'academicYears', 'categories'));
    }

    public function structureDelete($id)
    {
        if (!$this->validateCSRF()) return;

        $structure = $this->db->query("SELECT * FROM fee_structures WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$structure) {
            $this->jsonError('Fee structure not found');
            return;
        }

        $this->db->query("UPDATE fee_structures SET deleted_at = NOW() WHERE id = ?")
            ->bind(1, $id)->execute();

        Audit::log('delete', 'fee_structures', $id, 'Deleted fee structure');

        if (isAjaxRequest()) {
            $this->jsonSuccess(null, 'Fee structure deleted successfully');
        }
        showSuccess('Fee structure deleted successfully');
        redirect('fees/structure');
    }

    public function assignments()
    {
        $pageTitle = 'Fee Assignments';
        $classId = $this->getGet('class_id');

        $conditions = ['s.deleted_at IS NULL', 's.status = ?'];
        $params = ['active'];

        if ($classId) {
            $conditions[] = 's.class_id = ?';
            $params[] = $classId;
        }

        $where = implode(' AND ', $conditions);

        $students = $this->db->query("SELECT s.id, s.student_id, s.first_name, s.last_name, s.roll_number, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE {$where} ORDER BY c.name, s.first_name")
            ->resultSet();

        $feeSummary = [];
        foreach ($students as $student) {
            $summary = $this->db->query("SELECT COALESCE(SUM(total_amount), 0) as total_assigned, COALESCE(SUM(paid_amount), 0) as total_paid, COALESCE(SUM(due_amount), 0) as total_due FROM fee_invoices WHERE student_id = ?")
                ->bind(1, $student->id)->single();
            $feeSummary[$student->id] = $summary;
        }

        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $this->adminView('fees/assignments', compact('pageTitle', 'students', 'feeSummary', 'classes', 'classId'));
    }

    public function assign($studentId)
    {
        $pageTitle = 'Assign Fees';
        $student = $this->db->query("SELECT s.*, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE s.id = ? AND s.deleted_at IS NULL")
            ->bind(1, $studentId)->single();

        if (!$student) {
            showError('Student not found');
            redirect('fees/assignments');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCSRF()) return;

            $feeStructureIds = $this->getPost('fee_structure_ids', []);
            if (empty($feeStructureIds)) {
                showError('Please select at least one fee structure');
                redirect('fees/assign/' . $studentId);
                return;
            }

            $this->db->beginTransaction();
            try {
                foreach ($feeStructureIds as $fsId) {
                    $existing = $this->db->query("SELECT fi.id FROM fee_invoices fi JOIN fee_structures fs ON fi.fee_structure_id = fs.id WHERE fi.student_id = ? AND fi.fee_structure_id = ? AND fi.deleted_at IS NULL")
                        ->bind(1, $studentId)->bind(2, $fsId)->single();

                    if ($existing) continue;

                    $structure = $this->db->query("SELECT * FROM fee_structures WHERE id = ? AND deleted_at IS NULL")
                        ->bind(1, $fsId)->single();

                    if (!$structure) continue;

                    $this->db->query("INSERT INTO fee_invoices (student_id, fee_structure_id, academic_year_id, class_id, total_amount, paid_amount, due_amount, due_date, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 0, ?, ?, 'unpaid', NOW(), NOW())")
                        ->bind(1, $studentId)
                        ->bind(2, $fsId)
                        ->bind(3, $structure->academic_year_id)
                        ->bind(4, $structure->class_id)
                        ->bind(5, $structure->amount)
                        ->bind(6, $structure->amount)
                        ->bind(7, $structure->due_date)
                        ->execute();
                }

                Audit::log('assign_fees', 'fee_invoices', $studentId, "Assigned fees to student {$student->student_id}");
                $this->db->commit();

                showSuccess('Fees assigned successfully');
                redirect('fees/student-ledger/' . $studentId);
            } catch (Exception $e) {
                $this->db->rollback();
                showError('Failed to assign fees: ' . $e->getMessage());
            }
            return;
        }

        $existingIds = $this->db->query("SELECT fee_structure_id FROM fee_invoices WHERE student_id = ? AND deleted_at IS NULL")
            ->bind(1, $studentId)->resultSet();
        $existingIds = array_map(function ($r) { return $r->fee_structure_id; }, $existingIds);

        $structures = $this->db->query("SELECT fs.*, fc.name as category_name FROM fee_structures fs LEFT JOIN fee_categories fc ON fs.fee_category_id = fc.id WHERE fs.class_id = ? AND fs.deleted_at IS NULL ORDER BY fc.name")
            ->bind(1, $student->class_id)->resultSet();

        $this->adminView('fees/assign_form', compact('pageTitle', 'student', 'structures', 'existingIds'));
    }

    public function collections()
    {
        $pageTitle = 'Fee Collections';
        $studentId = $this->getGet('student_id');

        $student = null;
        $invoices = [];
        $totalDue = 0;
        $totalPaid = 0;
        $outstanding = 0;

        if ($studentId) {
            $student = $this->db->query("SELECT s.*, c.name as class_name, d.name as division_name FROM students s LEFT JOIN classes c ON s.class_id = c.id LEFT JOIN divisions d ON s.division_id = d.id WHERE s.id = ? AND s.deleted_at IS NULL")
                ->bind(1, $studentId)->single();

            if ($student) {
                $invoices = $this->db->query("SELECT fi.*, fc.name as category_name FROM fee_invoices fi LEFT JOIN fee_structures fs ON fi.fee_structure_id = fs.id LEFT JOIN fee_categories fc ON fs.fee_category_id = fc.id WHERE fi.student_id = ? AND fi.deleted_at IS NULL ORDER BY fi.due_date")
                    ->bind(1, $studentId)->resultSet();

                $summary = $this->db->query("SELECT COALESCE(SUM(total_amount), 0) as total_due, COALESCE(SUM(paid_amount), 0) as total_paid, COALESCE(SUM(due_amount), 0) as outstanding FROM fee_invoices WHERE student_id = ? AND deleted_at IS NULL")
                    ->bind(1, $studentId)->single();

                $totalDue = $summary->total_due;
                $totalPaid = $summary->total_paid;
                $outstanding = $summary->outstanding;
            }
        }

        $paymentMethods = ['cash' => 'Cash', 'card' => 'Card', 'cheque' => 'Cheque', 'online' => 'Online Transfer', 'upi' => 'UPI'];
        $this->adminView('fees/collections', compact('pageTitle', 'student', 'invoices', 'totalDue', 'totalPaid', 'outstanding', 'paymentMethods', 'studentId'));
    }

    public function collect()
    {
        if (!$this->validateCSRF()) return;
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }

        $validator = new Validator();
        $rules = [
            'student_id' => 'required|integer',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,card,cheque,online,upi',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            $this->jsonValidationError($validator->getErrors());
            return;
        }

        $student = $this->db->query("SELECT * FROM students WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $data['student_id'])->single();

        if (!$student) {
            $this->jsonError('Student not found');
            return;
        }

        $this->db->beginTransaction();
        try {
            $count = $this->db->query("SELECT COUNT(*) as count FROM fee_payments WHERE DATE(created_at) = CURDATE()")->single()->count;
            $receiptNo = 'RCP-' . date('Ymd') . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $this->db->query("INSERT INTO fee_payments (student_id, receipt_no, amount, payment_method, transaction_id, reference_number, notes, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'completed', NOW(), NOW())")
                ->bind(1, $data['student_id'])
                ->bind(2, $receiptNo)
                ->bind(3, $data['amount'])
                ->bind(4, $data['payment_method'])
                ->bind(5, $data['transaction_id'] ?? null)
                ->bind(6, $data['reference_number'] ?? null)
                ->bind(7, $data['notes'] ?? null)
                ->execute();

            $paymentId = $this->db->lastInsertId();

            $remaining = $data['amount'];
            $invoices = $this->db->query("SELECT * FROM fee_invoices WHERE student_id = ? AND deleted_at IS NULL AND status IN ('unpaid','partial') ORDER BY due_date ASC")
                ->bind(1, $data['student_id'])->resultSet();

            foreach ($invoices as $invoice) {
                if ($remaining <= 0) break;

                $dueOnInvoice = $invoice->due_amount;
                $payNow = min($remaining, $dueOnInvoice);
                $newPaid = $invoice->paid_amount + $payNow;
                $newDue = $invoice->due_amount - $payNow;
                $newStatus = ($newDue <= 0) ? 'paid' : 'partial';

                $this->db->query("UPDATE fee_invoices SET paid_amount = ?, due_amount = ?, status = ?, updated_at = NOW() WHERE id = ?")
                    ->bind(1, $newPaid)
                    ->bind(2, $newDue)
                    ->bind(3, $newStatus)
                    ->bind(4, $invoice->id)
                    ->execute();

                $this->db->query("INSERT INTO fee_payment_items (payment_id, invoice_id, amount) VALUES (?, ?, ?)")
                    ->bind(1, $paymentId)
                    ->bind(2, $invoice->id)
                    ->bind(3, $payNow)
                    ->execute();

                $remaining -= $payNow;
            }

            Audit::log('payment', 'fee_payments', $paymentId, "Received payment {$receiptNo} of " . formatMoney($data['amount'], false) . " from student {$student->student_id}");

            $this->db->commit();

            $this->jsonSuccess(['payment_id' => $paymentId, 'receipt_no' => $receiptNo], 'Payment recorded successfully');
        } catch (Exception $e) {
            $this->db->rollback();
            $this->jsonError('Failed to record payment: ' . $e->getMessage());
        }
    }

    public function receipt($paymentId)
    {
        $pageTitle = 'Payment Receipt';
        $payment = $this->db->query("SELECT fp.*, s.student_id, s.first_name, s.last_name, s.class_id, s.address_line1, s.city, s.state, c.name as class_name FROM fee_payments fp LEFT JOIN students s ON fp.student_id = s.id LEFT JOIN classes c ON s.class_id = c.id WHERE fp.id = ?")
            ->bind(1, $paymentId)->single();

        if (!$payment) {
            showError('Payment not found');
            redirect('fees/collections');
        }

        $items = $this->db->query("SELECT fpi.*, fc.name as category_name FROM fee_payment_items fpi LEFT JOIN fee_invoices fi ON fpi.invoice_id = fi.id LEFT JOIN fee_structures fs ON fi.fee_structure_id = fs.id LEFT JOIN fee_categories fc ON fs.fee_category_id = fc.id WHERE fpi.payment_id = ?")
            ->bind(1, $paymentId)->resultSet();

        $settings = $this->loadSettings();
        $this->adminView('fees/receipt', compact('pageTitle', 'payment', 'items', 'settings'));
    }

    public function studentLedger($studentId)
    {
        $pageTitle = 'Student Fee Ledger';
        $student = $this->db->query("SELECT s.*, c.name as class_name, d.name as division_name FROM students s LEFT JOIN classes c ON s.class_id = c.id LEFT JOIN divisions d ON s.division_id = d.id WHERE s.id = ? AND s.deleted_at IS NULL")
            ->bind(1, $studentId)->single();

        if (!$student) {
            showError('Student not found');
            redirect('fees/assignments');
        }

        $invoices = $this->db->query("SELECT fi.*, fc.name as category_name FROM fee_invoices fi LEFT JOIN fee_structures fs ON fi.fee_structure_id = fs.id LEFT JOIN fee_categories fc ON fs.fee_category_id = fc.id WHERE fi.student_id = ? AND fi.deleted_at IS NULL ORDER BY fi.due_date")
            ->bind(1, $studentId)->resultSet();

        $payments = $this->db->query("SELECT * FROM fee_payments WHERE student_id = ? AND status = 'completed' ORDER BY created_at DESC")
            ->bind(1, $studentId)->resultSet();

        $summary = $this->db->query("SELECT COALESCE(SUM(total_amount), 0) as total_assigned, COALESCE(SUM(paid_amount), 0) as total_paid, COALESCE(SUM(due_amount), 0) as total_due FROM fee_invoices WHERE student_id = ? AND deleted_at IS NULL")
            ->bind(1, $studentId)->single();

        $this->adminView('fees/student_ledger', compact('pageTitle', 'student', 'invoices', 'payments', 'summary'));
    }

    public function outstanding()
    {
        $pageTitle = 'Outstanding Fees';
        $classId = $this->getGet('class_id');
        $divisionId = $this->getGet('division_id');
        $dateFrom = $this->getGet('date_from');
        $dateTo = $this->getGet('date_to');

        $conditions = ['fi.deleted_at IS NULL', 'fi.status IN (?, ?)'];
        $params = ['unpaid', 'partial'];

        if ($classId) {
            $conditions[] = 's.class_id = ?';
            $params[] = $classId;
        }
        if ($divisionId) {
            $conditions[] = 's.division_id = ?';
            $params[] = $divisionId;
        }
        if ($dateFrom) {
            $conditions[] = 'fi.due_date >= ?';
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $conditions[] = 'fi.due_date <= ?';
            $params[] = $dateTo;
        }

        $where = implode(' AND ', $conditions);

        $outstanding = $this->db->query("SELECT fi.*, s.student_id as student_code, s.first_name, s.last_name, s.phone, c.name as class_name, d.name as division_name FROM fee_invoices fi LEFT JOIN students s ON fi.student_id = s.id LEFT JOIN classes c ON s.class_id = c.id LEFT JOIN divisions d ON s.division_id = d.id WHERE {$where} ORDER BY fi.due_date ASC")
            ->resultSet();

        $totalDue = 0;
        $totalPaid = 0;
        $totalOutstanding = 0;
        foreach ($outstanding as $o) {
            $totalDue += $o->total_amount;
            $totalPaid += $o->paid_amount;
            $totalOutstanding += $o->due_amount;
        }

        $classes = $this->db->query("SELECT id, name FROM classes ORDER BY name")->resultSet();
        $divisions = $this->db->query("SELECT id, name FROM divisions ORDER BY name")->resultSet();
        $this->adminView('fees/outstanding', compact('pageTitle', 'outstanding', 'classes', 'divisions', 'classId', 'divisionId', 'dateFrom', 'dateTo', 'totalDue', 'totalPaid', 'totalOutstanding'));
    }

    public function discounts()
    {
        $pageTitle = 'Fee Discounts';
        $discounts = $this->db->query("SELECT * FROM fee_discounts WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $this->adminView('fees/discounts', compact('pageTitle', 'discounts'));
    }

    public function discountCreate()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCSRF()) return;

            $validator = new Validator();
            $rules = [
                'name' => 'required|max:100',
                'type' => 'required|in:percentage,fixed',
                'value' => 'required|numeric|min:0',
            ];

            $data = $this->getPost();
            if (!$validator->validate($data, $rules)) {
                $this->jsonValidationError($validator->getErrors());
                return;
            }

            $this->db->beginTransaction();
            try {
                $this->db->query("INSERT INTO fee_discounts (name, type, value, status, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())")
                    ->bind(1, $data['name'])
                    ->bind(2, $data['type'])
                    ->bind(3, $data['value'])
                    ->bind(4, $data['status'] ?? 'active')
                    ->execute();

                $id = $this->db->lastInsertId();
                Audit::log('create', 'fee_discounts', $id, "Created discount '{$data['name']}'");
                $this->db->commit();

                $this->jsonSuccess(['id' => $id], 'Discount created successfully');
            } catch (Exception $e) {
                $this->db->rollback();
                $this->jsonError('Failed to create discount: ' . $e->getMessage());
            }
            return;
        }

        $pageTitle = 'Create Discount';
        $this->adminView('fees/discount_form', compact('pageTitle'));
    }

    public function dueReminders()
    {
        if (!$this->validateCSRF()) return;
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }

        $studentIds = $this->getPost('student_ids', []);
        if (empty($studentIds)) {
            $this->jsonError('No students selected');
            return;
        }

        $sent = 0;
        foreach ($studentIds as $sid) {
            $student = $this->db->query("SELECT s.*, u.email FROM students s LEFT JOIN users u ON s.user_id = u.id WHERE s.id = ? AND s.deleted_at IS NULL")
                ->bind(1, $sid)->single();

            if (!$student) continue;

            $outstanding = $this->db->query("SELECT COALESCE(SUM(due_amount), 0) as total FROM fee_invoices WHERE student_id = ? AND status IN ('unpaid','partial') AND deleted_at IS NULL")
                ->bind(1, $sid)->single()->total;

            if ($outstanding <= 0) continue;

            $name = $student->first_name . ' ' . $student->last_name;
            $message = "Dear {$name}, your outstanding fee balance is " . formatMoney($outstanding) . ". Please pay at your earliest convenience. - " . SITE_NAME;

            if (!empty($student->phone)) {
                sendSMS($student->phone, $message);
            }
            if (!empty($student->email)) {
                sendEmail($student->email, 'Fee Payment Reminder', "<p>{$message}</p>");
            }
            $sent++;
        }

        Audit::log('send_reminders', 'fee_payments', 0, "Sent due reminders to {$sent} students");
        $this->jsonSuccess(['sent' => $sent], "Reminders sent to {$sent} students");
    }

    public function exportReport()
    {
        $type = $this->getGet('type', 'collections');
        $classId = $this->getGet('class_id');
        $dateFrom = $this->getGet('date_from');
        $dateTo = $this->getGet('date_to');

        if ($type === 'collections') {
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
            $rows = $this->db->query("SELECT fp.receipt_no, fp.amount, fp.payment_method, fp.transaction_id, fp.created_at as payment_date, s.student_id as student_code, s.first_name, s.last_name, c.name as class_name FROM fee_payments fp LEFT JOIN students s ON fp.student_id = s.id LEFT JOIN classes c ON s.class_id = c.id WHERE {$where} ORDER BY fp.created_at DESC")
                ->resultSet();

            $filename = 'fee_collections_' . date('Ymd') . '.csv';
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Receipt No', 'Student Code', 'Student Name', 'Class', 'Amount', 'Payment Method', 'Transaction ID', 'Payment Date']);
            foreach ($rows as $row) {
                fputcsv($output, [$row->receipt_no, $row->student_code, $row->first_name . ' ' . $row->last_name, $row->class_name, $row->amount, $row->payment_method, $row->transaction_id, $row->payment_date]);
            }
            fclose($output);
            exit;
        }

        if ($type === 'outstanding') {
            $conditions = ['fi.deleted_at IS NULL', 'fi.status IN (?, ?)'];
            $params = ['unpaid', 'partial'];

            if ($classId) {
                $conditions[] = 's.class_id = ?';
                $params[] = $classId;
            }

            $where = implode(' AND ', $conditions);
            $rows = $this->db->query("SELECT s.student_id as student_code, s.first_name, s.last_name, c.name as class_name, fi.total_amount, fi.paid_amount, fi.due_amount, fi.due_date FROM fee_invoices fi LEFT JOIN students s ON fi.student_id = s.id LEFT JOIN classes c ON s.class_id = c.id WHERE {$where} ORDER BY fi.due_date ASC")
                ->resultSet();

            $filename = 'outstanding_fees_' . date('Ymd') . '.csv';
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Student Code', 'Student Name', 'Class', 'Total Due', 'Paid', 'Outstanding', 'Due Date']);
            foreach ($rows as $row) {
                fputcsv($output, [$row->student_code, $row->first_name . ' ' . $row->last_name, $row->class_name, $row->total_amount, $row->paid_amount, $row->due_amount, $row->due_date]);
            }
            fclose($output);
            exit;
        }

        showError('Invalid export type');
        redirect('fees');
    }

    public function getFeeStructure($classId)
    {
        $structures = $this->db->query("SELECT fs.*, fc.name as category_name FROM fee_structures fs LEFT JOIN fee_categories fc ON fs.fee_category_id = fc.id WHERE fs.class_id = ? AND fs.deleted_at IS NULL ORDER BY fc.name")
            ->bind(1, $classId)->resultSet();
        $this->jsonSuccess($structures);
    }
}
