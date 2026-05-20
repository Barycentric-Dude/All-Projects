<?php
class TenantController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index() {
        $societyId = Auth::societyId();
        $where = Auth::checkRole(['super_admin']) ? '1=1' : 't.society_id = :sid';
        $params = Auth::checkRole(['super_admin']) ? [] : ['sid' => $societyId];

        $tenants = $this->db->fetchAll(
            "SELECT t.*, f.flat_number, w.wing_name, o.owner_name 
             FROM tenants t LEFT JOIN flats f ON t.flat_id = f.id 
             LEFT JOIN wings w ON f.wing_id = w.id 
             LEFT JOIN owners o ON t.owner_id = o.id 
             WHERE {$where} ORDER BY t.created_at DESC", $params
        );
        $this->render('tenant.index', ['tenants' => $tenants]);
    }

    public function create() {
        $societyId = Auth::societyId();
        if (Auth::checkRole(['flat_owner'])) {
            $owner = $this->db->fetch("SELECT * FROM owners WHERE society_id = :sid AND is_current = 1 LIMIT 1", ['sid' => $societyId]);
            $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.id = :fid", ['fid' => $owner['flat_id'] ?? 0]);
        } else {
            $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid AND f.occupancy_status != 'tenant'", ['sid' => $societyId]);
        }
        $owners = $this->db->fetchAll("SELECT * FROM owners WHERE society_id = :sid AND is_current = 1", ['sid' => $societyId]);
        $this->render('tenant.form', ['tenant' => null, 'flats' => $flats, 'owners' => $owners]);
    }

    public function store() {
        $societyId = Auth::societyId();
        $flatId = $this->getPost('flat_id');

        $data = [
            'society_id' => $societyId,
            'flat_id' => $flatId,
            'owner_id' => $this->getPost('owner_id') ?: null,
            'tenant_name' => $this->getPost('tenant_name'),
            'mobile' => $this->getPost('mobile'),
            'email' => $this->getPost('email'),
            'aadhaar_no' => $this->getPost('aadhaar_no'),
            'family_members' => $this->getPost('family_members', 0),
            'rental_start_date' => $this->getPost('rental_start_date'),
            'rental_end_date' => $this->getPost('rental_end_date'),
            'monthly_rent' => $this->getPost('monthly_rent', 0),
            'status' => Auth::checkRole(['flat_owner']) ? 'pending' : 'active',
        ];

        $agreement = $this->uploadFile($this->getFile('agreement_file'), 'agreements');
        if ($agreement) $data['agreement_file'] = $agreement;

        $this->db->insert('tenants', $data);
        $this->db->update('flats', ['occupancy_status' => 'tenant'], 'id = :id', ['id' => $flatId]);

        // Auto-create tenant user
        $tenantRole = $this->db->fetch("SELECT id FROM roles WHERE role_slug = 'tenant'");
        $existingUser = $this->db->fetch("SELECT id FROM users WHERE username = :u", ['u' => 'TEN' . $flatId]);
        if (!$existingUser) {
            $this->db->insert('users', [
                'society_id' => $societyId,
                'role_id' => $tenantRole['id'],
                'username' => 'TEN' . $flatId,
                'password' => password_hash('tenant@123', PASSWORD_DEFAULT),
                'email' => $this->getPost('email'),
                'mobile' => $this->getPost('mobile'),
                'full_name' => $this->getPost('tenant_name'),
                'is_active' => 1,
            ]);
        }

        $this->setFlash('success', 'Tenant added. Tenant login: TEN' . $flatId . ' / tenant@123');
        $this->redirect('tenants');
    }

    public function edit($id) {
        $tenant = $this->db->fetch("SELECT * FROM tenants WHERE id = :id", ['id' => $id]);
        if (!$tenant) { $this->setFlash('error', 'Tenant not found'); $this->redirect('tenants'); }
        $societyId = Auth::societyId();
        $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid", ['sid' => $societyId]);
        $owners = $this->db->fetchAll("SELECT * FROM owners WHERE society_id = :sid AND is_current = 1", ['sid' => $societyId]);
        $this->render('tenant.form', ['tenant' => $tenant, 'flats' => $flats, 'owners' => $owners]);
    }

    public function update($id) {
        $data = [
            'tenant_name' => $this->getPost('tenant_name'),
            'mobile' => $this->getPost('mobile'),
            'email' => $this->getPost('email'),
            'aadhaar_no' => $this->getPost('aadhaar_no'),
            'family_members' => $this->getPost('family_members', 0),
            'rental_start_date' => $this->getPost('rental_start_date'),
            'rental_end_date' => $this->getPost('rental_end_date'),
            'monthly_rent' => $this->getPost('monthly_rent', 0),
            'status' => $this->getPost('status', 'active'),
        ];
        $agreement = $this->uploadFile($this->getFile('agreement_file'), 'agreements');
        if ($agreement) $data['agreement_file'] = $agreement;

        $this->db->update('tenants', $data, 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Tenant updated');
        $this->redirect('tenants');
    }

    public function approve($id) {
        Auth::requireRole(['super_admin', 'chairman', 'secretary']);
        $this->db->update('tenants', ['status' => 'active', 'approved_by' => Auth::userId(), 'approved_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]);
        $tenant = $this->db->fetch("SELECT * FROM tenants WHERE id = :id", ['id' => $id]);
        if ($tenant) {
            $this->db->update('flats', ['occupancy_status' => 'tenant'], 'id = :id', ['id' => $tenant['flat_id']]);
        }
        $this->setFlash('success', 'Tenant approved');
        $this->redirect('tenants');
    }

    public function delete($id) {
        $this->db->update('tenants', ['status' => 'inactive'], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Tenant deactivated');
        $this->redirect('tenants');
    }
}
