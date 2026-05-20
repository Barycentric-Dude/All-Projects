<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $search = $this->getQuery('search');

        $where = "c.entity_id = ?";
        $params = [$entityId];

        if ($search) {
            $where .= " AND (c.customer_name LIKE ? OR c.customer_code LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $customers = $this->db->query("
            SELECT c.*, cg.name as group_name
            FROM customers c
            LEFT JOIN customer_groups cg ON c.customer_group_id = cg.id
            WHERE {$where}
            ORDER BY c.customer_name
        ", $params)->fetchAll();

        $this->render('customers.index', ['customers' => $customers, 'search' => $search]);
    }

    public function create()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $groups = $this->db->query("SELECT * FROM customer_groups WHERE is_active = 1")->fetchAll();
        $accounts = $this->db->query("SELECT id, account_code, account_name FROM chart_of_accounts WHERE entity_id = ? AND is_active = 1 AND account_code LIKE '12%' ORDER BY account_code", [$entityId])->fetchAll();

        $this->render('customers.form', ['customer' => null, 'groups' => $groups, 'accounts' => $accounts]);
    }

    public function store()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $customerCode = $this->getPost('customer_code');

        if (!$customerCode) {
            $customerCode = 'CUST-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        }

        $accountId = $this->getPost('account_id');
        if (!$accountId) {
            $accountId = $this->db->query("SELECT id FROM chart_of_accounts WHERE entity_id = ? AND account_code = '1201'", [$entityId])->fetch()->id ?? null;
        }

        $this->db->query("INSERT INTO customers (entity_id, customer_code, customer_name, customer_group_id, contact_person, email, phone, mobile, gst_number, pan_number, billing_address, shipping_address, city, state, country, pincode, credit_limit, credit_days, opening_balance, currency, is_active, account_id, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
            $entityId, $customerCode, $this->getPost('customer_name'), $this->getPost('customer_group_id') ?: null,
            $this->getPost('contact_person'), $this->getPost('email'), $this->getPost('phone'),
            $this->getPost('mobile'), $this->getPost('gst_number'), $this->getPost('pan_number'),
            $this->getPost('billing_address'), $this->getPost('shipping_address'),
            $this->getPost('city'), $this->getPost('state'), $this->getPost('country', 'India'),
            $this->getPost('pincode'), $this->getPost('credit_limit', 0), $this->getPost('credit_days', 0),
            $this->getPost('opening_balance', 0), $this->getPost('currency', 'INR'),
            $this->getPost('is_active', 1), $accountId, Auth::getInstance()->id(),
        ]);

        $this->setFlash('success', 'Customer created successfully');
        $this->redirect('/customers');
    }

    public function edit($id)
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $customer = $this->db->query("SELECT * FROM customers WHERE id = ? AND entity_id = ?", [$id, $entityId])->fetch();

        if (!$customer) {
            $this->setFlash('error', 'Customer not found');
            $this->redirect('/customers');
        }

        $groups = $this->db->query("SELECT * FROM customer_groups WHERE is_active = 1")->fetchAll();
        $accounts = $this->db->query("SELECT id, account_code, account_name FROM chart_of_accounts WHERE entity_id = ? AND is_active = 1 AND account_code LIKE '12%' ORDER BY account_code", [$entityId])->fetchAll();

        $this->render('customers.form', ['customer' => $customer, 'groups' => $groups, 'accounts' => $accounts]);
    }

    public function update($id)
    {
        $this->db->query("UPDATE customers SET customer_name=?, customer_group_id=?, contact_person=?, email=?, phone=?, mobile=?, gst_number=?, pan_number=?, billing_address=?, shipping_address=?, city=?, state=?, country=?, pincode=?, credit_limit=?, credit_days=?, is_active=?, account_id=? WHERE id=?", [
            $this->getPost('customer_name'), $this->getPost('customer_group_id') ?: null,
            $this->getPost('contact_person'), $this->getPost('email'), $this->getPost('phone'),
            $this->getPost('mobile'), $this->getPost('gst_number'), $this->getPost('pan_number'),
            $this->getPost('billing_address'), $this->getPost('shipping_address'),
            $this->getPost('city'), $this->getPost('state'), $this->getPost('country', 'India'),
            $this->getPost('pincode'), $this->getPost('credit_limit', 0), $this->getPost('credit_days', 0),
            $this->getPost('is_active', 1), $this->getPost('account_id'), $id,
        ]);

        $this->setFlash('success', 'Customer updated successfully');
        $this->redirect('/customers');
    }

    public function delete($id)
    {
        $this->db->query("DELETE FROM customers WHERE id = ?", [$id]);
        $this->setFlash('success', 'Customer deleted');
        $this->redirect('/customers');
    }
}
