<?php
namespace App\Controllers\Api;

class VoucherController extends ApiController
{
    public function index()
    {
        $entityId = $_REQUEST['api_entity_id'] ?? $this->getQuery('entity_id', 1);
        $status = $this->getQuery('status', '');
        $type = $this->getQuery('type', '');
        $limit = (int)$this->getQuery('limit', 50);

        $where = 'WHERE v.entity_id = ?';
        $params = [$entityId];

        if ($status) {
            $where .= ' AND v.status = ?';
            $params[] = strtoupper($status);
        }
        if ($type) {
            $where .= ' AND vt.short_name = ?';
            $params[] = strtoupper($type);
        }

        $vouchers = $this->db->query("
            SELECT v.id, v.voucher_number, v.voucher_date, v.total_debit, v.total_credit,
                   v.narration, v.status, v.created_at,
                   vt.name as voucher_type, vt.short_name as voucher_type_short
            FROM vouchers v
            JOIN voucher_types vt ON v.voucher_type_id = vt.id
            $where
            ORDER BY v.created_at DESC
            LIMIT ?
        ", array_merge($params, [$limit]))->fetchAll();

        $this->success($vouchers);
    }

    public function show($id)
    {
        $entityId = $_REQUEST['api_entity_id'] ?? $this->getQuery('entity_id', 1);

        $voucher = $this->db->query("
            SELECT v.*, vt.name as voucher_type, vt.short_name as voucher_type_short,
                   CONCAT(u.first_name, ' ', u.last_name) as created_by_name
            FROM vouchers v
            JOIN voucher_types vt ON v.voucher_type_id = vt.id
            LEFT JOIN users u ON v.created_by = u.id
            WHERE v.id = ? AND v.entity_id = ?
        ", [$id, $entityId])->fetch();

        if (!$voucher) {
            $this->error('Voucher not found', 404);
        }

        $lines = $this->db->query("
            SELECT vl.*, coa.account_code, coa.account_name
            FROM voucher_lines vl
            JOIN chart_of_accounts coa ON vl.account_id = coa.id
            WHERE vl.voucher_id = ?
            ORDER BY vl.line_number
        ", [$id])->fetchAll();

        $voucher->lines = $lines;
        $this->success($voucher);
    }

    public function store()
    {
        $input = $this->getJsonInput();

        $entityId = $_REQUEST['api_entity_id']
            ?? $this->getQuery('entity_id')
            ?? $input['entity_id']
            ?? 0;
        if (!$entityId) $this->error('Entity ID is required');

        $voucherTypeId = $input['voucher_type_id'] ?? 0;
        $voucherDate = $input['voucher_date'] ?? date('Y-m-d');
        $narration = $input['narration'] ?? '';
        $lines = $input['lines'] ?? [];

        if (!$voucherTypeId || empty($lines)) {
            $this->error('voucher_type_id and lines are required');
        }

        $totalDebit = 0;
        $totalCredit = 0;
        foreach ($lines as $l) {
            $totalDebit += (float)($l['debit'] ?? 0);
            $totalCredit += (float)($l['credit'] ?? 0);
        }

        if (abs($totalDebit - $totalCredit) > 0.01) {
            $this->error("Debit ($totalDebit) must equal Credit ($totalCredit)");
        }

        $period = $this->db->query("
            SELECT id, fiscal_year_id FROM accounting_periods
            WHERE entity_id = ? AND ? BETWEEN start_date AND end_date LIMIT 1
        ", [$entityId, $voucherDate])->fetch();

        if (!$period) $this->error('No open period for this date');

        $userId = $_REQUEST['api_user_id'] ?? 0;

        $this->db->beginTransaction();
        try {
            $voucherNumber = $input['voucher_number'] ?? '';
            if (!$voucherNumber) {
                $voucherNumber = $this->generateVoucherNumber($entityId, $voucherTypeId);
            }

            $vid = $this->db->query("
                INSERT INTO vouchers (entity_id, voucher_type_id, voucher_number, voucher_date,
                    fiscal_year_id, accounting_period_id, total_debit, total_credit, narration, status, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'DRAFT', ?)
            ", [$entityId, $voucherTypeId, $voucherNumber, $voucherDate,
                $period->fiscal_year_id, $period->id, $totalDebit, $totalCredit, $narration, $userId
            ])->lastInsertId();

            foreach ($lines as $i => $l) {
                $this->db->query("
                    INSERT INTO voucher_lines (voucher_id, account_id, line_number, description,
                        debit_amount, credit_amount, base_debit, base_credit, currency_code, exchange_rate)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'INR', 1)
                ", [$vid, $l['account_id'], $i + 1, $l['description'] ?? '',
                    (float)($l['debit'] ?? 0), (float)($l['credit'] ?? 0),
                    (float)($l['debit'] ?? 0), (float)($l['credit'] ?? 0)]);
            }

            $this->db->commit();
            $this->success(['id' => $vid, 'voucher_number' => $voucherNumber], 'Voucher created');
        } catch (\Exception $e) {
            $this->db->rollback();
            $this->error('Failed to create voucher: ' . $e->getMessage(), 500);
        }
    }

    private function generateVoucherNumber($entityId, $voucherTypeId)
    {
        $fy = $this->db->query("SELECT id FROM fiscal_years WHERE entity_id = ? AND ? BETWEEN start_date AND end_date LIMIT 1", [$entityId, date('Y-m-d')])->fetch();
        if (!$fy) throw new \Exception('No active fiscal year');

        $seq = $this->db->query("SELECT * FROM voucher_sequences WHERE entity_id = ? AND voucher_type_id = ? AND fiscal_year_id = ?", [$entityId, $voucherTypeId, $fy->id])->fetch();

        if (!$seq) {
            $vt = $this->db->query("SELECT short_name FROM voucher_types WHERE id = ?", [$voucherTypeId])->fetch();
            $prefix = $vt->short_name . '-' . date('y') . '-';
            $this->db->query("INSERT INTO voucher_sequences (entity_id, voucher_type_id, fiscal_year_id, last_number, prefix, format, padding_length, reset_period, description) VALUES (?, ?, ?, 1, ?, '{PREFIX}{NUMBER}{SUFFIX}', 4, 'YEARLY', ?)", [$entityId, $voucherTypeId, $fy->id, $prefix, $vt->short_name . ' (API)']);
            return $prefix . '0001';
        }

        $next = $seq->last_number + 1;
        $this->db->query("UPDATE voucher_sequences SET last_number = ? WHERE id = ?", [$next, $seq->id]);

        $num = str_pad($next, $seq->padding_length, '0', STR_PAD_LEFT);
        return str_replace(['{PREFIX}', '{NUMBER}', '{SUFFIX}'], [$seq->prefix, $num, $seq->suffix ?? ''], $seq->format);
    }

    public function postVoucher($id)
    {
        $input = $this->getJsonInput();
        $entityId = $_REQUEST['api_entity_id'] ?? $this->getQuery('entity_id') ?? $input['entity_id'] ?? 0;
        if (!$entityId) $this->error('Entity ID is required');

        $voucher = $this->db->query("SELECT * FROM vouchers WHERE id = ? AND entity_id = ?", [$id, $entityId])->fetch();
        if (!$voucher) $this->error('Voucher not found', 404);
        if ($voucher->status !== 'DRAFT') $this->error('Voucher is already ' . $voucher->status);

        $lines = $this->db->query("SELECT * FROM voucher_lines WHERE voucher_id = ?", [$id])->fetchAll();

        $this->db->beginTransaction();
        try {
            foreach ($lines as $line) {
                $this->db->query("
                    INSERT INTO ledger_entries (entity_id, voucher_id, account_id, entry_date,
                        fiscal_year_id, period_id,
                        debit_amount, credit_amount, base_debit, base_credit,
                        currency_code, exchange_rate, narration)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'INR', 1, ?)
                ", [$entityId, $id, $line->account_id, $voucher->voucher_date,
                    $voucher->fiscal_year_id, $voucher->accounting_period_id,
                    $line->debit_amount, $line->credit_amount,
                    $line->base_debit, $line->base_credit,
                    $voucher->narration]);
            }

            $this->db->query("UPDATE vouchers SET status = 'POSTED' WHERE id = ?", [$id]);
            $this->db->commit();
            $this->success(['id' => $id], 'Voucher posted');
        } catch (\Exception $e) {
            $this->db->rollback();
            $this->error('Failed to post: ' . $e->getMessage(), 500);
        }
    }
}
