<?php
class AccountingController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['super_admin', 'treasurer', 'chairman']);
    }

    public function index() {
        $societyId = Auth::societyId();
        $accounts = $this->db->fetchAll(
            "SELECT a.*, ag.group_name FROM accounts a 
             LEFT JOIN account_groups ag ON a.group_id = ag.id 
             WHERE a.society_id = :sid ORDER BY ag.group_name, a.account_name",
            ['sid' => $societyId]
        );
        $this->render('accounting.index', ['accounts' => $accounts]);
    }

    public function chart() {
        $societyId = Auth::societyId();
        $groups = $this->db->fetchAll("SELECT * FROM account_groups WHERE society_id = :sid ORDER BY group_type", ['sid' => $societyId]);
        $accounts = $this->db->fetchAll(
            "SELECT a.*, ag.group_name FROM accounts a 
             LEFT JOIN account_groups ag ON a.group_id = ag.id 
             WHERE a.society_id = :sid ORDER BY ag.group_type, a.account_name",
            ['sid' => $societyId]
        );
        $this->render('accounting.chart', ['groups' => $groups, 'accounts' => $accounts]);
    }

    public function create() {
        $societyId = Auth::societyId();
        $groups = $this->db->fetchAll("SELECT * FROM account_groups WHERE society_id = :sid", ['sid' => $societyId]);
        $this->render('accounting.form', ['account' => null, 'groups' => $groups]);
    }

    public function store() {
        $societyId = Auth::societyId();
        $this->db->insert('accounts', [
            'society_id' => $societyId,
            'group_id' => $this->getPost('group_id'),
            'account_name' => $this->getPost('account_name'),
            'account_code' => $this->getPost('account_code'),
            'opening_balance' => $this->getPost('opening_balance', 0),
            'balance_type' => $this->getPost('balance_type', 'dr'),
        ]);
        $this->setFlash('success', 'Account created');
        $this->redirect('accounts/chart');
    }

    public function edit($id) {
        $account = $this->db->fetch("SELECT * FROM accounts WHERE id = :id", ['id' => $id]);
        $societyId = Auth::societyId();
        $groups = $this->db->fetchAll("SELECT * FROM account_groups WHERE society_id = :sid", ['sid' => $societyId]);
        $this->render('accounting.form', ['account' => $account, 'groups' => $groups]);
    }

    public function update($id) {
        $this->db->update('accounts', [
            'group_id' => $this->getPost('group_id'),
            'account_name' => $this->getPost('account_name'),
            'account_code' => $this->getPost('account_code'),
            'opening_balance' => $this->getPost('opening_balance', 0),
            'balance_type' => $this->getPost('balance_type', 'dr'),
        ], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Account updated');
        $this->redirect('accounts/chart');
    }

    public function delete($id) {
        $this->db->delete('accounts', 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Account deleted');
        $this->redirect('accounts/chart');
    }

    public function ledger($id) {
        $societyId = Auth::societyId();
        $account = $this->db->fetch("SELECT a.*, ag.group_name FROM accounts a LEFT JOIN account_groups ag ON a.group_id = ag.id WHERE a.id = :aid AND a.society_id = :sid", ['aid' => $id, 'sid' => $societyId]);
        if (!$account) { $this->setFlash('error', 'Account not found'); $this->redirect('accounts/chart'); }

        $entries = $this->db->fetchAll(
            "SELECT le.*, v.voucher_no, v.voucher_type FROM ledger_entries le 
             LEFT JOIN vouchers v ON le.voucher_id = v.id 
             WHERE le.account_id = :aid ORDER BY le.entry_date DESC LIMIT 200",
            ['aid' => $id]
        );
        $this->render('accounting.ledger', ['account' => $account, 'entries' => $entries]);
    }

    public function vouchers() {
        $societyId = Auth::societyId();
        $vouchers = $this->db->fetchAll(
            "SELECT v.*, u1.full_name as created_by_name, u2.full_name as approved_by_name 
             FROM vouchers v LEFT JOIN users u1 ON v.created_by = u1.id LEFT JOIN users u2 ON v.approved_by = u2.id 
             WHERE v.society_id = :sid ORDER BY v.created_at DESC LIMIT 100",
            ['sid' => $societyId]
        );
        $this->render('accounting.vouchers', ['vouchers' => $vouchers]);
    }

    public function createVoucher($type) {
        $societyId = Auth::societyId();
        $accounts = $this->db->fetchAll("SELECT * FROM accounts WHERE society_id = :sid AND is_active = 1", ['sid' => $societyId]);
        $this->render('accounting.voucher_form', ['voucherType' => $type, 'accounts' => $accounts]);
    }

    public function storeVoucher() {
        $societyId = Auth::societyId();
        $type = $this->getPost('voucher_type');
        $date = $this->getPost('voucher_date');
        $narration = $this->getPost('narration');
        $total = $this->getPost('total_amount', 0);

        $voucherNo = generateVoucherNo($societyId, $type);
        $voucherId = $this->db->insert('vouchers', [
            'society_id' => $societyId, 'voucher_no' => $voucherNo, 'voucher_date' => $date,
            'voucher_type' => $type, 'narration' => $narration, 'total_amount' => $total,
            'status' => 'posted', 'created_by' => Auth::userId(),
        ]);

        $drAccounts = $this->getPost('dr_account', []);
        $crAccounts = $this->getPost('cr_account', []);
        $drAmounts = $this->getPost('dr_amount', []);
        $crAmounts = $this->getPost('cr_amount', []);

        foreach ($drAccounts as $i => $accId) {
            if ($accId && ($drAmounts[$i] ?? 0) > 0) {
                $this->db->insert('voucher_entries', [
                    'voucher_id' => $voucherId, 'account_id' => $accId,
                    'ledger_side' => 'dr', 'amount' => $drAmounts[$i],
                ]);
                $this->db->insert('ledger_entries', [
                    'society_id' => $societyId, 'account_id' => $accId, 'voucher_id' => $voucherId,
                    'entry_date' => $date, 'ledger_side' => 'dr', 'amount' => $drAmounts[$i],
                    'narration' => $narration,
                ]);
            }
        }
        foreach ($crAccounts as $i => $accId) {
            if ($accId && ($crAmounts[$i] ?? 0) > 0) {
                $this->db->insert('voucher_entries', [
                    'voucher_id' => $voucherId, 'account_id' => $accId,
                    'ledger_side' => 'cr', 'amount' => $crAmounts[$i],
                ]);
                $this->db->insert('ledger_entries', [
                    'society_id' => $societyId, 'account_id' => $accId, 'voucher_id' => $voucherId,
                    'entry_date' => $date, 'ledger_side' => 'cr', 'amount' => $crAmounts[$i],
                    'narration' => $narration,
                ]);
            }
        }

        $this->setFlash('success', "Voucher {$voucherNo} created");
        $this->redirect('accounts/vouchers');
    }

    public function viewVoucher($id) {
        $voucher = $this->db->fetch(
            "SELECT v.*, u.full_name as created_by_name FROM vouchers v LEFT JOIN users u ON v.created_by = u.id WHERE v.id = :id",
            ['id' => $id]
        );
        if (!$voucher) { $this->setFlash('error', 'Voucher not found'); $this->redirect('accounts/vouchers'); }
        $entries = $this->db->fetchAll(
            "SELECT ve.*, a.account_name FROM voucher_entries ve LEFT JOIN accounts a ON ve.account_id = a.id WHERE ve.voucher_id = :vid",
            ['vid' => $id]
        );
        $this->render('accounting.view_voucher', ['voucher' => $voucher, 'entries' => $entries]);
    }

    public function trialBalance() {
        $societyId = Auth::societyId();
        $data = $this->db->fetchAll(
            "SELECT a.id, a.account_name, a.account_code, a.opening_balance, a.balance_type, ag.group_name,
             COALESCE(SUM(CASE WHEN le.ledger_side = 'dr' THEN le.amount ELSE 0 END), 0) as dr_total,
             COALESCE(SUM(CASE WHEN le.ledger_side = 'cr' THEN le.amount ELSE 0 END), 0) as cr_total
             FROM accounts a LEFT JOIN account_groups ag ON a.group_id = ag.id 
             LEFT JOIN ledger_entries le ON a.id = le.account_id 
             WHERE a.society_id = :sid
             GROUP BY a.id ORDER BY ag.group_type, a.account_name",
            ['sid' => $societyId]
        );
        $this->render('accounting.trial_balance', ['data' => $data]);
    }

    public function incomeExpense() {
        $societyId = Auth::societyId();
        $fromDate = $this->getQuery('from', date('Y-m-01'));
        $toDate = $this->getQuery('to', date('Y-m-t'));

        $income = $this->db->fetchAll(
            "SELECT a.id, a.account_name, COALESCE(SUM(le.amount), 0) as amount FROM accounts a 
             JOIN account_groups ag ON a.group_id = ag.id 
             LEFT JOIN ledger_entries le ON a.id = le.account_id AND le.ledger_side = 'cr'
             AND le.entry_date BETWEEN :from AND :to
             WHERE a.society_id = :sid AND ag.group_type = 'income'
             GROUP BY a.id ORDER BY a.account_name",
            ['sid' => $societyId, 'from' => $fromDate, 'to' => $toDate]
        );
        $expense = $this->db->fetchAll(
            "SELECT a.id, a.account_name, COALESCE(SUM(le.amount), 0) as amount FROM accounts a 
             JOIN account_groups ag ON a.group_id = ag.id 
             LEFT JOIN ledger_entries le ON a.id = le.account_id AND le.ledger_side = 'dr'
             AND le.entry_date BETWEEN :from AND :to
             WHERE a.society_id = :sid AND ag.group_type = 'expenses'
             GROUP BY a.id ORDER BY a.account_name",
            ['sid' => $societyId, 'from' => $fromDate, 'to' => $toDate]
        );
        $this->render('accounting.income_expense', compact('income', 'expense', 'fromDate', 'toDate'));
    }

    public function balanceSheet() {
        $societyId = Auth::societyId();
        $assets = $this->db->fetchAll(
            "SELECT a.*, ag.group_name, 
             (COALESCE(SUM(CASE WHEN le.ledger_side = 'dr' THEN le.amount ELSE 0 END), 0) - 
              COALESCE(SUM(CASE WHEN le.ledger_side = 'cr' THEN le.amount ELSE 0 END), 0) + 
              CASE WHEN a.balance_type = 'dr' THEN a.opening_balance ELSE -a.opening_balance END) as balance
             FROM accounts a JOIN account_groups ag ON a.group_id = ag.id 
             LEFT JOIN ledger_entries le ON a.id = le.account_id 
             WHERE a.society_id = :sid AND ag.group_type = 'assets'
             GROUP BY a.id ORDER BY a.account_name", ['sid' => $societyId]
        );
        $liabilities = $this->db->fetchAll(
            "SELECT a.*, ag.group_name,
             (COALESCE(SUM(CASE WHEN le.ledger_side = 'cr' THEN le.amount ELSE 0 END), 0) - 
              COALESCE(SUM(CASE WHEN le.ledger_side = 'dr' THEN le.amount ELSE 0 END), 0) + 
              CASE WHEN a.balance_type = 'cr' THEN a.opening_balance ELSE -a.opening_balance END) as balance
             FROM accounts a JOIN account_groups ag ON a.group_id = ag.id 
             LEFT JOIN ledger_entries le ON a.id = le.account_id 
             WHERE a.society_id = :sid AND ag.group_type IN ('liabilities', 'equity')
             GROUP BY a.id ORDER BY a.account_name", ['sid' => $societyId]
        );
        $this->render('accounting.balance_sheet', compact('assets', 'liabilities'));
    }
}
