<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class VendorController extends Controller
{
    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $search = $this->getQuery('search');

        $where = "v.entity_id = ?";
        $params = [$entityId];

        if ($search) {
            $where .= " AND (v.vendor_name LIKE ? OR v.vendor_code LIKE ? OR v.email LIKE ? OR v.phone LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $vendors = $this->db->query("
            SELECT v.*, vg.name as group_name
            FROM vendors v
            LEFT JOIN vendor_groups vg ON v.vendor_group_id = vg.id
            WHERE {$where}
            ORDER BY v.vendor_name
        ", $params)->fetchAll();

        $this->render('vendors.index', ['vendors' => $vendors, 'search' => $search]);
    }

    public function create()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $groups = $this->db->query("SELECT * FROM vendor_groups WHERE is_active = 1")->fetchAll();
        $accounts = $this->db->query("SELECT id, account_code, account_name FROM chart_of_accounts WHERE entity_id = ? AND is_active = 1 AND account_code LIKE '21%' ORDER BY account_code", [$entityId])->fetchAll();

        $this->render('vendors.form', ['vendor' => null, 'groups' => $groups, 'accounts' => $accounts]);
    }

    public function store()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $vendorCode = $this->getPost('vendor_code');
        if (!$vendorCode) {
            $vendorCode = 'VEND-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        }

        $accountId = $this->getPost('account_id');
        if (!$accountId) {
            $accountId = $this->db->query("SELECT id FROM chart_of_accounts WHERE entity_id = ? AND account_code = '2101'", [$entityId])->fetch()->id ?? null;
        }

        $this->db->query("INSERT INTO vendors (entity_id, vendor_code, vendor_name, vendor_group_id, contact_person, email, phone, mobile, gst_number, pan_number, address, city, state, country, pincode, payment_terms, opening_balance, currency, is_active, account_id, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
            $entityId, $vendorCode, $this->getPost('vendor_name'), $this->getPost('vendor_group_id') ?: null,
            $this->getPost('contact_person'), $this->getPost('email'), $this->getPost('phone'),
            $this->getPost('mobile'), $this->getPost('gst_number'), $this->getPost('pan_number'),
            $this->getPost('address'), $this->getPost('city'), $this->getPost('state'),
            $this->getPost('country', 'India'), $this->getPost('pincode'),
            $this->getPost('payment_terms'), $this->getPost('opening_balance', 0),
            $this->getPost('currency', 'INR'), $this->getPost('is_active', 1),
            $accountId, Auth::getInstance()->id(),
        ]);

        $this->setFlash('success', 'Vendor created successfully');
        $this->redirect('/vendors');
    }

    public function edit($id)
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $vendor = $this->db->query("SELECT * FROM vendors WHERE id = ? AND entity_id = ?", [$id, $entityId])->fetch();
        if (!$vendor) { $this->setFlash('error', 'Vendor not found'); $this->redirect('/vendors'); }

        $groups = $this->db->query("SELECT * FROM vendor_groups WHERE is_active = 1")->fetchAll();
        $accounts = $this->db->query("SELECT id, account_code, account_name FROM chart_of_accounts WHERE entity_id = ? AND is_active = 1 AND account_code LIKE '21%' ORDER BY account_code", [$entityId])->fetchAll();

        $this->render('vendors.form', ['vendor' => $vendor, 'groups' => $groups, 'accounts' => $accounts]);
    }

    public function update($id)
    {
        $this->db->query("UPDATE vendors SET vendor_name=?, vendor_group_id=?, contact_person=?, email=?, phone=?, mobile=?, gst_number=?, pan_number=?, address=?, city=?, state=?, country=?, pincode=?, payment_terms=?, is_active=?, account_id=? WHERE id=?", [
            $this->getPost('vendor_name'), $this->getPost('vendor_group_id') ?: null,
            $this->getPost('contact_person'), $this->getPost('email'), $this->getPost('phone'),
            $this->getPost('mobile'), $this->getPost('gst_number'), $this->getPost('pan_number'),
            $this->getPost('address'), $this->getPost('city'), $this->getPost('state'),
            $this->getPost('country', 'India'), $this->getPost('pincode'),
            $this->getPost('payment_terms'), $this->getPost('is_active', 1),
            $this->getPost('account_id'), $id,
        ]);

        $this->setFlash('success', 'Vendor updated successfully');
        $this->redirect('/vendors');
    }

    public function delete($id)
    {
        $this->db->query("DELETE FROM vendors WHERE id = ?", [$id]);
        $this->setFlash('success', 'Vendor deleted');
        $this->redirect('/vendors');
    }
}
