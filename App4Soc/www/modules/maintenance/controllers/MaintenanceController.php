<?php
class MaintenanceController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
    }

    // ============ CHARGE HEADS ============
    public function heads() {
        Auth::requireRole(['super_admin', 'secretary', 'treasurer', 'chairman']);
        $societyId = Auth::societyId();
        $heads = $this->db->fetchAll("SELECT * FROM maintenance_heads WHERE society_id = :sid ORDER BY sort_order", ['sid' => $societyId]);
        $this->render('maintenance.heads', ['heads' => $heads]);
    }

    public function storeHead() {
        $societyId = Auth::societyId();
        $this->db->insert('maintenance_heads', [
            'society_id' => $societyId,
            'head_name' => $this->getPost('head_name'),
            'head_code' => $this->getPost('head_code'),
            'charge_type' => $this->getPost('charge_type', 'fixed'),
            'calculation_type' => $this->getPost('calculation_type', 'per_flat'),
            'default_amount' => $this->getPost('default_amount', 0),
            'is_mandatory' => $this->getPost('is_mandatory', 1),
            'sort_order' => $this->getPost('sort_order', 0),
        ]);
        $this->setFlash('success', 'Charge head added');
        $this->redirect('maintenance/heads');
    }

    public function editHead($id) {
        $head = $this->db->fetch("SELECT * FROM maintenance_heads WHERE id = :id", ['id' => $id]);
        $this->json($head);
    }

    public function updateHead($id) {
        $this->db->update('maintenance_heads', [
            'head_name' => $this->getPost('head_name'),
            'head_code' => $this->getPost('head_code'),
            'charge_type' => $this->getPost('charge_type'),
            'calculation_type' => $this->getPost('calculation_type'),
            'default_amount' => $this->getPost('default_amount', 0),
            'is_mandatory' => $this->getPost('is_mandatory', 1),
            'is_active' => $this->getPost('is_active', 1),
            'sort_order' => $this->getPost('sort_order', 0),
        ], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Charge head updated');
        $this->redirect('maintenance/heads');
    }

    public function deleteHead($id) {
        $this->db->delete('maintenance_heads', 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Charge head deleted');
        $this->redirect('maintenance/heads');
    }

    // ============ BILLS ============
    public function bills() {
        $societyId = Auth::societyId();
        if (Auth::checkRole(['flat_owner', 'tenant'])) {
            $flatId = $this->db->fetch("SELECT flat_id FROM owners WHERE society_id = :sid AND is_current = 1 LIMIT 1", ['sid' => $societyId]);
            if (!$flatId) $flatId = $this->db->fetch("SELECT flat_id FROM tenants WHERE society_id = :sid AND status = 'active' LIMIT 1", ['sid' => $societyId]);
            $bills = $this->db->fetchAll(
                "SELECT mb.*, f.flat_number, w.wing_name FROM maintenance_bills mb 
                 JOIN flats f ON mb.flat_id = f.id LEFT JOIN wings w ON f.wing_id = w.id 
                 WHERE mb.society_id = :sid AND mb.flat_id = :fid ORDER BY mb.bill_month DESC LIMIT 12",
                ['sid' => $societyId, 'fid' => $flatId['flat_id'] ?? 0]
            );
        } else {
            $bills = $this->db->fetchAll(
                "SELECT mb.*, f.flat_number, w.wing_name, 
                 (SELECT o.owner_name FROM owners o WHERE o.flat_id = mb.flat_id AND o.is_current = 1 LIMIT 1) as owner_name
                 FROM maintenance_bills mb 
                 JOIN flats f ON mb.flat_id = f.id LEFT JOIN wings w ON f.wing_id = w.id 
                 WHERE mb.society_id = :sid ORDER BY mb.bill_month DESC LIMIT 100",
                ['sid' => $societyId]
            );
        }
        $this->render('maintenance.bills', ['bills' => $bills]);
    }

    public function generateBills() {
        Auth::requireRole(['super_admin', 'secretary', 'treasurer']);
        $societyId = Auth::societyId();

        if ($this->isPost()) {
            $month = $this->getPost('bill_month');
            $dueDate = $this->getPost('due_date');
            $flatIds = $this->getPost('flat_ids', []);

            if (empty($month)) {
                $this->setFlash('error', 'Please select a month');
                $this->render('maintenance.generate');
                return;
            }

            $heads = $this->db->fetchAll("SELECT * FROM maintenance_heads WHERE society_id = :sid AND is_active = 1", ['sid' => $societyId]);
            if (empty($heads)) {
                $this->setFlash('error', 'No active charge heads configured');
                $this->render('maintenance.generate');
                return;
            }

            $flatsQuery = $flatIds ? "AND f.id IN (" . implode(',', array_map('intval', $flatIds)) . ")" : "";
            $flats = $this->db->fetchAll(
                "SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id 
                 WHERE f.society_id = :sid AND f.occupancy_status != 'vacant' {$flatsQuery}", ['sid' => $societyId]
            );

            $generated = 0;
            foreach ($flats as $flat) {
                $existingBill = $this->db->fetch(
                    "SELECT id FROM maintenance_bills WHERE flat_id = :fid AND bill_month = :bm AND status != 'cancelled'",
                    ['fid' => $flat['id'], 'bm' => $month . '-01']
                );
                if ($existingBill) continue;

                $prevBill = $this->db->fetch(
                    "SELECT closing_balance FROM maintenance_bills WHERE flat_id = :fid AND bill_month < :bm AND status != 'cancelled' ORDER BY bill_month DESC LIMIT 1",
                    ['fid' => $flat['id'], 'bm' => $month . '-01']
                );
                $arrears = $prevBill ? $prevBill['closing_balance'] : 0;

                $totalCharges = 0;
                $billDetails = [];

                foreach ($heads as $head) {
                    $amount = 0;
                    if ($head['charge_type'] == 'fixed') {
                        $amount = $head['default_amount'];
                    } elseif ($head['charge_type'] == 'area_based') {
                        $area = $flat['built_up_area'] ?: $flat['super_built_up_area'] ?: $flat['carpet_area'] ?: 0;
                        $amount = $area * $head['default_amount'];
                    } elseif ($head['charge_type'] == 'usage_based') {
                        $amount = $head['default_amount'];
                    }

                    $totalCharges += $amount;
                    $billDetails[] = [
                        'head_id' => $head['id'],
                        'head_name' => $head['head_name'],
                        'amount' => $amount,
                    ];
                }

                $billNo = generateBillNo($societyId, $month, $flat['id']);
                $billId = $this->db->insert('maintenance_bills', [
                    'society_id' => $societyId,
                    'flat_id' => $flat['id'],
                    'bill_no' => $billNo,
                    'bill_month' => $month . '-01',
                    'due_date' => $dueDate,
                    'opening_arrears' => $arrears,
                    'current_charges' => $totalCharges,
                    'penalty' => 0,
                    'adjustments' => 0,
                    'total_payable' => $arrears + $totalCharges,
                    'total_paid' => 0,
                    'closing_balance' => $arrears + $totalCharges,
                    'status' => 'generated',
                    'generated_by' => Auth::userId(),
                    'generated_at' => date('Y-m-d H:i:s'),
                ]);

                foreach ($billDetails as $detail) {
                    $detail['bill_id'] = $billId;
                    $this->db->insert('bill_details', $detail);
                }
                $generated++;
            }

            $this->setFlash('success', "Generated {$generated} bills for {$month}");
            $this->redirect('maintenance/bills');
        }

        $flats = $this->db->fetchAll(
            "SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id 
             WHERE f.society_id = :sid AND f.occupancy_status != 'vacant'", ['sid' => $societyId]
        );
        $this->render('maintenance.generate', ['flats' => $flats]);
    }

    public function viewBill($id) {
        $bill = $this->db->fetch(
            "SELECT mb.*, f.flat_number, w.wing_name, f.built_up_area,
             (SELECT o.owner_name FROM owners o WHERE o.flat_id = mb.flat_id AND o.is_current = 1 LIMIT 1) as owner_name
             FROM maintenance_bills mb 
             JOIN flats f ON mb.flat_id = f.id LEFT JOIN wings w ON f.wing_id = w.id 
             WHERE mb.id = :id", ['id' => $id]
        );
        if (!$bill) { $this->setFlash('error', 'Bill not found'); $this->redirect('maintenance/bills'); }
        $details = $this->db->fetchAll("SELECT * FROM bill_details WHERE bill_id = :bid", ['bid' => $id]);
        $receipts = $this->db->fetchAll("SELECT * FROM receipts WHERE bill_id = :bid", ['bid' => $id]);
        $this->render('maintenance.view_bill', ['bill' => $bill, 'details' => $details, 'receipts' => $receipts]);
    }

    public function deleteBill($id) {
        $this->db->update('maintenance_bills', ['status' => 'cancelled'], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Bill cancelled');
        $this->redirect('maintenance/bills');
    }

    public function pdfBill($id) {
        $bill = $this->db->fetch("SELECT * FROM maintenance_bills WHERE id = :id", ['id' => $id]);
        if (!$bill) { $this->setFlash('error', 'Bill not found'); $this->redirect('maintenance/bills'); }
        $details = $this->db->fetchAll("SELECT * FROM bill_details WHERE bill_id = :bid", ['bid' => $id]);
        $flat = $this->db->fetch("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.id = :fid", ['fid' => $bill['flat_id']]);
        $society = $this->db->fetch("SELECT * FROM societies WHERE id = :sid", ['sid' => $bill['society_id']]);
        $owner = $this->db->fetch("SELECT * FROM owners WHERE flat_id = :fid AND is_current = 1", ['fid' => $bill['flat_id']]);

        $this->layout = null;
        $this->render('maintenance.pdf_bill', compact('bill', 'details', 'flat', 'society', 'owner'));
    }

    // ============ RECEIPTS ============
    public function receipts() {
        Auth::requireRole(['super_admin', 'secretary', 'treasurer']);
        $societyId = Auth::societyId();
        $receipts = $this->db->fetchAll(
            "SELECT r.*, f.flat_number, w.wing_name, mb.bill_no 
             FROM receipts r JOIN flats f ON r.flat_id = f.id 
             LEFT JOIN wings w ON f.wing_id = w.id 
             LEFT JOIN maintenance_bills mb ON r.bill_id = mb.id 
             WHERE r.society_id = :sid ORDER BY r.created_at DESC LIMIT 100",
            ['sid' => $societyId]
        );
        $this->render('maintenance.receipts', ['receipts' => $receipts]);
    }

    public function createReceipt($billId) {
        $bill = $this->db->fetch("SELECT mb.*, f.flat_number, w.wing_name FROM maintenance_bills mb JOIN flats f ON mb.flat_id = f.id LEFT JOIN wings w ON f.wing_id = w.id WHERE mb.id = :id", ['id' => $billId]);
        if (!$bill) { $this->setFlash('error', 'Bill not found'); $this->redirect('maintenance/receipts'); }
        $this->render('maintenance.receipt_form', ['bill' => $bill]);
    }

    public function storeReceipt() {
        $societyId = Auth::societyId();
        $billId = $this->getPost('bill_id');
        $amount = $this->getPost('amount', 0);

        $bill = $this->db->fetch("SELECT * FROM maintenance_bills WHERE id = :id", ['id' => $billId]);
        if (!$bill) { $this->setFlash('error', 'Bill not found'); $this->redirect('maintenance/receipts'); }

        $receiptNo = generateReceiptNo($societyId);
        $receiptId = $this->db->insert('receipts', [
            'society_id' => $societyId,
            'bill_id' => $billId,
            'flat_id' => $bill['flat_id'],
            'receipt_no' => $receiptNo,
            'receipt_date' => $this->getPost('receipt_date', date('Y-m-d')),
            'amount' => $amount,
            'payment_method' => $this->getPost('payment_method', 'cash'),
            'transaction_id' => $this->getPost('transaction_id'),
            'bank_name' => $this->getPost('bank_name'),
            'cheque_no' => $this->getPost('cheque_no'),
            'cheque_date' => $this->getPost('cheque_date'),
            'notes' => $this->getPost('notes'),
            'received_by' => Auth::userId(),
        ]);

        // Update bill totals
        $newPaid = $bill['total_paid'] + $amount;
        $newBalance = $bill['total_payable'] - $newPaid;
        $newStatus = $newBalance <= 0 ? 'paid' : 'partial';

        $this->db->update('maintenance_bills', [
            'total_paid' => $newPaid,
            'closing_balance' => $newBalance,
            'status' => $newStatus,
            'paid_at' => $newStatus == 'paid' ? date('Y-m-d H:i:s') : null,
        ], 'id = :id', ['id' => $billId]);

        // Accounting entry
        $this->createReceiptVoucher($societyId, $billId, $receiptId, $amount, $this->getPost('receipt_date', date('Y-m-d')));

        Auth::logActivity('create_receipt', 'maintenance', $receiptId, "Receipt {$receiptNo} of {$amount} created");
        $this->setFlash('success', "Receipt {$receiptNo} created successfully");
        $this->redirect('maintenance/receipts');
    }

    public function deleteReceipt($id) {
        $receipt = $this->db->fetch("SELECT * FROM receipts WHERE id = :id", ['id' => $id]);
        if ($receipt) {
            $bill = $this->db->fetch("SELECT * FROM maintenance_bills WHERE id = :bid", ['bid' => $receipt['bill_id']]);
            if ($bill) {
                $newPaid = $bill['total_paid'] - $receipt['amount'];
                $newBalance = $bill['total_payable'] - $newPaid;
                $this->db->update('maintenance_bills', [
                    'total_paid' => max(0, $newPaid),
                    'closing_balance' => $newBalance,
                    'status' => $newBalance >= $bill['total_payable'] ? 'unpaid' : ($newBalance <= 0 ? 'paid' : 'partial'),
                ], 'id = :id', ['id' => $bill['id']]);
            }
            $this->db->delete('receipts', 'id = :id', ['id' => $id]);
        }
        $this->setFlash('success', 'Receipt deleted');
        $this->redirect('maintenance/receipts');
    }

    private function createReceiptVoucher($societyId, $billId, $receiptId, $amount, $date) {
        $cashAccount = $this->db->fetch("SELECT id FROM accounts WHERE society_id = :sid AND account_name LIKE '%Cash%' LIMIT 1", ['sid' => $societyId]);
        $incomeAccount = $this->db->fetch("SELECT id FROM accounts WHERE society_id = :sid AND account_name LIKE '%Maintenance%' LIMIT 1", ['sid' => $societyId]);

        if (!$cashAccount || !$incomeAccount) return;

        $voucherNo = generateVoucherNo($societyId, 'receipt');
        $voucherId = $this->db->insert('vouchers', [
            'society_id' => $societyId,
            'voucher_no' => $voucherNo,
            'voucher_date' => $date,
            'voucher_type' => 'receipt',
            'narration' => "Maintenance receipt #{$receiptId} for bill #{$billId}",
            'total_amount' => $amount,
            'status' => 'posted',
            'created_by' => Auth::userId(),
        ]);

        // Debit Cash
        $this->db->insert('voucher_entries', [
            'voucher_id' => $voucherId, 'account_id' => $cashAccount['id'],
            'ledger_side' => 'dr', 'amount' => $amount, 'narration' => 'Maintenance receipt',
        ]);

        // Credit Maintenance Income
        $this->db->insert('voucher_entries', [
            'voucher_id' => $voucherId, 'account_id' => $incomeAccount['id'],
            'ledger_side' => 'cr', 'amount' => $amount, 'narration' => 'Maintenance receipt',
        ]);

        // Ledger entries
        foreach (['dr' => $cashAccount['id'], 'cr' => $incomeAccount['id']] as $side => $accId) {
            $this->db->insert('ledger_entries', [
                'society_id' => $societyId, 'account_id' => $accId, 'voucher_id' => $voucherId,
                'entry_date' => $date, 'ledger_side' => $side, 'amount' => $amount,
                'narration' => "Maintenance receipt #{$receiptId}",
            ]);
        }
    }
}
