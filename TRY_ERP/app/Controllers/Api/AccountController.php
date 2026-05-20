<?php
namespace App\Controllers\Api;

class AccountController extends ApiController
{
    public function index()
    {
        $entityId = $_REQUEST['api_entity_id'] ?? $this->getQuery('entity_id', 1);

        $accounts = $this->db->query("
            SELECT coa.id, coa.account_code, coa.account_name,
                   at.name as account_type, coa.is_posting,
                   coa.is_bank_account, coa.is_cash_account,
                   COALESCE(SUM(le.debit_amount - le.credit_amount), 0) as balance
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            LEFT JOIN ledger_entries le ON coa.id = le.account_id AND le.entity_id = ?
            WHERE coa.entity_id = ?
            GROUP BY coa.id, coa.account_code, coa.account_name, at.name,
                     coa.is_posting, coa.is_bank_account, coa.is_cash_account
            ORDER BY coa.account_code
        ", [$entityId, $entityId])->fetchAll();

        $this->success($accounts);
    }

    public function show($id)
    {
        $entityId = $_REQUEST['api_entity_id'] ?? $this->getQuery('entity_id', 1);

        $account = $this->db->query("
            SELECT coa.*, at.name as account_type_name
            FROM chart_of_accounts coa
            JOIN account_types at ON coa.account_type_id = at.id
            WHERE coa.id = ? AND coa.entity_id = ?
        ", [$id, $entityId])->fetch();

        if (!$account) {
            $this->error('Account not found', 404);
        }

        $this->success($account);
    }
}
