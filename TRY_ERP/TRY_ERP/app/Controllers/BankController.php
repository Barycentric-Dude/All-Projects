<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class BankController extends Controller
{
    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $search = $this->getQuery('search');

        $where = "b.entity_id = ?";
        $params = [$entityId];

        if ($search) {
            $where .= " AND (b.bank_name LIKE ? OR b.account_number LIKE ? OR b.branch_name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $banks = $this->db->query("
            SELECT b.*, a.account_code, a.account_name
            FROM banks b
            LEFT JOIN chart_of_accounts a ON b.account_id = a.id
            WHERE {$where}
            ORDER BY b.bank_name
        ", $params)->fetchAll();

        $unmatched = $this->db->query("
            SELECT COUNT(*) as cnt FROM bank_reconciliation
            WHERE entity_id = ? AND is_cleared = 0
        ", [$entityId])->fetch()->cnt ?? 0;

        $this->render('banks.index', ['banks' => $banks, 'search' => $search, 'unmatched' => $unmatched]);
    }

    public function create()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $accounts = $this->db->query("
            SELECT id, account_code, account_name FROM chart_of_accounts
            WHERE entity_id = ? AND is_active = 1 AND is_bank_account = 1 AND is_posting = 1
            ORDER BY account_code
        ", [$entityId])->fetchAll();

        $this->render('banks.form', ['bank' => null, 'accounts' => $accounts]);
    }

    public function store()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $accountId = $this->getPost('account_id');

        $this->db->query("INSERT INTO banks (entity_id, account_id, bank_name, branch_name, account_number, account_type, ifsc_code, swift_code, micr_code, opening_balance, current_balance, as_on_date, is_active, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
            $entityId, $accountId,
            $this->getPost('bank_name'), $this->getPost('branch_name'),
            $this->getPost('account_number'), $this->getPost('account_type', 'CURRENT'),
            $this->getPost('ifsc_code'), $this->getPost('swift_code'),
            $this->getPost('micr_code'), $this->getPost('opening_balance', 0),
            $this->getPost('opening_balance', 0), $this->getPost('as_on_date', date('Y-m-d')),
            $this->getPost('is_active', 1), Auth::getInstance()->id(),
        ]);

        $this->setFlash('success', 'Bank account created successfully');
        $this->redirect('/banks');
    }

    public function edit($id)
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $bank = $this->db->query("SELECT * FROM banks WHERE id = ? AND entity_id = ?", [$id, $entityId])->fetch();

        if (!$bank) {
            $this->setFlash('error', 'Bank account not found');
            $this->redirect('/banks');
        }

        $accounts = $this->db->query("
            SELECT id, account_code, account_name FROM chart_of_accounts
            WHERE entity_id = ? AND is_active = 1 AND is_bank_account = 1 AND is_posting = 1
            ORDER BY account_code
        ", [$entityId])->fetchAll();

        $this->render('banks.form', ['bank' => $bank, 'accounts' => $accounts]);
    }

    public function update($id)
    {
        $this->db->query("UPDATE banks SET account_id=?, bank_name=?, branch_name=?, account_number=?, account_type=?, ifsc_code=?, swift_code=?, micr_code=?, is_active=? WHERE id=?", [
            $this->getPost('account_id'), $this->getPost('bank_name'),
            $this->getPost('branch_name'), $this->getPost('account_number'),
            $this->getPost('account_type', 'CURRENT'), $this->getPost('ifsc_code'),
            $this->getPost('swift_code'), $this->getPost('micr_code'),
            $this->getPost('is_active', 1), $id,
        ]);

        $this->setFlash('success', 'Bank account updated successfully');
        $this->redirect('/banks');
    }

    public function delete($id)
    {
        $this->db->query("DELETE FROM banks WHERE id = ? AND entity_id = ?", [$id, Auth::getInstance()->getCurrentEntityId()]);
        $this->setFlash('success', 'Bank account deleted');
        $this->redirect('/banks');
    }

    public function reconciliation()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $bankId = $this->getQuery('bank_id');
        $status = $this->getQuery('status');

        $banks = $this->db->query("
            SELECT b.*, a.account_code, a.account_name
            FROM banks b LEFT JOIN chart_of_accounts a ON b.account_id = a.id
            WHERE b.entity_id = ? AND b.is_active = 1 ORDER BY b.bank_name
        ", [$entityId])->fetchAll();

        $entries = [];
        $bank = null;
        if ($bankId) {
            $bank = $this->db->query("
                SELECT b.*, a.account_code, a.account_name
                FROM banks b LEFT JOIN chart_of_accounts a ON b.account_id = a.id
                WHERE b.id = ? AND b.entity_id = ?
            ", [$bankId, $entityId])->fetch();

            $where = "br.bank_id = ?";
            $params = [$bankId];

            if ($status == 'uncleared') {
                $where .= " AND br.is_cleared = 0";
            }

            $entries = $this->db->query("
                SELECT br.*, v.voucher_number, v.voucher_date
                FROM bank_reconciliation br
                LEFT JOIN vouchers v ON br.voucher_id = v.id
                WHERE {$where}
                ORDER BY br.transaction_date DESC
                LIMIT 100
            ", $params)->fetchAll();
        }

        $this->render('banks.reconciliation', ['banks' => $banks, 'bank' => $bank, 'entries' => $entries, 'bankId' => $bankId, 'status' => $status]);
    }

    public function reconcile($id)
    {
        $this->db->query("UPDATE bank_reconciliation SET is_cleared = 1, cleared_date = ?, reconciliation_date = NOW(), reconciled_by = ? WHERE id = ?", [
            date('Y-m-d'), Auth::getInstance()->id(), $id,
        ]);

        $this->setFlash('success', 'Entry reconciled');
        $this->back();
    }

    public function unreconcile($id)
    {
        $this->db->query("UPDATE bank_reconciliation SET is_cleared = 0, cleared_date = NULL, reconciliation_date = NULL, reconciled_by = NULL WHERE id = ?", [$id]);
        $this->setFlash('success', 'Reversed reconciliation');
        $this->back();
    }
}
