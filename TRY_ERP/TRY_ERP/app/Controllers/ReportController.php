<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $this->render('reports.index');
    }

    public function trialBalance()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $asOnDate = $this->getQuery('as_on_date', date('Y-m-d'));

        $accounts = $this->db->query("
            SELECT coa.id, coa.account_code, coa.account_name, at.name as account_type_name,
                   at.normal_side,
                   COALESCE(SUM(le.debit_amount), 0) as total_debit,
                   COALESCE(SUM(le.credit_amount), 0) as total_credit
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            LEFT JOIN ledger_entries le ON coa.id = le.account_id
                AND le.entity_id = ? AND le.entry_date <= ?
            WHERE coa.entity_id = ?
            GROUP BY coa.id, coa.account_code, coa.account_name, at.name, at.normal_side
            HAVING total_debit > 0 OR total_credit > 0
            ORDER BY coa.account_code
        ", [$entityId, $asOnDate, $entityId])->fetchAll();

        $totalDebit = 0;
        $totalCredit = 0;
        foreach ($accounts as $acc) {
            $totalDebit += $acc->total_debit;
            $totalCredit += $acc->total_credit;
            $acc->balance = $acc->normal_side === 'DEBIT'
                ? $acc->total_debit - $acc->total_credit
                : $acc->total_credit - $acc->total_debit;
        }

        $this->render('reports.trial-balance', [
            'accounts' => $accounts,
            'totalDebit' => $totalDebit,
            'totalCredit' => $totalCredit,
            'asOnDate' => $asOnDate,
        ]);
    }

    public function profitLoss()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $fromDate = $this->getQuery('from_date', date('Y-m-d', strtotime('-1 year')));
        $toDate = $this->getQuery('to_date', date('Y-m-d'));

        // Income accounts
        $income = $this->db->query("
            SELECT coa.account_code, coa.account_name,
                   COALESCE(SUM(le.credit_amount - le.debit_amount), 0) as amount
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            LEFT JOIN ledger_entries le ON coa.id = le.account_id
                AND le.entity_id = ? AND le.entry_date BETWEEN ? AND ?
            WHERE coa.entity_id = ? AND at.code = 'INCOME' AND coa.is_posting = 1
            GROUP BY coa.id, coa.account_code, coa.account_name
            HAVING amount != 0
            ORDER BY coa.account_code
        ", [$entityId, $fromDate, $toDate, $entityId])->fetchAll();

        // Expense accounts
        $expenses = $this->db->query("
            SELECT coa.account_code, coa.account_name,
                   COALESCE(SUM(le.debit_amount - le.credit_amount), 0) as amount
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            LEFT JOIN ledger_entries le ON coa.id = le.account_id
                AND le.entity_id = ? AND le.entry_date BETWEEN ? AND ?
            WHERE coa.entity_id = ? AND at.code = 'EXPENSE' AND coa.is_posting = 1
            GROUP BY coa.id, coa.account_code, coa.account_name
            HAVING amount != 0
            ORDER BY coa.account_code
        ", [$entityId, $fromDate, $toDate, $entityId])->fetchAll();

        $totalIncome = array_sum(array_map(function ($i) { return $i->amount; }, $income));
        $totalExpenses = array_sum(array_map(function ($e) { return $e->amount; }, $expenses));
        $netProfit = $totalIncome - $totalExpenses;

        $this->render('reports.profit-loss', [
            'income' => $income,
            'expenses' => $expenses,
            'totalIncome' => $totalIncome,
            'totalExpenses' => $totalExpenses,
            'netProfit' => $netProfit,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
        ]);
    }

    public function balanceSheet()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $asOnDate = $this->getQuery('as_on_date', date('Y-m-d'));

        // Assets
        $assets = $this->db->query("
            SELECT coa.account_code, coa.account_name,
                   COALESCE(SUM(le.debit_amount - le.credit_amount), 0) as balance
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            LEFT JOIN ledger_entries le ON coa.id = le.account_id
                AND le.entity_id = ? AND le.entry_date <= ?
            WHERE coa.entity_id = ? AND at.code = 'ASSET'
            GROUP BY coa.id, coa.account_code, coa.account_name
            HAVING balance != 0
            ORDER BY coa.account_code
        ", [$entityId, $asOnDate, $entityId])->fetchAll();

        // Liabilities
        $liabilities = $this->db->query("
            SELECT coa.account_code, coa.account_name,
                   COALESCE(SUM(le.credit_amount - le.debit_amount), 0) as balance
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            LEFT JOIN ledger_entries le ON coa.id = le.account_id
                AND le.entity_id = ? AND le.entry_date <= ?
            WHERE coa.entity_id = ? AND at.code = 'LIAB'
            GROUP BY coa.id, coa.account_code, coa.account_name
            HAVING balance != 0
            ORDER BY coa.account_code
        ", [$entityId, $asOnDate, $entityId])->fetchAll();

        // Equity
        $equity = $this->db->query("
            SELECT coa.account_code, coa.account_name,
                   COALESCE(SUM(le.credit_amount - le.debit_amount), 0) as balance
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            LEFT JOIN ledger_entries le ON coa.id = le.account_id
                AND le.entity_id = ? AND le.entry_date <= ?
            WHERE coa.entity_id = ? AND at.code = 'EQUITY'
            GROUP BY coa.id, coa.account_code, coa.account_name
            HAVING balance != 0
            ORDER BY coa.account_code
        ", [$entityId, $asOnDate, $entityId])->fetchAll();

        // Net profit (current period)
        $netProfit = $this->db->query("
            SELECT
                (SELECT COALESCE(SUM(le.credit_amount - le.debit_amount), 0)
                 FROM ledger_entries le
                 JOIN chart_of_accounts coa ON le.account_id = coa.id
                 JOIN account_types at ON coa.account_type_id = at.id
                 WHERE le.entity_id = ? AND le.entry_date <= ? AND at.code = 'INCOME')
                -
                (SELECT COALESCE(SUM(le.debit_amount - le.credit_amount), 0)
                 FROM ledger_entries le
                 JOIN chart_of_accounts coa ON le.account_id = coa.id
                 JOIN account_types at ON coa.account_type_id = at.id
                 WHERE le.entity_id = ? AND le.entry_date <= ? AND at.code = 'EXPENSE')
                as net_profit
        ", [$entityId, $asOnDate, $entityId, $asOnDate])->fetch();

        $totalAssets = array_sum(array_map(function ($a) { return $a->balance; }, $assets));
        $totalLiabilities = array_sum(array_map(function ($l) { return $l->balance; }, $liabilities));
        $totalEquity = array_sum(array_map(function ($e) { return $e->balance; }, $equity));
        $totalEquity += $netProfit ? $netProfit->net_profit : 0;

        $this->render('reports.balance-sheet', [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'netProfit' => $netProfit ? $netProfit->net_profit : 0,
            'totalAssets' => $totalAssets,
            'totalLiabilities' => $totalLiabilities,
            'totalEquity' => $totalEquity,
            'asOnDate' => $asOnDate,
        ]);
    }
}
