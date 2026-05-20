<?php
class ExpenseController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['super_admin', 'secretary', 'chairman']);
    }

    public function index() {
        $societyId = Auth::societyId();
        $expenses = $this->db->fetchAll(
            "SELECT e.*, v.vendor_name, u.full_name as created_by_name 
             FROM expenses e LEFT JOIN vendors v ON e.vendor_id = v.id 
             LEFT JOIN users u ON e.created_by = u.id 
             WHERE e.society_id = :sid ORDER BY e.created_at DESC LIMIT 100",
            ['sid' => $societyId]
        );
        $this->render('expense.index', ['expenses' => $expenses]);
    }

    public function create() {
        $societyId = Auth::societyId();
        $vendors = $this->db->fetchAll("SELECT * FROM vendors WHERE society_id = :sid AND is_active = 1", ['sid' => $societyId]);
        $this->render('expense.form', ['expense' => null, 'vendors' => $vendors]);
    }

    public function store() {
        $societyId = Auth::societyId();
        $amount = $this->getPost('amount', 0);
        $gst = $this->getPost('gst_amount', 0);
        $total = $amount + $gst;

        $this->db->insert('expenses', [
            'society_id' => $societyId,
            'vendor_id' => $this->getPost('vendor_id') ?: null,
            'expense_date' => $this->getPost('expense_date'),
            'invoice_no' => $this->getPost('invoice_no'),
            'expense_head' => $this->getPost('expense_head'),
            'amount' => $amount,
            'gst_amount' => $gst,
            'total_amount' => $total,
            'payment_status' => $this->getPost('payment_status', 'pending'),
            'payment_date' => $this->getPost('payment_date'),
            'payment_method' => $this->getPost('payment_method'),
            'remarks' => $this->getPost('remarks'),
            'created_by' => Auth::userId(),
        ]);

        Auth::logActivity('create_expense', 'expense', null, "Expense of {$total} created");
        $this->setFlash('success', 'Expense recorded');
        $this->redirect('expenses');
    }

    public function edit($id) {
        $expense = $this->db->fetch("SELECT * FROM expenses WHERE id = :id", ['id' => $id]);
        $societyId = Auth::societyId();
        $vendors = $this->db->fetchAll("SELECT * FROM vendors WHERE society_id = :sid AND is_active = 1", ['sid' => $societyId]);
        $this->render('expense.form', ['expense' => $expense, 'vendors' => $vendors]);
    }

    public function update($id) {
        $amount = $this->getPost('amount', 0);
        $gst = $this->getPost('gst_amount', 0);
        $this->db->update('expenses', [
            'vendor_id' => $this->getPost('vendor_id') ?: null,
            'expense_date' => $this->getPost('expense_date'),
            'invoice_no' => $this->getPost('invoice_no'),
            'expense_head' => $this->getPost('expense_head'),
            'amount' => $amount,
            'gst_amount' => $gst,
            'total_amount' => $amount + $gst,
            'payment_status' => $this->getPost('payment_status'),
            'payment_date' => $this->getPost('payment_date'),
            'payment_method' => $this->getPost('payment_method'),
            'remarks' => $this->getPost('remarks'),
        ], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Expense updated');
        $this->redirect('expenses');
    }

    public function delete($id) {
        $this->db->delete('expenses', 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Expense deleted');
        $this->redirect('expenses');
    }

    public function approve($id) {
        Auth::requireRole(['super_admin', 'chairman']);
        $this->db->update('expenses', ['approved_by' => Auth::userId(), 'approved_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Expense approved');
        $this->redirect('expenses');
    }

    public function vendors() {
        $societyId = Auth::societyId();
        $vendors = $this->db->fetchAll("SELECT * FROM vendors WHERE society_id = :sid", ['sid' => $societyId]);
        $this->render('expense.vendors', ['vendors' => $vendors]);
    }

    public function storeVendor() {
        $societyId = Auth::societyId();
        $this->db->insert('vendors', [
            'society_id' => $societyId,
            'vendor_name' => $this->getPost('vendor_name'),
            'contact_person' => $this->getPost('contact_person'),
            'mobile' => $this->getPost('mobile'),
            'email' => $this->getPost('email'),
            'gst_no' => $this->getPost('gst_no'),
            'service_type' => $this->getPost('service_type'),
        ]);
        $this->setFlash('success', 'Vendor added');
        $this->redirect('expenses/vendors');
    }

    public function deleteVendor($id) {
        $this->db->delete('vendors', 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Vendor deleted');
        $this->redirect('expenses/vendors');
    }
}
