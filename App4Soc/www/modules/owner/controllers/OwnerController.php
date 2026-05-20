<?php
class OwnerController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['super_admin', 'secretary', 'chairman']);
    }

    public function index() {
        $societyId = Auth::societyId();
        $where = Auth::checkRole(['super_admin']) ? '1=1' : 'o.society_id = :sid';
        $params = Auth::checkRole(['super_admin']) ? [] : ['sid' => $societyId];

        $owners = $this->db->fetchAll(
            "SELECT o.*, f.flat_number, w.wing_name FROM owners o 
             LEFT JOIN flats f ON o.flat_id = f.id 
             LEFT JOIN wings w ON f.wing_id = w.id 
             WHERE {$where} AND o.is_current = 1 ORDER BY o.owner_name", $params
        );
        $this->render('owner.index', ['owners' => $owners]);
    }

    public function create() {
        $societyId = Auth::societyId();
        $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid AND f.occupancy_status != 'owner'", ['sid' => $societyId]);
        $selectedFlat = $this->getQuery('flat_id');
        $this->render('owner.form', ['owner' => null, 'flats' => $flats, 'selectedFlat' => $selectedFlat]);
    }

    public function store() {
        $societyId = Auth::societyId();
        $flatId = $this->getPost('flat_id');

        $data = [
            'society_id' => $societyId,
            'flat_id' => $flatId,
            'owner_name' => $this->getPost('owner_name'),
            'mobile' => $this->getPost('mobile'),
            'email' => $this->getPost('email'),
            'aadhaar_no' => $this->getPost('aadhaar_no'),
            'pan_no' => $this->getPost('pan_no'),
            'family_members' => $this->getPost('family_members', 0),
            'emergency_contact' => $this->getPost('emergency_contact'),
            'occupation' => $this->getPost('occupation'),
            'purchase_date' => $this->getPost('purchase_date'),
            'is_current' => 1,
        ];

        $photo = $this->uploadFile($this->getFile('photo'), 'owners');
        if ($photo) $data['photo'] = $photo;

        $this->db->insert('owners', $data);
        // Update flat occupancy
        $this->db->update('flats', ['occupancy_status' => 'owner', 'ownership_status' => 'owned'], 'id = :id', ['id' => $flatId]);

        // Auto-create user for owner
        $existingUser = $this->db->fetch("SELECT id FROM users WHERE username = :u", ['u' => 'OWN' . $flatId]);
        if (!$existingUser) {
            $ownerRole = $this->db->fetch("SELECT id FROM roles WHERE role_slug = 'flat_owner'");
            $this->db->insert('users', [
                'society_id' => $societyId,
                'role_id' => $ownerRole['id'],
                'username' => 'OWN' . $flatId,
                'password' => password_hash('owner@123', PASSWORD_DEFAULT),
                'email' => $this->getPost('email'),
                'mobile' => $this->getPost('mobile'),
                'full_name' => $this->getPost('owner_name'),
                'is_active' => 1,
            ]);
        }

        $this->setFlash('success', 'Owner added successfully. Owner login: OWN' . $flatId . ' / owner@123');
        $this->redirect('owners');
    }

    public function edit($id) {
        $owner = $this->db->fetch("SELECT * FROM owners WHERE id = :id", ['id' => $id]);
        if (!$owner) { $this->setFlash('error', 'Owner not found'); $this->redirect('owners'); }
        $societyId = Auth::societyId();
        $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid", ['sid' => $societyId]);
        $this->render('owner.form', ['owner' => $owner, 'flats' => $flats, 'selectedFlat' => $owner['flat_id']]);
    }

    public function update($id) {
        $data = [
            'owner_name' => $this->getPost('owner_name'),
            'mobile' => $this->getPost('mobile'),
            'email' => $this->getPost('email'),
            'aadhaar_no' => $this->getPost('aadhaar_no'),
            'pan_no' => $this->getPost('pan_no'),
            'family_members' => $this->getPost('family_members', 0),
            'emergency_contact' => $this->getPost('emergency_contact'),
            'occupation' => $this->getPost('occupation'),
            'purchase_date' => $this->getPost('purchase_date'),
        ];
        $photo = $this->uploadFile($this->getFile('photo'), 'owners');
        if ($photo) $data['photo'] = $photo;

        $this->db->update('owners', $data, 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Owner updated');
        $this->redirect('owners');
    }

    public function delete($id) {
        $this->db->update('owners', ['is_current' => 0], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Owner removed');
        $this->redirect('owners');
    }

    public function view($id) {
        $owner = $this->db->fetch(
            "SELECT o.*, f.flat_number, w.wing_name, f.built_up_area FROM owners o 
             LEFT JOIN flats f ON o.flat_id = f.id LEFT JOIN wings w ON f.wing_id = w.id WHERE o.id = :id", ['id' => $id]
        );
        if (!$owner) { $this->setFlash('error', 'Owner not found'); $this->redirect('owners'); }
        $vehicles = $this->db->fetchAll("SELECT * FROM owner_vehicles WHERE owner_id = :oid", ['oid' => $id]);
        $tenants = $this->db->fetchAll("SELECT * FROM tenants WHERE flat_id = :fid AND status = 'active'", ['fid' => $owner['flat_id']]);
        $bills = $this->db->fetchAll("SELECT * FROM maintenance_bills WHERE flat_id = :fid ORDER BY bill_month DESC LIMIT 6", ['fid' => $owner['flat_id']]);
        $this->render('owner.view', ['owner' => $owner, 'vehicles' => $vehicles, 'tenants' => $tenants, 'bills' => $bills]);
    }
}
