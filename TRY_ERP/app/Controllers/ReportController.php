<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Helpers\ExportHelper;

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

    private function reportData(string $report): array
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();

        if ($report === 'trial-balance') {
            $asOnDate = $this->getQuery('as_on_date', date('Y-m-d'));
            $accounts = $this->db->query("
                SELECT coa.id, coa.account_code, coa.account_name, at.name as account_type_name, at.normal_side,
                       COALESCE(SUM(le.debit_amount), 0) as total_debit,
                       COALESCE(SUM(le.credit_amount), 0) as total_credit
                FROM chart_of_accounts coa
                JOIN account_types at ON coa.account_type_id = at.id
                LEFT JOIN ledger_entries le ON coa.id = le.account_id AND le.entity_id = ? AND le.entry_date <= ?
                WHERE coa.entity_id = ?
                GROUP BY coa.id, coa.account_code, coa.account_name, at.name, at.normal_side
                HAVING total_debit > 0 OR total_credit > 0
                ORDER BY coa.account_code
            ", [$entityId, $asOnDate, $entityId])->fetchAll();
            $td = 0; $tc = 0;
            foreach ($accounts as $a) {
                $td += $a->total_debit; $tc += $a->total_credit;
                $a->balance = $a->normal_side === 'DEBIT' ? $a->total_debit - $a->total_credit : $a->total_credit - $a->total_debit;
            }
            return ['accounts' => $accounts, 'totalDebit' => $td, 'totalCredit' => $tc, 'asOnDate' => $asOnDate, 'title' => 'Trial Balance'];
        }

        if ($report === 'profit-loss') {
            $from = $this->getQuery('from_date', date('Y-m-d', strtotime('-1 year')));
            $to = $this->getQuery('to_date', date('Y-m-d'));
            $income = $this->db->query("SELECT coa.account_code, coa.account_name, COALESCE(SUM(le.credit_amount - le.debit_amount), 0) as amount FROM chart_of_accounts coa JOIN account_types at ON coa.account_type_id = at.id LEFT JOIN ledger_entries le ON coa.id = le.account_id AND le.entity_id = ? AND le.entry_date BETWEEN ? AND ? WHERE coa.entity_id = ? AND at.code = 'INCOME' AND coa.is_posting = 1 GROUP BY coa.id, coa.account_code, coa.account_name HAVING amount != 0 ORDER BY coa.account_code", [$entityId, $from, $to, $entityId])->fetchAll();
            $expenses = $this->db->query("SELECT coa.account_code, coa.account_name, COALESCE(SUM(le.debit_amount - le.credit_amount), 0) as amount FROM chart_of_accounts coa JOIN account_types at ON coa.account_type_id = at.id LEFT JOIN ledger_entries le ON coa.id = le.account_id AND le.entity_id = ? AND le.entry_date BETWEEN ? AND ? WHERE coa.entity_id = ? AND at.code = 'EXPENSE' AND coa.is_posting = 1 GROUP BY coa.id, coa.account_code, coa.account_name HAVING amount != 0 ORDER BY coa.account_code", [$entityId, $from, $to, $entityId])->fetchAll();
            $ti = array_sum(array_map(fn($i) => $i->amount, $income));
            $te = array_sum(array_map(fn($e) => $e->amount, $expenses));
            return ['income' => $income, 'expenses' => $expenses, 'totalIncome' => $ti, 'totalExpenses' => $te, 'netProfit' => $ti - $te, 'fromDate' => $from, 'toDate' => $to, 'title' => 'Profit & Loss'];
        }

        if ($report === 'balance-sheet') {
            $asOnDate = $this->getQuery('as_on_date', date('Y-m-d'));
            $assets = $this->db->query("SELECT coa.account_code, coa.account_name, COALESCE(SUM(le.debit_amount - le.credit_amount), 0) as balance FROM chart_of_accounts coa JOIN account_types at ON coa.account_type_id = at.id LEFT JOIN ledger_entries le ON coa.id = le.account_id AND le.entity_id = ? AND le.entry_date <= ? WHERE coa.entity_id = ? AND at.code = 'ASSET' GROUP BY coa.id, coa.account_code, coa.account_name HAVING balance != 0 ORDER BY coa.account_code", [$entityId, $asOnDate, $entityId])->fetchAll();
            $liabilities = $this->db->query("SELECT coa.account_code, coa.account_name, COALESCE(SUM(le.credit_amount - le.debit_amount), 0) as balance FROM chart_of_accounts coa JOIN account_types at ON coa.account_type_id = at.id LEFT JOIN ledger_entries le ON coa.id = le.account_id AND le.entity_id = ? AND le.entry_date <= ? WHERE coa.entity_id = ? AND at.code = 'LIAB' GROUP BY coa.id, coa.account_code, coa.account_name HAVING balance != 0 ORDER BY coa.account_code", [$entityId, $asOnDate, $entityId])->fetchAll();
            $equity = $this->db->query("SELECT coa.account_code, coa.account_name, COALESCE(SUM(le.credit_amount - le.debit_amount), 0) as balance FROM chart_of_accounts coa JOIN account_types at ON coa.account_type_id = at.id LEFT JOIN ledger_entries le ON coa.id = le.account_id AND le.entity_id = ? AND le.entry_date <= ? WHERE coa.entity_id = ? AND at.code = 'EQUITY' GROUP BY coa.id, coa.account_code, coa.account_name HAVING balance != 0 ORDER BY coa.account_code", [$entityId, $asOnDate, $entityId])->fetchAll();
            $np = $this->db->query("SELECT (SELECT COALESCE(SUM(le.credit_amount - le.debit_amount), 0) FROM ledger_entries le JOIN chart_of_accounts coa ON le.account_id = coa.id JOIN account_types at ON coa.account_type_id = at.id WHERE le.entity_id = ? AND le.entry_date <= ? AND at.code = 'INCOME') - (SELECT COALESCE(SUM(le.debit_amount - le.credit_amount), 0) FROM ledger_entries le JOIN chart_of_accounts coa ON le.account_id = coa.id JOIN account_types at ON coa.account_type_id = at.id WHERE le.entity_id = ? AND le.entry_date <= ? AND at.code = 'EXPENSE') as net_profit", [$entityId, $asOnDate, $entityId, $asOnDate])->fetch();
            $ta = array_sum(array_map(fn($a) => $a->balance, $assets));
            $tl = array_sum(array_map(fn($l) => $l->balance, $liabilities));
            $te = array_sum(array_map(fn($e) => $e->balance, $equity)) + ($np ? $np->net_profit : 0);
            return ['assets' => $assets, 'liabilities' => $liabilities, 'equity' => $equity, 'netProfit' => $np ? $np->net_profit : 0, 'totalAssets' => $ta, 'totalLiabilities' => $tl, 'totalEquity' => $te, 'asOnDate' => $asOnDate, 'title' => 'Balance Sheet'];
        }

        return [];
    }

    public function export($report)
    {
        $format = $this->getQuery('format', 'csv');
        $data = $this->reportData($report);

        if ($format === 'csv') {
            return $this->exportCsv($report, $data);
        }

        if ($format === 'print') {
            ExportHelper::renderPrint("reports.$report", $data, $data['title']);
        }

        $this->redirect("/reports/$report");
    }

    private function exportCsv($report, $data)
    {
        $headers = [];
        $rows = [];
        $filename = str_replace('-', '_', $report) . '_' . date('Ymd');

        if ($report === 'trial-balance') {
            $headers = ['Account Code', 'Account Name', 'Type', 'Total Debit', 'Total Credit', 'Balance'];
            foreach ($data['accounts'] as $a) {
                $rows[] = [$a->account_code, $a->account_name, $a->account_type_name, $a->total_debit, $a->total_credit, $a->balance];
            }
            $rows[] = ['', '', 'GRAND TOTAL', $data['totalDebit'], $data['totalCredit'], $data['totalDebit'] - $data['totalCredit']];
        } elseif ($report === 'profit-loss') {
            $headers = ['Account Code', 'Account Name', 'Amount'];
            foreach ($data['income'] as $i) {
                $rows[] = [$i->account_code, $i->account_name, $i->amount];
            }
            $rows[] = ['', 'Total Income', $data['totalIncome']];
            foreach ($data['expenses'] as $e) {
                $rows[] = [$e->account_code, $e->account_name, $e->amount];
            }
            $rows[] = ['', 'Total Expenses', $data['totalExpenses']];
            $rows[] = ['', 'Net Profit/Loss', $data['netProfit']];
        } elseif ($report === 'balance-sheet') {
            $headers = ['Account Code', 'Account Name', 'Balance'];
            foreach ($data['assets'] as $a) {
                $rows[] = [$a->account_code, $a->account_name, $a->balance];
            }
            $rows[] = ['', 'Total Assets', $data['totalAssets']];
            foreach ($data['liabilities'] as $l) {
                $rows[] = [$l->account_code, $l->account_name, $l->balance];
            }
            foreach ($data['equity'] as $e) {
                $rows[] = [$e->account_code, $e->account_name, $e->balance];
            }
            $rows[] = ['', 'Current Period Profit', $data['netProfit']];
            $rows[] = ['', 'Total Liabilities + Equity', $data['totalLiabilities'] + $data['totalEquity']];
        }

        ExportHelper::csv($rows, $headers, $filename);
    }
}
