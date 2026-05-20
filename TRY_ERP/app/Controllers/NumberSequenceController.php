<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class NumberSequenceController extends Controller
{
    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $entity = Auth::getInstance()->getCurrentEntity();

        $sequences = $this->db->query("
            SELECT vs.*, vt.name as voucher_type_name, vt.short_name,
                   fy.name as fiscal_year_name
            FROM voucher_sequences vs
            JOIN voucher_types vt ON vs.voucher_type_id = vt.id
            JOIN fiscal_years fy ON vs.fiscal_year_id = fy.id
            WHERE vs.entity_id = ?
            ORDER BY vt.name, fy.start_date DESC
        ", [$entityId])->fetchAll();

        $this->render('settings.number-sequences', [
            'sequences' => $sequences,
            'entityId' => $entityId,
            'entity' => $entity,
        ]);
    }

    public function create()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();

        $voucherTypes = $this->db->query("SELECT * FROM voucher_types WHERE is_active = 1")->fetchAll();
        $fiscalYears = $this->db->query("
            SELECT id, name FROM fiscal_years WHERE entity_id = ? ORDER BY start_date DESC
        ", [$entityId])->fetchAll();

        $this->render('settings.number-sequence-form', [
            'seq' => null,
            'voucherTypes' => $voucherTypes,
            'fiscalYears' => $fiscalYears,
            'entityId' => $entityId,
        ]);
    }

    public function store()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $voucherTypeId = $this->getPost('voucher_type_id');
        $fiscalYearId = $this->getPost('fiscal_year_id');

        // Check duplicate
        $existing = $this->db->query("SELECT id FROM voucher_sequences WHERE entity_id = ? AND voucher_type_id = ? AND fiscal_year_id = ?", [$entityId, $voucherTypeId, $fiscalYearId])->fetch();
        if ($existing) {
            $this->setFlash('error', 'Sequence already exists for this voucher type and fiscal year');
            $this->back();
        }

        $this->db->query("INSERT INTO voucher_sequences (entity_id, voucher_type_id, fiscal_year_id, prefix, suffix, format, padding_length, reset_period, last_number, description, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
            $entityId, $voucherTypeId, $fiscalYearId,
            $this->getPost('prefix', ''),
            $this->getPost('suffix', ''),
            $this->getPost('format', '{PREFIX}{NUMBER}{SUFFIX}'),
            $this->getPost('padding_length', 4),
            $this->getPost('reset_period', 'YEARLY'),
            $this->getPost('last_number', 0),
            $this->getPost('description'),
            $this->getPost('is_active', 1),
        ]);

        $this->setFlash('success', 'Number sequence created');
        $this->redirect('/settings/number-sequences');
    }

    public function edit($id)
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $seq = $this->db->query("
            SELECT vs.*, vt.name as voucher_type_name
            FROM voucher_sequences vs
            JOIN voucher_types vt ON vs.voucher_type_id = vt.id
            WHERE vs.id = ? AND vs.entity_id = ?
        ", [$id, $entityId])->fetch();

        if (!$seq) {
            $this->setFlash('error', 'Sequence not found');
            $this->redirect('/settings/number-sequences');
        }

        $fiscalYears = $this->db->query("SELECT id, name FROM fiscal_years WHERE entity_id = ? ORDER BY start_date DESC", [$entityId])->fetchAll();

        $this->render('settings.number-sequence-form', [
            'seq' => $seq,
            'voucherTypes' => null,
            'fiscalYears' => $fiscalYears,
            'entityId' => $entityId,
        ]);
    }

    public function update($id)
    {
        $this->db->query("UPDATE voucher_sequences SET prefix=?, suffix=?, format=?, padding_length=?, reset_period=?, last_number=?, description=?, is_active=? WHERE id=?", [
            $this->getPost('prefix', ''),
            $this->getPost('suffix', ''),
            $this->getPost('format', '{PREFIX}{NUMBER}{SUFFIX}'),
            $this->getPost('padding_length', 4),
            $this->getPost('reset_period', 'YEARLY'),
            $this->getPost('last_number', 0),
            $this->getPost('description'),
            $this->getPost('is_active', 1),
            $id,
        ]);

        $this->setFlash('success', 'Number sequence updated');
        $this->redirect('/settings/number-sequences');
    }

    public function preview()
    {
        $prefix = $this->getPost('prefix', '');
        $suffix = $this->getPost('suffix', '');
        $format = $this->getPost('format', '{PREFIX}{NUMBER}{SUFFIX}');
        $padding = (int)$this->getPost('padding_length', 4);
        $lastNumber = (int)$this->getPost('last_number', 0);
        $nextNumber = $lastNumber + 1;

        $number = str_pad($nextNumber, $padding, '0', STR_PAD_LEFT);
        $result = str_replace(['{PREFIX}', '{NUMBER}', '{SUFFIX}'], [$prefix, $number, $suffix], $format);

        // Show last 5
        $samples = [];
        for ($i = max(1, $nextNumber - 4); $i <= $nextNumber; $i++) {
            $n = str_pad($i, $padding, '0', STR_PAD_LEFT);
            $samples[] = str_replace(['{PREFIX}', '{NUMBER}', '{SUFFIX}'], [$prefix, $n, $suffix], $format);
        }

        $this->json([
            'next' => $result,
            'samples' => $samples,
            'nextNumber' => $nextNumber,
        ]);
    }
}
