<?php
// ============================================================
// TRY ERP - Dashboard Controller
// ============================================================

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $auth = Auth::getInstance();
        $entityId = $auth->getCurrentEntityId();

        if (!$entityId) {
            $this->redirect('/entities/select');
        }

        // Dashboard data
        $data = [];

        // Cash & Bank Balances
        $data['cashBalance'] = $this->db->query("
            SELECT COALESCE(SUM(closing_balance), 0) as balance
            FROM account_balances ab
            JOIN chart_of_accounts coa ON ab.account_id = coa.id
            WHERE coa.entity_id = ? AND (coa.is_cash_account = 1 OR coa.is_bank_account = 1)
            AND ab.period_id = (SELECT id FROM accounting_periods WHERE entity_id = ? ORDER BY end_date DESC LIMIT 1)
        ", [$entityId, $entityId])->fetch()->balance;

        // Total Revenue (current fiscal year)
        $data['totalRevenue'] = $this->db->query("
            SELECT COALESCE(SUM(
                CASE WHEN at.normal_side = 'CREDIT' THEN (ab.total_credits - ab.total_debits)
                ELSE (ab.total_debits - ab.total_credits) END
            ), 0) as revenue
            FROM account_balances ab
            JOIN chart_of_accounts coa ON ab.account_id = coa.id
            JOIN account_types at ON coa.account_type_id = at.id
            WHERE coa.entity_id = ? AND at.code = 'INCOME'
        ", [$entityId])->fetch()->revenue;

        // Total Expenses
        $data['totalExpenses'] = $this->db->query("
            SELECT COALESCE(SUM(
                CASE WHEN at.normal_side = 'DEBIT' THEN (ab.total_debits - ab.total_credits)
                ELSE (ab.total_credits - ab.total_debits) END
            ), 0) as expenses
            FROM account_balances ab
            JOIN chart_of_accounts coa ON ab.account_id = coa.id
            JOIN account_types at ON coa.account_type_id = at.id
            WHERE coa.entity_id = ? AND at.code = 'EXPENSE'
        ", [$entityId])->fetch()->expenses;

        // Receivables
        $data['receivables'] = $this->db->query("
            SELECT COALESCE(SUM(closing_balance), 0) as balance
            FROM account_balances ab
            JOIN chart_of_accounts coa ON ab.account_id = coa.id
            WHERE coa.entity_id = ? AND coa.account_code = '1201'
        ", [$entityId])->fetch()->balance;

        // Payables
        $data['payables'] = $this->db->query("
            SELECT COALESCE(SUM(closing_balance), 0) as balance
            FROM account_balances ab
            JOIN chart_of_accounts coa ON ab.account_id = coa.id
            WHERE coa.entity_id = ? AND coa.account_code = '2101'
        ", [$entityId])->fetch()->balance;

        // Recent vouchers
        $data['recentVouchers'] = $this->db->query("
            SELECT v.*, vt.name as voucher_type_name, u.first_name as created_by_name
            FROM vouchers v
            JOIN voucher_types vt ON v.voucher_type_id = vt.id
            LEFT JOIN users u ON v.created_by = u.id
            WHERE v.entity_id = ?
            ORDER BY v.created_at DESC
            LIMIT 10
        ", [$entityId])->fetchAll();

        // Top Customers
        $data['topCustomers'] = $this->db->query("
            SELECT c.*, COALESCE(SUM(
                CASE WHEN at.normal_side = 'DEBIT' THEN (le.debit_amount - le.credit_amount)
                ELSE (le.credit_amount - le.debit_amount) END
            ), 0) as balance
            FROM customers c
            LEFT JOIN chart_of_accounts coa ON c.account_id = coa.id
            LEFT JOIN ledger_entries le ON coa.id = le.account_id
            LEFT JOIN account_types at ON coa.account_type_id = at.id
            WHERE c.entity_id = ?
            GROUP BY c.id
            ORDER BY balance DESC
            LIMIT 5
        ", [$entityId])->fetchAll();

        // Monthly revenue for chart
        $data['monthlyRevenue'] = $this->db->query("
            SELECT MONTH(le.entry_date) as month, SUM(
                CASE WHEN at.normal_side = 'CREDIT' THEN le.credit_amount - le.debit_amount
                ELSE le.debit_amount - le.credit_amount END
            ) as amount
            FROM ledger_entries le
            JOIN chart_of_accounts coa ON le.account_id = coa.id
            JOIN account_types at ON coa.account_type_id = at.id
            WHERE le.entity_id = ? AND at.code = 'INCOME'
            AND YEAR(le.entry_date) = YEAR(CURDATE())
            GROUP BY MONTH(le.entry_date)
            ORDER BY month
        ", [$entityId])->fetchAll();

        // Monthly expenses for chart
        $data['monthlyExpenses'] = $this->db->query("
            SELECT MONTH(le.entry_date) as month, SUM(
                CASE WHEN at.normal_side = 'DEBIT' THEN le.debit_amount - le.credit_amount
                ELSE le.credit_amount - le.debit_amount END
            ) as amount
            FROM ledger_entries le
            JOIN chart_of_accounts coa ON le.account_id = coa.id
            JOIN account_types at ON coa.account_type_id = at.id
            WHERE le.entity_id = ? AND at.code = 'EXPENSE'
            AND YEAR(le.entry_date) = YEAR(CURDATE())
            GROUP BY MONTH(le.entry_date)
            ORDER BY month
        ", [$entityId])->fetchAll();

        // Pending approvals count
        $data['pendingApprovals'] = $this->db->query(
            "SELECT COUNT(*) as count FROM vouchers WHERE entity_id = ? AND status = 'DRAFT' AND is_approved = 0",
            [$entityId]
        )->fetch()->count;

        $this->render('dashboard.index', $data);
    }
}
