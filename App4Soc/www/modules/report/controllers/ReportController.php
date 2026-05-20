<?php
class ReportController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['super_admin', 'chairman', 'secretary', 'treasurer']);
    }

    public function index() {
        $societyId = Auth::societyId();
        $data['collection_summary'] = $this->db->fetch("SELECT COUNT(*) as total_bills, COALESCE(SUM(total_payable),0) as total, COALESCE(SUM(total_paid),0) as collected, COALESCE(SUM(closing_balance),0) as outstanding FROM maintenance_bills WHERE society_id = :sid AND status != 'cancelled'", ['sid' => $societyId]);
        $data['total_flats'] = $this->db->fetch("SELECT COUNT(*) as c FROM flats WHERE society_id = :sid", ['sid' => $societyId])['c'];
        $data['occupied'] = $this->db->fetch("SELECT COUNT(*) as c FROM flats WHERE society_id = :sid AND occupancy_status != 'vacant'", ['sid' => $societyId])['c'];
        $data['total_expense'] = $this->db->fetch("SELECT COALESCE(SUM(total_amount),0) as c FROM expenses WHERE society_id = :sid", ['sid' => $societyId])['c'];
        $this->render('report.index', $data);
    }

    public function flatLedger() {
        $societyId = Auth::societyId();
        $flatId = $this->getQuery('flat_id');
        if ($flatId) {
            $ledger = $this->db->fetchAll("SELECT * FROM maintenance_bills WHERE flat_id = :fid AND society_id = :sid ORDER BY bill_month", ['fid' => $flatId, 'sid' => $societyId]);
        } else {
            $ledger = [];
        }
        $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid", ['sid' => $societyId]);
        $this->render('report.flat_ledger', ['flats' => $flats, 'ledger' => $ledger, 'flatId' => $flatId]);
    }

    public function ownerDues() {
        $societyId = Auth::societyId();
        $dues = $this->db->fetchAll(
            "SELECT f.id as flat_id, f.flat_number, w.wing_name, o.owner_name, o.mobile,
             COALESCE((SELECT total_payable FROM maintenance_bills WHERE flat_id = f.id ORDER BY bill_month DESC LIMIT 1), 0) as last_bill,
             COALESCE((SELECT closing_balance FROM maintenance_bills WHERE flat_id = f.id ORDER BY bill_month DESC LIMIT 1), 0) as outstanding
             FROM flats f LEFT JOIN wings w ON f.wing_id = w.id 
             LEFT JOIN owners o ON f.id = o.flat_id AND o.is_current = 1
             WHERE f.society_id = :sid AND f.occupancy_status != 'vacant'
             ORDER BY outstanding DESC", ['sid' => $societyId]
        );
        $this->render('report.owner_dues', ['dues' => $dues]);
    }

    public function monthlyCollection() {
        $societyId = Auth::societyId();
        $data = $this->db->fetchAll(
            "SELECT DATE_FORMAT(bill_month, '%Y-%m') as month, COUNT(*) as bills, 
             COALESCE(SUM(total_payable),0) as total, COALESCE(SUM(total_paid),0) as paid, 
             COALESCE(SUM(closing_balance),0) as outstanding
             FROM maintenance_bills WHERE society_id = :sid AND status != 'cancelled'
             GROUP BY DATE_FORMAT(bill_month, '%Y-%m') ORDER BY month DESC LIMIT 24",
            ['sid' => $societyId]
        );
        $this->render('report.monthly_collection', ['data' => $data]);
    }

    public function expenseReport() {
        $societyId = Auth::societyId();
        $from = $this->getQuery('from', date('Y-01-01'));
        $to = $this->getQuery('to', date('Y-m-d'));
        $data = $this->db->fetchAll(
            "SELECT expense_head, COUNT(*) as count, COALESCE(SUM(total_amount),0) as total 
             FROM expenses WHERE society_id = :sid AND expense_date BETWEEN :from AND :to 
             GROUP BY expense_head ORDER BY total DESC", ['sid' => $societyId, 'from' => $from, 'to' => $to]
        );
        $this->render('report.expense_report', ['data' => $data, 'from' => $from, 'to' => $to]);
    }

    public function auditReport() {
        $societyId = Auth::societyId();
        $logs = $this->db->fetchAll("SELECT al.*, u.full_name FROM audit_logs al LEFT JOIN users u ON al.user_id = u.id WHERE al.society_id = :sid ORDER BY al.created_at DESC LIMIT 200", ['sid' => $societyId]);
        $this->render('report.audit_report', ['logs' => $logs]);
    }

    public function export($type) {
        $societyId = Auth::societyId();
        $filename = "Society_Report_{$type}_" . date('Ymd') . ".csv";
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');

        switch ($type) {
            case 'owners':
                fputcsv($output, ['Name', 'Flat', 'Mobile', 'Email', 'Family Members']);
                $data = $this->db->fetchAll("SELECT o.owner_name, f.flat_number, o.mobile, o.email, o.family_members FROM owners o JOIN flats f ON o.flat_id = f.id WHERE o.society_id = :sid AND o.is_current = 1", ['sid' => $societyId]);
                foreach ($data as $row) fputcsv($output, $row);
                break;
            case 'bills':
                fputcsv($output, ['Bill No', 'Flat', 'Month', 'Total', 'Paid', 'Balance', 'Status']);
                $data = $this->db->fetchAll("SELECT mb.bill_no, f.flat_number, mb.bill_month, mb.total_payable, mb.total_paid, mb.closing_balance, mb.status FROM maintenance_bills mb JOIN flats f ON mb.flat_id = f.id WHERE mb.society_id = :sid ORDER BY mb.bill_month DESC", ['sid' => $societyId]);
                foreach ($data as $row) fputcsv($output, $row);
                break;
            case 'receipts':
                fputcsv($output, ['Receipt No', 'Date', 'Flat', 'Amount', 'Method', 'Transaction ID']);
                $data = $this->db->fetchAll("SELECT r.receipt_no, r.receipt_date, f.flat_number, r.amount, r.payment_method, r.transaction_id FROM receipts r JOIN flats f ON r.flat_id = f.id WHERE r.society_id = :sid ORDER BY r.created_at DESC", ['sid' => $societyId]);
                foreach ($data as $row) fputcsv($output, $row);
                break;
            case 'expenses':
                fputcsv($output, ['Date', 'Head', 'Amount', 'GST', 'Total', 'Status']);
                $data = $this->db->fetchAll("SELECT expense_date, expense_head, amount, gst_amount, total_amount, payment_status FROM expenses WHERE society_id = :sid ORDER BY expense_date DESC", ['sid' => $societyId]);
                foreach ($data as $row) fputcsv($output, $row);
                break;
        }
        fclose($output);
        exit;
    }
}
