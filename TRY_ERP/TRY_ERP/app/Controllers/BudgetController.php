<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $budgets = $this->db->query("
            SELECT b.*, fy.name as fiscal_year_name, u.first_name as created_by_name,
                   (SELECT COUNT(*) FROM budget_lines WHERE budget_id = b.id) as line_count,
                   (SELECT SUM(annual_total) FROM budget_lines WHERE budget_id = b.id) as total_amount
            FROM budgets b
            JOIN fiscal_years fy ON b.fiscal_year_id = fy.id
            LEFT JOIN users u ON b.created_by = u.id
            WHERE b.entity_id = ?
            ORDER BY b.created_at DESC
        ", [$entityId])->fetchAll();

        $this->render('budgets.index', ['budgets' => $budgets]);
    }

    public function create()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $fiscalYears = $this->db->query("SELECT id, name FROM fiscal_years WHERE entity_id = ? ORDER BY start_date DESC", [$entityId])->fetchAll();
        $accounts = $this->db->query("
            SELECT id, account_code, account_name FROM chart_of_accounts
            WHERE entity_id = ? AND is_active = 1 AND is_posting = 1
            ORDER BY account_code
        ", [$entityId])->fetchAll();
        $dimensions = $this->db->query("
            SELECT d.*, dv.id as value_id, dv.value_name
            FROM dimensions d
            LEFT JOIN dimension_values dv ON d.id = dv.dimension_id
            WHERE d.entity_id = ? AND d.is_active = 1
            ORDER BY d.name, dv.value_name
        ", [$entityId])->fetchAll();

        // Group dimensions
        $dimensionGroups = [];
        foreach ($dimensions as $d) {
            $dimensionGroups[$d->name]['dimension'] = $d;
            if ($d->value_id) {
                $dimensionGroups[$d->name]['values'][] = $d;
            }
        }

        $this->render('budgets.form', [
            'budget' => null,
            'fiscalYears' => $fiscalYears,
            'accounts' => $accounts,
            'dimensionGroups' => $dimensionGroups,
        ]);
    }

    public function store()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();

        $this->db->beginTransaction();
        try {
            $budgetId = $this->db->query("INSERT INTO budgets (entity_id, fiscal_year_id, name, description, is_active, created_by) VALUES (?, ?, ?, ?, ?, ?)", [
                $entityId, $this->getPost('fiscal_year_id'), $this->getPost('name'),
                $this->getPost('description'), $this->getPost('is_active', 1),
                Auth::getInstance()->id(),
            ])->lastInsertId();

            $lines = $this->getPost('lines', []);
            foreach ($lines as $line) {
                $accounts = $line['account_id'] ?? [];
                $months = ['apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec', 'jan', 'feb', 'mar'];
                $annualTotal = 0;
                $monthValues = [];
                foreach ($months as $m) {
                    $val = (float)($line[$m] ?? 0);
                    $monthValues[$m] = $val;
                    $annualTotal += $val;
                }

                $accountId = $line['account_id'];
                if (!$accountId) continue;

                $lineId = $this->db->query("INSERT INTO budget_lines (budget_id, account_id, jan, feb, mar, apr, may, jun, jul, aug, sep, oct, nov, dec, annual_total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array_merge(
                    [$budgetId, $accountId],
                    array_values($monthValues),
                    [$annualTotal]
                ))->lastInsertId();

                // Store dimension mappings
                if (isset($line['dimensions'])) {
                    foreach ($line['dimensions'] as $dimId => $dimValId) {
                        if ($dimValId) {
                            $this->db->query("INSERT INTO budget_dimensions (budget_line_id, dimension_id, dimension_value_id) VALUES (?, ?, ?)", [$lineId, $dimId, $dimValId]);
                        }
                    }
                }
            }

            $this->db->commit();
            $this->setFlash('success', 'Budget created successfully');
            $this->redirect('/budgets');
        } catch (\Exception $e) {
            $this->db->rollback();
            $this->setFlash('error', 'Error creating budget: ' . $e->getMessage());
            $this->back();
        }
    }

    public function view($id)
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $budget = $this->db->query("
            SELECT b.*, fy.name as fiscal_year_name, fy.start_date, fy.end_date
            FROM budgets b
            JOIN fiscal_years fy ON b.fiscal_year_id = fy.id
            WHERE b.id = ? AND b.entity_id = ?
        ", [$id, $entityId])->fetch();

        if (!$budget) {
            $this->setFlash('error', 'Budget not found');
            $this->redirect('/budgets');
        }

        $lines = $this->db->query("
            SELECT bl.*, a.account_code, a.account_name
            FROM budget_lines bl
            JOIN chart_of_accounts a ON bl.account_id = a.id
            WHERE bl.budget_id = ?
            ORDER BY a.account_code
        ", [$id])->fetchAll();

        $this->render('budgets.view', ['budget' => $budget, 'lines' => $lines]);
    }

    public function delete($id)
    {
        $this->db->query("DELETE FROM budgets WHERE id = ? AND entity_id = ?", [$id, Auth::getInstance()->getCurrentEntityId()]);
        $this->setFlash('success', 'Budget deleted');
        $this->redirect('/budgets');
    }
}
