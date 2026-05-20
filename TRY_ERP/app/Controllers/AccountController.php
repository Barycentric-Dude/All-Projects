<?php
// ============================================================
// TRY ERP - Chart of Accounts Controller
// ============================================================

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class AccountController extends Controller
{
    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();

        $accounts = $this->db->query("
            SELECT coa.*, at.name as account_type_name, at.code as account_type_code,
                   p.account_name as parent_name, at.normal_side
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            LEFT JOIN chart_of_accounts p ON coa.parent_id = p.id
            WHERE coa.entity_id = ?
            ORDER BY coa.account_code
        ", [$entityId])->fetchAll();

        $accountTypes = $this->db->query("SELECT * FROM account_types ORDER BY sort_order")->fetchAll();

        $this->render('accounts.index', [
            'accounts' => $accounts,
            'accountTypes' => $accountTypes,
        ]);
    }

    public function tree()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();

        $accounts = $this->db->query("
            SELECT coa.*, at.name as account_type_name, at.normal_side,
                   COALESCE(ab.closing_balance, 0) as current_balance
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            LEFT JOIN (
                SELECT account_id, SUM(closing_balance) as closing_balance
                FROM account_balances
                WHERE entity_id = ?
                GROUP BY account_id
            ) ab ON coa.id = ab.account_id
            WHERE coa.entity_id = ?
            ORDER BY coa.account_code
        ", [$entityId, $entityId])->fetchAll();

        $this->render('accounts.tree', ['accounts' => $accounts]);
    }

    public function create()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $accountTypes = $this->db->query("SELECT * FROM account_types ORDER BY sort_order")->fetchAll();
        $parents = $this->db->query(
            "SELECT * FROM chart_of_accounts WHERE entity_id = ? AND is_posting = 0 ORDER BY account_code",
            [$entityId]
        )->fetchAll();

        $this->render('accounts.form', [
            'account' => null,
            'accountTypes' => $accountTypes,
            'parents' => $parents,
        ]);
    }

    public function store()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();

        $this->db->query("INSERT INTO chart_of_accounts (entity_id, account_code, account_name, account_type_id, parent_id, currency, is_posting, is_active, description, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
            $entityId,
            $this->getPost('account_code'),
            $this->getPost('account_name'),
            $this->getPost('account_type_id'),
            $this->getPost('parent_id') ?: null,
            $this->getPost('currency') ?: null,
            $this->getPost('is_posting', 1),
            $this->getPost('is_active', 1),
            $this->getPost('description'),
            Auth::getInstance()->id(),
        ]);

        $this->setFlash('success', 'Account created successfully');
        $this->redirect('/accounts');
    }

    public function edit($id)
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();

        $account = $this->db->query(
            "SELECT * FROM chart_of_accounts WHERE id = ? AND entity_id = ?",
            [$id, $entityId]
        )->fetch();

        if (!$account) {
            $this->setFlash('error', 'Account not found');
            $this->redirect('/accounts');
        }

        $accountTypes = $this->db->query("SELECT * FROM account_types ORDER BY sort_order")->fetchAll();
        $parents = $this->db->query(
            "SELECT * FROM chart_of_accounts WHERE entity_id = ? AND is_posting = 0 AND id != ? ORDER BY account_code",
            [$entityId, $id]
        )->fetchAll();

        $this->render('accounts.form', [
            'account' => $account,
            'accountTypes' => $accountTypes,
            'parents' => $parents,
        ]);
    }

    public function update($id)
    {
        $this->db->query("UPDATE chart_of_accounts SET
            account_code = ?, account_name = ?, account_type_id = ?, parent_id = ?,
            currency = ?, is_posting = ?, is_active = ?, description = ?
            WHERE id = ?", [
            $this->getPost('account_code'),
            $this->getPost('account_name'),
            $this->getPost('account_type_id'),
            $this->getPost('parent_id') ?: null,
            $this->getPost('currency') ?: null,
            $this->getPost('is_posting', 1),
            $this->getPost('is_active', 1),
            $this->getPost('description'),
            $id
        ]);

        $this->setFlash('success', 'Account updated successfully');
        $this->redirect('/accounts');
    }

    public function delete($id)
    {
        // Check if account has transactions
        $usage = $this->db->query(
            "SELECT COUNT(*) as count FROM ledger_entries WHERE account_id = ?",
            [$id]
        )->fetch()->count;

        if ($usage > 0) {
            $this->setFlash('error', 'Cannot delete account with transactions. Deactivate it instead.');
            $this->back();
        }

        $this->db->query("DELETE FROM chart_of_accounts WHERE id = ?", [$id]);
        $this->setFlash('success', 'Account deleted successfully');
        $this->redirect('/accounts');
    }
}
