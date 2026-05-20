<?php
// ============================================================
// TRY ERP - Voucher Controller
// ============================================================

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class VoucherController extends Controller
{
    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $type = $this->getQuery('type');
        $status = $this->getQuery('status');
        $page = $this->getQuery('page', 1);
        $search = $this->getQuery('search');

        $where = "v.entity_id = ?";
        $params = [$entityId];

        if ($type) {
            $where .= " AND vt.code = ?";
            $params[] = $type;
        }

        if ($status) {
            $where .= " AND v.status = ?";
            $params[] = $status;
        }

        if ($search) {
            $where .= " AND (v.voucher_number LIKE ? OR v.narration LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $vouchers = $this->db->query("
            SELECT v.*, vt.name as voucher_type_name, vt.short_name,
                   u.first_name as created_by_name,
                   (SELECT COUNT(*) FROM voucher_lines WHERE voucher_id = v.id) as line_count
            FROM vouchers v
            JOIN voucher_types vt ON v.voucher_type_id = vt.id
            LEFT JOIN users u ON v.created_by = u.id
            WHERE {$where}
            ORDER BY v.voucher_date DESC, v.id DESC
            LIMIT 50
        ", $params)->fetchAll();

        $voucherTypes = $this->db->query("SELECT * FROM voucher_types WHERE is_active = 1")->fetchAll();

        $this->render('vouchers.index', [
            'vouchers' => $vouchers,
            'voucherTypes' => $voucherTypes,
            'currentType' => $type,
            'currentStatus' => $status,
        ]);
    }

    public function create($type)
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();

        $voucherType = $this->db->query(
            "SELECT * FROM voucher_types WHERE code = ? AND is_active = 1",
            [$type]
        )->fetch();

        if (!$voucherType) {
            $this->setFlash('error', 'Invalid voucher type');
            $this->redirect('/vouchers');
        }

        // Get accounts for dropdown
        $accounts = $this->db->query("
            SELECT coa.id, coa.account_code, coa.account_name, at.name as account_type_name, at.normal_side
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            WHERE coa.entity_id = ? AND coa.is_active = 1 AND coa.is_posting = 1
            ORDER BY coa.account_code
        ", [$entityId])->fetchAll();

        // Get dimensions
        $dimensions = $this->db->query("
            SELECT d.*, dv.id as value_id, dv.name as value_name, dv.code as value_code
            FROM dimensions d
            LEFT JOIN dimension_values dv ON d.id = dv.dimension_id
            WHERE d.is_active = 1
            ORDER BY d.sort_order, dv.name
        ")->fetchAll();

        // Group dimensions
        $dimensionGroups = [];
        foreach ($dimensions as $dim) {
            $dimensionGroups[$dim->id]['dimension'] = $dim;
            if ($dim->value_id) {
                $dimensionGroups[$dim->id]['values'][] = $dim;
            }
        }

        // Generate voucher number
        $voucherNumber = $this->generateVoucherNumber($entityId, $voucherType->id);

        $this->render('vouchers.form', [
            'voucherType' => $voucherType,
            'accounts' => $accounts,
            'dimensionGroups' => $dimensionGroups,
            'voucherNumber' => $voucherNumber,
            'voucher' => null,
        ]);
    }

    public function store()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $voucherTypeId = $this->getPost('voucher_type_id');
        $voucherDate = $this->getPost('voucher_date');
        $narration = $this->getPost('narration');
        $referenceNumber = $this->getPost('reference_number');
        $currencyCode = $this->getPost('currency_code', 'INR');
        $exchangeRate = $this->getPost('exchange_rate', 1);

        $lines = $this->getPost('lines', []);

        // Validate balance
        $totalDebit = 0;
        $totalCredit = 0;
        foreach ($lines as $line) {
            $totalDebit += (float)($line['debit'] ?? 0);
            $totalCredit += (float)($line['credit'] ?? 0);
        }

        if (abs($totalDebit - $totalCredit) > 0.01) {
            $this->setFlash('error', 'Total debit must equal total credit. Difference: ' . abs($totalDebit - $totalCredit));
            $this->back();
        }

        if (empty($lines)) {
            $this->setFlash('error', 'At least one line is required');
            $this->back();
        }

        // Get fiscal year and period
        $period = $this->db->query("
            SELECT id, fiscal_year_id FROM accounting_periods
            WHERE entity_id = ? AND ? BETWEEN start_date AND end_date
            LIMIT 1
        ", [$entityId, $voucherDate])->fetch();

        if (!$period) {
            $this->setFlash('error', 'Invalid date. No open period found.');
            $this->back();
        }

        // Get voucher number
        $voucherNumber = $this->getPost('voucher_number');
        if (!$voucherNumber) {
            $voucherNumber = $this->generateVoucherNumber($entityId, $voucherTypeId);
        }

        $this->db->beginTransaction();
        try {
            // Create voucher
            $voucherId = $this->db->query("
                INSERT INTO vouchers (entity_id, voucher_type_id, voucher_number, voucher_date,
                    fiscal_year_id, accounting_period_id, currency_code, exchange_rate,
                    total_debit, total_credit, narration, reference_number, status, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'DRAFT', ?)
            ", [
                $entityId, $voucherTypeId, $voucherNumber, $voucherDate,
                $period->fiscal_year_id, $period->id, $currencyCode, $exchangeRate,
                $totalDebit, $totalCredit, $narration, $referenceNumber,
                Auth::getInstance()->id(),
            ])->lastInsertId();

            // Create voucher lines
            foreach ($lines as $index => $line) {
                $lineId = $this->db->query("
                    INSERT INTO voucher_lines (voucher_id, account_id, line_number, description,
                        debit_amount, credit_amount, base_debit, base_credit,
                        currency_code, exchange_rate)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ", [
                    $voucherId,
                    $line['account_id'],
                    $index + 1,
                    $line['description'] ?? '',
                    (float)($line['debit'] ?? 0),
                    (float)($line['credit'] ?? 0),
                    (float)($line['debit'] ?? 0) * (float)$exchangeRate,
                    (float)($line['credit'] ?? 0) * (float)$exchangeRate,
                    $currencyCode,
                    $exchangeRate,
                ])->lastInsertId();

                // Save dimensions if any
                if (isset($line['dimensions'])) {
                    foreach ($line['dimensions'] as $dimId => $dimValueId) {
                        if ($dimValueId) {
                            $this->db->query("
                                INSERT INTO voucher_line_dimensions (voucher_line_id, dimension_id, dimension_value_id)
                                VALUES (?, ?, ?)
                            ", [$lineId, $dimId, $dimValueId]);
                        }
                    }
                }
            }

            // Update sequence
            $this->db->query("
                UPDATE voucher_sequences SET last_number = last_number + 1
                WHERE entity_id = ? AND voucher_type_id = ? AND fiscal_year_id = ?
            ", [$entityId, $voucherTypeId, $period->fiscal_year_id]);

            // Audit log
            $this->db->query("
                INSERT INTO audit_logs (entity_id, user_id, action, module, reference_type, reference_id, new_values, ip_address, description)
                VALUES (?, ?, 'CREATE', 'Voucher', 'voucher', ?, ?, ?, 'Voucher created')
            ", [
                $entityId, Auth::getInstance()->id(), $voucherId,
                json_encode(['voucher_number' => $voucherNumber, 'total' => $totalDebit]),
                $_SERVER['REMOTE_ADDR'] ?? ''
            ]);

            $this->db->commit();
            $this->setFlash('success', 'Voucher ' . $voucherNumber . ' created successfully');
            $this->redirect('/vouchers/view/' . $voucherId);

        } catch (\Exception $e) {
            $this->db->rollback();
            $this->setFlash('error', 'Error creating voucher: ' . $e->getMessage());
            $this->back();
        }
    }

    public function view($id)
    {
        $voucher = $this->db->query("
            SELECT v.*, vt.name as voucher_type_name, vt.short_name,
                   u1.first_name as created_by_name, u2.first_name as approved_by_name,
                   u3.first_name as posted_by_name
            FROM vouchers v
            JOIN voucher_types vt ON v.voucher_type_id = vt.id
            LEFT JOIN users u1 ON v.created_by = u1.id
            LEFT JOIN users u2 ON v.approved_by = u2.id
            LEFT JOIN users u3 ON v.posted_by = u3.id
            WHERE v.id = ?
        ", [$id])->fetch();

        if (!$voucher) {
            $this->setFlash('error', 'Voucher not found');
            $this->redirect('/vouchers');
        }

        $lines = $this->db->query("
            SELECT vl.*, coa.account_code, coa.account_name, at.name as account_type_name
            FROM voucher_lines vl
            JOIN chart_of_accounts coa ON vl.account_id = coa.id
            JOIN account_types at ON coa.account_type_id = at.id
            WHERE vl.voucher_id = ?
            ORDER BY vl.line_number
        ", [$id])->fetchAll();

        // Get dimensions for each line
        foreach ($lines as $line) {
            $line->dimensions = $this->db->query("
                SELECT d.name as dimension_name, dv.name as value_name
                FROM voucher_line_dimensions vld
                JOIN dimensions d ON vld.dimension_id = d.id
                JOIN dimension_values dv ON vld.dimension_value_id = dv.id
                WHERE vld.voucher_line_id = ?
            ", [$line->id])->fetchAll();
        }

        $this->render('vouchers.view', [
            'voucher' => $voucher,
            'lines' => $lines,
        ]);
    }

    public function approve($id)
    {
        $this->db->query(
            "UPDATE vouchers SET is_approved = 1, approved_by = ?, approved_at = NOW(), status = 'APPROVED' WHERE id = ?",
            [Auth::getInstance()->id(), $id]
        );

        $this->setFlash('success', 'Voucher approved successfully');
        $this->redirect('/vouchers/view/' . $id);
    }

    public function post($id)
    {
        $voucher = $this->db->query("SELECT * FROM vouchers WHERE id = ?", [$id])->fetch();

        if (!$voucher) {
            $this->setFlash('error', 'Voucher not found');
            $this->redirect('/vouchers');
        }

        if ($voucher->status !== 'DRAFT' && $voucher->status !== 'APPROVED') {
            $this->setFlash('error', 'Voucher cannot be posted in current status');
            $this->redirect('/vouchers/view/' . $id);
        }

        $lines = $this->db->query(
            "SELECT vl.*, coa.account_type_id, at.normal_side
             FROM voucher_lines vl
             JOIN chart_of_accounts coa ON vl.account_id = coa.id
             JOIN account_types at ON coa.account_type_id = at.id
             WHERE vl.voucher_id = ?",
            [$id]
        )->fetchAll();

        $this->db->beginTransaction();
        try {
            // Post ledger entries
            foreach ($lines as $line) {
                $entryDate = $voucher->voucher_date;
                $entryId = $this->db->query("
                    INSERT INTO ledger_entries (entity_id, voucher_id, voucher_line_id, account_id,
                        entry_date, fiscal_year_id, period_id, debit_amount, credit_amount,
                        base_debit, base_credit, currency_code, exchange_rate, narration)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ", [
                    $voucher->entity_id, $voucher->id, $line->id, $line->account_id,
                    $entryDate, $voucher->fiscal_year_id, $voucher->accounting_period_id,
                    $line->debit_amount, $line->credit_amount,
                    $line->base_debit, $line->base_credit,
                    $line->currency_code, $line->exchange_rate,
                    $line->description,
                ])->lastInsertId();

                // Update account balance
                $this->updateAccountBalance($voucher->entity_id, $line->account_id, $voucher->fiscal_year_id, $voucher->accounting_period_id, $line->debit_amount, $line->credit_amount);
            }

            // Update voucher status
            $this->db->query(
                "UPDATE vouchers SET status = 'POSTED', posted_by = ?, posted_at = NOW() WHERE id = ?",
                [Auth::getInstance()->id(), $id]
            );

            $this->db->query("
                INSERT INTO audit_logs (entity_id, user_id, action, module, reference_type, reference_id, ip_address, description)
                VALUES (?, ?, 'POST', 'Voucher', 'voucher', ?, ?, 'Voucher posted to ledger')
            ", [$voucher->entity_id, Auth::getInstance()->id(), $id, $_SERVER['REMOTE_ADDR'] ?? '']);

            $this->db->commit();
            $this->setFlash('success', 'Voucher posted to ledger successfully');

        } catch (\Exception $e) {
            $this->db->rollback();
            $this->setFlash('error', 'Error posting voucher: ' . $e->getMessage());
        }

        $this->redirect('/vouchers/view/' . $id);
    }

    public function reverse($id)
    {
        $voucher = $this->db->query("SELECT * FROM vouchers WHERE id = ?", [$id])->fetch();

        if (!$voucher || $voucher->status !== 'POSTED') {
            $this->setFlash('error', 'Only posted vouchers can be reversed');
            $this->redirect('/vouchers/view/' . $id);
        }

        $reversalReason = $this->getPost('reversal_reason', 'User-initiated reversal');

        $this->db->beginTransaction();
        try {
            // Create reversal voucher
            $reversalId = $this->db->query("
                INSERT INTO vouchers (entity_id, voucher_type_id, voucher_number, voucher_date,
                    fiscal_year_id, accounting_period_id, currency_code, exchange_rate,
                    total_debit, total_credit, narration, status, is_reversed, reversed_voucher_id,
                    reversal_reason, created_by)
                SELECT entity_id, voucher_type_id,
                       CONCAT(voucher_number, '-REV'), CURDATE(),
                       fiscal_year_id, accounting_period_id, currency_code, exchange_rate,
                       total_credit, total_debit,
                       CONCAT('Reversal of ', voucher_number, ': ', ?),
                       'POSTED', 1, ?, ?, ?
                FROM vouchers WHERE id = ?
            ", [$reversalReason, $id, $reversalReason, Auth::getInstance()->id(), $id])->lastInsertId();

            // Copy lines with reversed debits/credits
            $lines = $this->db->query(
                "SELECT * FROM voucher_lines WHERE voucher_id = ?",
                [$id]
            )->fetchAll();

            foreach ($lines as $line) {
                $this->db->query("
                    INSERT INTO voucher_lines (voucher_id, account_id, line_number, description,
                        debit_amount, credit_amount, base_debit, base_credit,
                        currency_code, exchange_rate)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ", [
                    $reversalId, $line->account_id, $line->line_number,
                    'Reversal: ' . $line->description,
                    $line->credit_amount, $line->debit_amount,
                    $line->base_credit, $line->base_debit,
                    $line->currency_code, $line->exchange_rate,
                ]);
            }

            // Mark original as reversed
            $this->db->query(
                "UPDATE vouchers SET is_reversed = 1, reversed_voucher_id = ?, status = 'REVERSED' WHERE id = ?",
                [$reversalId, $id]
            );

            $this->db->commit();
            $this->setFlash('success', 'Voucher reversed successfully');

        } catch (\Exception $e) {
            $this->db->rollback();
            $this->setFlash('error', 'Error reversing voucher: ' . $e->getMessage());
        }

        $this->redirect('/vouchers/view/' . $id);
    }

    private function generateVoucherNumber($entityId, $voucherTypeId)
    {
        $fiscalYear = $this->db->query("
            SELECT id FROM fiscal_years
            WHERE entity_id = ? AND ? BETWEEN start_date AND end_date
            LIMIT 1
        ", [$entityId, date('Y-m-d')])->fetch();

        if (!$fiscalYear) {
            throw new \Exception('No active fiscal year found');
        }

        // Get existing sequence
        $seq = $this->db->query("
            SELECT * FROM voucher_sequences
            WHERE entity_id = ? AND voucher_type_id = ? AND fiscal_year_id = ?
        ", [$entityId, $voucherTypeId, $fiscalYear->id])->fetch();

        if (!$seq) {
            $voucherType = $this->db->query("SELECT short_name FROM voucher_types WHERE id = ?", [$voucherTypeId])->fetch();
            $prefix = $voucherType->short_name . '-' . date('y') . '-';

            $this->db->query("
                INSERT INTO voucher_sequences (entity_id, voucher_type_id, fiscal_year_id, last_number, prefix, format, padding_length, reset_period, description, is_active)
                VALUES (?, ?, ?, 1, ?, '{PREFIX}{NUMBER}{SUFFIX}', 4, 'YEARLY', ?, 1)
            ", [$entityId, $voucherTypeId, $fiscalYear->id, $prefix, $voucherType->name . ' (auto)']);

            return $prefix . '0001';
        }

        // Sequence reset check
        if ($seq->reset_period == 'MONTHLY') {
            $currentMonth = date('m');
            $seqMonth = date('m', strtotime($fiscalYear->start_date));
            if ($currentMonth != $seqMonth) {
                $lastReset = $this->db->query("
                    SELECT MAX(updated_at) as last_reset FROM voucher_sequences WHERE id = ?
                ", [$seq->id])->fetch()->last_reset;
                if (!$lastReset || date('m', strtotime($lastReset)) != $currentMonth) {
                    $this->db->query("UPDATE voucher_sequences SET last_number = 0 WHERE id = ?", [$seq->id]);
                    $seq->last_number = 0;
                }
            }
        }

        // Update sequence
        $nextNumber = $seq->last_number + 1;
        $this->db->query(
            "UPDATE voucher_sequences SET last_number = ? WHERE id = ?",
            [$nextNumber, $seq->id]
        );

        // Build number using format
        $number = str_pad($nextNumber, $seq->padding_length, '0', STR_PAD_LEFT);
        return str_replace(
            ['{PREFIX}', '{NUMBER}', '{SUFFIX}'],
            [$seq->prefix, $number, $seq->suffix ?? ''],
            $seq->format
        );
    }

    private function updateAccountBalance($entityId, $accountId, $fiscalYearId, $periodId, $debit, $credit)
    {
        $balance = $this->db->query("
            SELECT id, opening_balance, total_debits, total_credits, closing_balance
            FROM account_balances
            WHERE entity_id = ? AND account_id = ? AND fiscal_year_id = ? AND period_id = ?
        ", [$entityId, $accountId, $fiscalYearId, $periodId])->fetch();

        if ($balance) {
            $this->db->query("
                UPDATE account_balances SET
                    total_debits = total_debits + ?,
                    total_credits = total_credits + ?,
                    closing_balance = opening_balance + total_debits + ? - total_credits - ?,
                    last_calculated_at = NOW()
                WHERE id = ?
            ", [$debit, $credit, $debit, $credit, $balance->id]);
        } else {
            // Get opening from previous period
            $prevBalance = $this->db->query("
                SELECT closing_balance FROM account_balances
                WHERE entity_id = ? AND account_id = ? AND fiscal_year_id = ?
                ORDER BY period_id DESC LIMIT 1
            ", [$entityId, $accountId, $fiscalYearId])->fetch();

            $opening = $prevBalance ? $prevBalance->closing_balance : 0;
            $closing = $opening + $debit - $credit;

            $this->db->query("
                INSERT INTO account_balances (entity_id, account_id, fiscal_year_id, period_id,
                    opening_balance, total_debits, total_credits, closing_balance, last_calculated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ", [$entityId, $accountId, $fiscalYearId, $periodId, $opening, $debit, $credit, $closing]);
        }
    }
}
