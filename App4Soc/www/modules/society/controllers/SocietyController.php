<?php
class SocietyController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['super_admin']);
    }

    public function index() {
        $societies = $this->db->fetchAll("SELECT * FROM societies ORDER BY created_at DESC");
        $this->render('society.index', ['societies' => $societies]);
    }

    public function create() {
        $this->render('society.form', ['society' => null]);
    }

    public function store() {
        $data = [
            'society_code' => $this->getPost('society_code'),
            'society_name' => $this->getPost('society_name'),
            'registration_no' => $this->getPost('registration_no'),
            'address' => $this->getPost('address'),
            'city' => $this->getPost('city'),
            'state' => $this->getPost('state'),
            'pincode' => $this->getPost('pincode'),
            'contact_no' => $this->getPost('contact_no'),
            'email' => $this->getPost('email'),
            'no_of_buildings' => $this->getPost('no_of_buildings', 1),
            'total_flats' => $this->getPost('total_flats', 0),
            'bank_name' => $this->getPost('bank_name'),
            'bank_account' => $this->getPost('bank_account'),
            'bank_ifsc' => $this->getPost('bank_ifsc'),
            'gst_no' => $this->getPost('gst_no'),
            'pan_no' => $this->getPost('pan_no'),
            'billing_cycle' => $this->getPost('billing_cycle', 'monthly'),
            'currency' => $this->getPost('currency', 'INR'),
        ];

        $logo = $this->uploadFile($this->getFile('logo'), 'logos');
        if ($logo) $data['logo'] = $logo;

        $this->db->insert('societies', $data);
        $this->setFlash('success', 'Society created successfully');
        $this->redirect('societies');
    }

    public function edit($id) {
        $society = $this->db->fetch("SELECT * FROM societies WHERE id = :id", ['id' => $id]);
        if (!$society) { $this->setFlash('error', 'Society not found'); $this->redirect('societies'); }
        $this->render('society.form', ['society' => $society]);
    }

    public function update($id) {
        $data = [
            'society_code' => $this->getPost('society_code'),
            'society_name' => $this->getPost('society_name'),
            'registration_no' => $this->getPost('registration_no'),
            'address' => $this->getPost('address'),
            'city' => $this->getPost('city'),
            'state' => $this->getPost('state'),
            'pincode' => $this->getPost('pincode'),
            'contact_no' => $this->getPost('contact_no'),
            'email' => $this->getPost('email'),
            'no_of_buildings' => $this->getPost('no_of_buildings', 1),
            'total_flats' => $this->getPost('total_flats', 0),
            'bank_name' => $this->getPost('bank_name'),
            'bank_account' => $this->getPost('bank_account'),
            'bank_ifsc' => $this->getPost('bank_ifsc'),
            'gst_no' => $this->getPost('gst_no'),
            'pan_no' => $this->getPost('pan_no'),
            'billing_cycle' => $this->getPost('billing_cycle', 'monthly'),
            'currency' => $this->getPost('currency', 'INR'),
            'status' => $this->getPost('status', 'active'),
        ];

        $logo = $this->uploadFile($this->getFile('logo'), 'logos');
        if ($logo) $data['logo'] = $logo;

        $this->db->update('societies', $data, 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Society updated successfully');
        $this->redirect('societies');
    }

    public function delete($id) {
        $this->db->delete('societies', 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Society deleted');
        $this->redirect('societies');
    }

    public function view($id) {
        $society = $this->db->fetch("SELECT * FROM societies WHERE id = :id", ['id' => $id]);
        if (!$society) { $this->setFlash('error', 'Society not found'); $this->redirect('societies'); }
        $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid", ['sid' => $id]);
        $users = $this->db->fetchAll("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.society_id = :sid", ['sid' => $id]);
        $stats = [
            'flats' => count($flats),
            'users' => count($users),
            'owners' => $this->db->fetch("SELECT COUNT(DISTINCT flat_id) as c FROM owners WHERE society_id = :sid", ['sid' => $id])['c'],
            'tenants' => $this->db->fetch("SELECT COUNT(*) as c FROM tenants WHERE society_id = :sid AND status = 'active'", ['sid' => $id])['c'],
        ];
        $this->render('society.view', ['society' => $society, 'flats' => $flats, 'users' => $users, 'stats' => $stats]);
    }
}
