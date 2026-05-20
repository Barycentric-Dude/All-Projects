<?php
// ============================================================
// TRY ERP - Legal Entity Controller
// ============================================================

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class EntityController extends Controller
{
    public function index()
    {
        $entities = $this->db->query("
            SELECT le.*, COUNT(DISTINCT v.id) as voucher_count,
                   (SELECT COUNT(*) FROM fiscal_years WHERE entity_id = le.id) as fiscal_years_count
            FROM legal_entities le
            LEFT JOIN vouchers v ON le.id = v.entity_id
            GROUP BY le.id
            ORDER BY le.company_name
        ")->fetchAll();

        $this->render('entities.index', ['entities' => $entities]);
    }

    public function select()
    {
        $auth = Auth::getInstance();
        $entities = $this->db->query(
            "SELECT * FROM legal_entities WHERE is_active = 1 ORDER BY company_name"
        )->fetchAll();

        $this->view->setLayout('layouts/login');
        $this->render('entities.select', ['entities' => $entities]);
    }

    public function setEntity()
    {
        $entityId = $this->getPost('entity_id');

        if (!$entityId) {
            $this->setFlash('error', 'Please select an entity');
            $this->back();
        }

        $entity = $this->db->query(
            "SELECT * FROM legal_entities WHERE id = ? AND is_active = 1",
            [$entityId]
        )->fetch();

        if (!$entity) {
            $this->setFlash('error', 'Invalid entity selected');
            $this->back();
        }

        $auth = Auth::getInstance();
        $auth->setCurrentEntity($entityId);

        $this->redirect('/dashboard');
    }

    public function create()
    {
        $this->render('entities.form', ['entity' => null]);
    }

    public function store()
    {
        $data = [
            'company_name' => $this->getPost('company_name'),
            'legal_name' => $this->getPost('legal_name'),
            'registration_number' => $this->getPost('registration_number'),
            'gst_number' => $this->getPost('gst_number'),
            'pan_number' => $this->getPost('pan_number'),
            'tan_number' => $this->getPost('tan_number'),
            'base_currency' => $this->getPost('base_currency', 'INR'),
            'financial_year_start' => $this->getPost('financial_year_start'),
            'financial_year_end' => $this->getPost('financial_year_end'),
            'country' => $this->getPost('country', 'India'),
            'address' => $this->getPost('address'),
            'city' => $this->getPost('city'),
            'state' => $this->getPost('state'),
            'pincode' => $this->getPost('pincode'),
            'phone' => $this->getPost('phone'),
            'email' => $this->getPost('email'),
            'website' => $this->getPost('website'),
            'timezone' => $this->getPost('timezone', 'Asia/Kolkata'),
            'created_by' => Auth::getInstance()->id(),
        ];

        if (!$data['company_name'] || !$data['legal_name']) {
            $this->setFlash('error', 'Company name and legal name are required');
            $this->back();
        }

        $entityId = $this->db->query(
            "INSERT INTO legal_entities (company_name, legal_name, registration_number, gst_number, pan_number,
                tan_number, base_currency, financial_year_start, financial_year_end, country, address, city, state,
                pincode, phone, email, website, timezone, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            array_values($data)
        )->lastInsertId();

        // Create default fiscal year
        $fyStart = $data['financial_year_start'];
        $fyEnd = $data['financial_year_end'];
        $fyName = date('Y', strtotime($fyStart)) . '-' . date('y', strtotime($fyEnd));

        $fyId = $this->db->query(
            "INSERT INTO fiscal_years (entity_id, name, start_date, end_date) VALUES (?, ?, ?, ?)",
            [$entityId, $fyName, $fyStart, $fyEnd]
        )->lastInsertId();

        // Create 12 accounting periods
        $start = new \DateTime($fyStart);
        $end = new \DateTime($fyEnd);
        $interval = new \DateInterval('P1M');

        $periodStart = clone $start;
        while ($periodStart <= $end) {
            $periodEnd = clone $periodStart;
            $periodEnd->modify('last day of this month');

            $this->db->query(
                "INSERT INTO accounting_periods (entity_id, fiscal_year_id, name, start_date, end_date) VALUES (?, ?, ?, ?, ?)",
                [$entityId, $fyId, $periodStart->format('M Y'), $periodStart->format('Y-m-d'), $periodEnd->format('Y-m-d')]
            );

            $periodStart->modify('first day of next month');
        }

        // Create default chart of accounts...
        $this->createDefaultAccounts($entityId);

        $this->setFlash('success', 'Entity created successfully');
        $this->redirect('/entities');
    }

    public function edit($id)
    {
        $entity = $this->db->query("SELECT * FROM legal_entities WHERE id = ?", [$id])->fetch();
        if (!$entity) {
            $this->setFlash('error', 'Entity not found');
            $this->redirect('/entities');
        }

        $this->render('entities.form', ['entity' => $entity]);
    }

    public function update($id)
    {
        $this->db->query("UPDATE legal_entities SET
            company_name = ?, legal_name = ?, registration_number = ?, gst_number = ?,
            pan_number = ?, tan_number = ?, base_currency = ?, country = ?,
            address = ?, city = ?, state = ?, pincode = ?, phone = ?, email = ?,
            website = ?, timezone = ?
            WHERE id = ?", [
            $this->getPost('company_name'),
            $this->getPost('legal_name'),
            $this->getPost('registration_number'),
            $this->getPost('gst_number'),
            $this->getPost('pan_number'),
            $this->getPost('tan_number'),
            $this->getPost('base_currency', 'INR'),
            $this->getPost('country', 'India'),
            $this->getPost('address'),
            $this->getPost('city'),
            $this->getPost('state'),
            $this->getPost('pincode'),
            $this->getPost('phone'),
            $this->getPost('email'),
            $this->getPost('website'),
            $this->getPost('timezone', 'Asia/Kolkata'),
            $id
        ]);

        $this->setFlash('success', 'Entity updated successfully');
        $this->redirect('/entities');
    }

    public function delete($id)
    {
        $this->db->query("UPDATE legal_entities SET is_active = 0 WHERE id = ?", [$id]);
        $this->setFlash('success', 'Entity deactivated');
        $this->redirect('/entities');
    }

    private function createDefaultAccounts($entityId)
    {
        // Asset accounts
        $this->createAccount($entityId, '1000', 'Assets', 1, null, 0);
        $this->createAccount($entityId, '1100', 'Current Assets', 1, 1, 0);
        $this->createAccount($entityId, '1101', 'Cash in Hand', 1, 2, 1, 0, 0, 1);
        $this->createAccount($entityId, '1102', 'Bank Accounts', 1, 2, 0);
        $this->createAccount($entityId, '1103', 'HDFC Bank Current', 1, 4, 1, 1, 0);
        $this->createAccount($entityId, '1104', 'ICICI Bank Savings', 1, 4, 1, 1, 0);
        $this->createAccount($entityId, '1200', 'Accounts Receivable', 1, 2, 0);
        $this->createAccount($entityId, '1201', 'Sundry Debtors', 1, 7, 1);
        $this->createAccount($entityId, '1400', 'Fixed Assets', 1, 1, 0);
        $this->createAccount($entityId, '1401', 'Office Equipment', 1, 9, 1);

        // Liability accounts
        $this->createAccount($entityId, '2000', 'Liabilities', 2, null, 0);
        $this->createAccount($entityId, '2100', 'Current Liabilities', 2, 11, 0);
        $this->createAccount($entityId, '2101', 'Sundry Creditors', 2, 12, 1);
        $this->createAccount($entityId, '2102', 'GST Payable', 2, 12, 1);

        // Equity accounts
        $this->createAccount($entityId, '3000', 'Equity', 3, null, 0);
        $this->createAccount($entityId, '3100', 'Capital Account', 3, 15, 0);
        $this->createAccount($entityId, '3101', 'Owner Capital', 3, 16, 1);
        $this->createAccount($entityId, '3200', 'Current Year Profit/Loss', 3, 15, 1);

        // Income accounts
        $this->createAccount($entityId, '4000', 'Income', 4, null, 0);
        $this->createAccount($entityId, '4100', 'Operating Income', 4, 19, 0);
        $this->createAccount($entityId, '4101', 'Sales Revenue', 4, 20, 1);

        // Expense accounts
        $this->createAccount($entityId, '5000', 'Expenses', 5, null, 0);
        $this->createAccount($entityId, '5100', 'Direct Expenses', 5, 22, 0);
        $this->createAccount($entityId, '5101', 'Cost of Goods Sold', 5, 23, 1);
        $this->createAccount($entityId, '5200', 'Indirect Expenses', 5, 22, 0);
        $this->createAccount($entityId, '5201', 'Salary & Wages', 5, 25, 1);
        $this->createAccount($entityId, '5202', 'Rent Expense', 5, 25, 1);
        $this->createAccount($entityId, '5203', 'Electricity Expense', 5, 25, 1);
        $this->createAccount($entityId, '5204', 'Office Supplies', 5, 25, 1);
        $this->createAccount($entityId, '5205', 'Travel Expense', 5, 25, 1);
        $this->createAccount($entityId, '5206', 'Telephone & Internet', 5, 25, 1);
        $this->createAccount($entityId, '5207', 'Professional Fees', 5, 25, 1);
    }

    private function createAccount($entityId, $code, $name, $typeId, $parentId, $isPosting = 1, $isBank = 0, $isCash = 0)
    {
        $this->db->query(
            "INSERT INTO chart_of_accounts (entity_id, account_code, account_name, account_type_id, parent_id, is_posting, is_bank_account, is_cash_account)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$entityId, $code, $name, $typeId, $parentId, $isPosting, $isBank, $isCash]
        );

        return $this->db->lastInsertId();
    }
}
