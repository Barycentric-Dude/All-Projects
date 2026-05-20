<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class FiscalYearController extends Controller
{
    public function index($entityId = null)
    {
        $entityId = $entityId ?: Auth::getInstance()->getCurrentEntityId();

        $entity = $this->db->query("SELECT id, company_name FROM legal_entities WHERE id = ?", [$entityId])->fetch();
        if (!$entity) {
            $this->setFlash('error', 'Entity not found');
            $this->redirect('/entities');
        }

        $fiscalYears = $this->db->query("
            SELECT f.*, 
                   (SELECT COUNT(*) FROM accounting_periods WHERE fiscal_year_id = f.id) as period_count,
                   (SELECT COUNT(*) FROM voucher_sequences WHERE fiscal_year_id = f.id) as sequence_count,
                   u.first_name as closed_by_name
            FROM fiscal_years f
            LEFT JOIN users u ON f.closed_by = u.id
            WHERE f.entity_id = ?
            ORDER BY f.start_date DESC
        ", [$entityId])->fetchAll();

        $this->render('fiscal-years.index', [
            'entity' => $entity,
            'fiscalYears' => $fiscalYears,
        ]);
    }

    public function create($entityId = null)
    {
        $entityId = $entityId ?: Auth::getInstance()->getCurrentEntityId();

        $entity = $this->db->query("SELECT id, company_name, financial_year_start FROM legal_entities WHERE id = ?", [$entityId])->fetch();
        if (!$entity) {
            $this->setFlash('error', 'Entity not found');
            $this->redirect('/entities');
        }

        // Suggest next fiscal year
        $lastFy = $this->db->query("
            SELECT start_date, end_date FROM fiscal_years 
            WHERE entity_id = ? ORDER BY start_date DESC LIMIT 1
        ", [$entityId])->fetch();

        if ($lastFy) {
            $suggestedStart = date('Y-m-d', strtotime($lastFy->end_date . ' +1 day'));
            $suggestedEnd = date('Y-m-d', strtotime($suggestedStart . ' +1 year -1 day'));
        } else {
            $suggestedStart = date('Y') . '-04-01';
            $suggestedEnd = (date('Y') + 1) . '-03-31';
        }

        $this->render('fiscal-years.form', [
            'entity' => $entity,
            'suggestedStart' => $suggestedStart,
            'suggestedEnd' => $suggestedEnd,
        ]);
    }

    public function store()
    {
        $entityId = $this->getPost('entity_id');
        $startDate = $this->getPost('start_date');
        $endDate = $this->getPost('end_date');
        $name = $this->getPost('name');

        if (!$name) {
            $startYear = date('Y', strtotime($startDate));
            $endYear = date('y', strtotime($endDate));
            $name = "FY {$startYear}-{$endYear}";
        }

        // Check for overlap
        $overlap = $this->db->query("
            SELECT COUNT(*) FROM fiscal_years 
            WHERE entity_id = ? AND NOT (end_date < ? OR start_date > ?)
        ", [$entityId, $startDate, $endDate])->fetchColumn();

        if ($overlap > 0) {
            $this->setFlash('error', 'Fiscal year overlaps with an existing one');
            $this->back();
        }

        $this->db->beginTransaction();
        try {
            $fyId = $this->db->query(
                "INSERT INTO fiscal_years (entity_id, name, start_date, end_date) VALUES (?, ?, ?, ?)",
                [$entityId, $name, $startDate, $endDate]
            )->lastInsertId();

            // Create 12 accounting periods
            $start = new \DateTime($startDate);
            $end = new \DateTime($endDate);
            $periodStart = clone $start;

            while ($periodStart <= $end) {
                $periodEnd = clone $periodStart;
                $periodEnd->modify('last day of this month');
                if ($periodEnd > $end) $periodEnd = clone $end;

                $this->db->query(
                    "INSERT INTO accounting_periods (entity_id, fiscal_year_id, name, start_date, end_date) VALUES (?, ?, ?, ?, ?)",
                    [$entityId, $fyId, $periodStart->format('M Y'), $periodStart->format('Y-m-d'), $periodEnd->format('Y-m-d')]
                );

                $periodStart->modify('first day of next month');
            }

            // Create voucher sequences
            $voucherTypes = $this->db->query("SELECT id, short_name, name FROM voucher_types")->fetchAll();
            $shortYear = date('y', strtotime($startDate));
            foreach ($voucherTypes as $vt) {
                $prefix = $vt->short_name . '-' . $shortYear . '-';
                $this->db->query(
                    "INSERT INTO voucher_sequences (entity_id, voucher_type_id, fiscal_year_id, last_number, prefix, format, padding_length, reset_period, description) VALUES (?, ?, ?, 0, ?, '{PREFIX}{NUMBER}{SUFFIX}', 4, 'YEARLY', ?)",
                    [$entityId, $vt->id, $fyId, $prefix, $vt->name . ' sequence (auto)']
                );
            }

            $this->db->commit();
            $this->setFlash('success', "Fiscal year '{$name}' created successfully");
            $this->redirect('/entities/fiscal-years/' . $entityId);
        } catch (\Exception $e) {
            $this->db->rollback();
            $this->setFlash('error', 'Error creating fiscal year: ' . $e->getMessage());
            $this->back();
        }
    }

    public function close($id)
    {
        $fy = $this->db->query("SELECT * FROM fiscal_years WHERE id = ?", [$id])->fetch();
        if (!$fy) {
            $this->setFlash('error', 'Fiscal year not found');
            $this->back();
        }

        $this->db->query("UPDATE fiscal_years SET is_closed = 1, closed_at = NOW(), closed_by = ? WHERE id = ?", [
            Auth::getInstance()->id(), $id
        ]);

        // Lock all periods
        $this->db->query("UPDATE accounting_periods SET is_locked = 1, locked_at = NOW(), locked_by = ? WHERE fiscal_year_id = ?", [
            Auth::getInstance()->id(), $id
        ]);

        $this->setFlash('success', "Fiscal year '{$fy->name}' closed");
        $this->redirect('/entities/fiscal-years/' . $fy->entity_id);
    }

    public function periods($fyId)
    {
        $fy = $this->db->query("SELECT f.*, e.company_name FROM fiscal_years f JOIN legal_entities e ON f.entity_id = e.id WHERE f.id = ?", [$fyId])->fetch();
        if (!$fy) {
            $this->setFlash('error', 'Fiscal year not found');
            $this->redirect('/entities');
        }

        $periods = $this->db->query("
            SELECT p.*, u.first_name as locked_by_name
            FROM accounting_periods p
            LEFT JOIN users u ON p.locked_by = u.id
            WHERE p.fiscal_year_id = ?
            ORDER BY p.start_date
        ", [$fyId])->fetchAll();

        $this->render('fiscal-years.periods', ['fy' => $fy, 'periods' => $periods]);
    }

    public function togglePeriod($id)
    {
        $period = $this->db->query("SELECT * FROM accounting_periods WHERE id = ?", [$id])->fetch();
        if (!$period) {
            $this->setFlash('error', 'Period not found');
            $this->back();
        }

        if ($period->is_locked) {
            $this->db->query("UPDATE accounting_periods SET is_locked = 0, locked_at = NULL, locked_by = NULL WHERE id = ?", [$id]);
            $msg = 'Period unlocked';
        } else {
            $this->db->query("UPDATE accounting_periods SET is_locked = 1, locked_at = NOW(), locked_by = ? WHERE id = ?", [Auth::getInstance()->id(), $id]);
            $msg = 'Period locked';
        }

        $this->setFlash('success', $msg);
        $this->redirect('/fiscal-years/periods/' . $period->fiscal_year_id);
    }

    public function delete($id)
    {
        $fy = $this->db->query("SELECT * FROM fiscal_years WHERE id = ?", [$id])->fetch();
        if (!$fy) {
            $this->setFlash('error', 'Fiscal year not found');
            $this->back();
        }
        if ($fy->is_closed) {
            $this->setFlash('error', 'Cannot delete a closed fiscal year');
            $this->back();
        }

        $this->db->query("DELETE FROM fiscal_years WHERE id = ?", [$id]);
        $this->setFlash('success', 'Fiscal year deleted');
        $this->redirect('/entities/fiscal-years/' . $fy->entity_id);
    }
}
