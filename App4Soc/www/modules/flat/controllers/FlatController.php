<?php
class FlatController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['super_admin', 'secretary', 'chairman']);
    }

    public function index() {
        $societyId = Auth::societyId();
        $where = Auth::checkRole(['super_admin']) ? '1=1' : 'f.society_id = :sid';
        $params = Auth::checkRole(['super_admin']) ? [] : ['sid' => $societyId];

        $flats = $this->db->fetchAll(
            "SELECT f.*, w.wing_name, ft.type_name,
             (SELECT o.owner_name FROM owners o WHERE o.flat_id = f.id AND o.is_current = 1 LIMIT 1) as owner_name
             FROM flats f LEFT JOIN wings w ON f.wing_id = w.id 
             LEFT JOIN flat_types ft ON f.flat_type_id = ft.id 
             WHERE {$where} ORDER BY f.flat_number",
            $params
        );
        $wings = $this->db->fetchAll("SELECT * FROM wings WHERE society_id = :sid", ['sid' => $societyId]);
        $flatTypes = $this->db->fetchAll("SELECT * FROM flat_types WHERE society_id = :sid", ['sid' => $societyId]);

        $this->render('flat.index', ['flats' => $flats, 'wings' => $wings, 'flatTypes' => $flatTypes]);
    }

    public function create() {
        $societyId = Auth::societyId();
        $wings = $this->db->fetchAll("SELECT * FROM wings WHERE society_id = :sid", ['sid' => $societyId]);
        $flatTypes = $this->db->fetchAll("SELECT * FROM flat_types WHERE society_id = :sid", ['sid' => $societyId]);

        if (empty($wings)) {
            $this->setFlash('info', 'Please create wings/buildings first');
        }
        $this->render('flat.form', ['flat' => null, 'wings' => $wings, 'flatTypes' => $flatTypes]);
    }

    public function store() {
        $societyId = Auth::societyId() ?: $this->getPost('society_id');
        $data = [
            'society_id' => $societyId,
            'wing_id' => $this->getPost('wing_id') ?: null,
            'flat_number' => $this->getPost('flat_number'),
            'floor_number' => $this->getPost('floor_number', 0),
            'flat_type_id' => $this->getPost('flat_type_id') ?: null,
            'built_up_area' => $this->getPost('built_up_area', 0),
            'carpet_area' => $this->getPost('carpet_area', 0),
            'super_built_up_area' => $this->getPost('super_built_up_area', 0),
            'parking_slots' => $this->getPost('parking_slots', 0),
            'water_meter_no' => $this->getPost('water_meter_no'),
            'electric_meter_no' => $this->getPost('electric_meter_no'),
            'occupancy_status' => 'vacant',
        ];

        $this->db->insert('flats', $data);
        $this->setFlash('success', 'Flat created successfully');
        $this->redirect('flats');
    }

    public function edit($id) {
        $flat = $this->db->fetch("SELECT * FROM flats WHERE id = :id", ['id' => $id]);
        if (!$flat) { $this->setFlash('error', 'Flat not found'); $this->redirect('flats'); }
        $societyId = Auth::societyId() ?: $flat['society_id'];
        $wings = $this->db->fetchAll("SELECT * FROM wings WHERE society_id = :sid", ['sid' => $societyId]);
        $flatTypes = $this->db->fetchAll("SELECT * FROM flat_types WHERE society_id = :sid", ['sid' => $societyId]);
        $this->render('flat.form', ['flat' => $flat, 'wings' => $wings, 'flatTypes' => $flatTypes]);
    }

    public function update($id) {
        $data = [
            'wing_id' => $this->getPost('wing_id') ?: null,
            'flat_number' => $this->getPost('flat_number'),
            'floor_number' => $this->getPost('floor_number', 0),
            'flat_type_id' => $this->getPost('flat_type_id') ?: null,
            'built_up_area' => $this->getPost('built_up_area', 0),
            'carpet_area' => $this->getPost('carpet_area', 0),
            'super_built_up_area' => $this->getPost('super_built_up_area', 0),
            'parking_slots' => $this->getPost('parking_slots', 0),
            'water_meter_no' => $this->getPost('water_meter_no'),
            'electric_meter_no' => $this->getPost('electric_meter_no'),
            'occupancy_status' => $this->getPost('occupancy_status', 'vacant'),
        ];
        $this->db->update('flats', $data, 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Flat updated successfully');
        $this->redirect('flats');
    }

    public function delete($id) {
        $this->db->delete('flats', 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Flat deleted');
        $this->redirect('flats');
    }

    public function view($id) {
        $flat = $this->db->fetch(
            "SELECT f.*, w.wing_name, ft.type_name FROM flats f 
             LEFT JOIN wings w ON f.wing_id = w.id 
             LEFT JOIN flat_types ft ON f.flat_type_id = ft.id 
             WHERE f.id = :id", ['id' => $id]
        );
        if (!$flat) { $this->setFlash('error', 'Flat not found'); $this->redirect('flats'); }

        $owner = $this->db->fetch("SELECT * FROM owners WHERE flat_id = :fid AND is_current = 1", ['fid' => $id]);
        $tenant = $this->db->fetch("SELECT * FROM tenants WHERE flat_id = :fid AND status = 'active'", ['fid' => $id]);
        $bills = $this->db->fetchAll("SELECT * FROM maintenance_bills WHERE flat_id = :fid ORDER BY bill_month DESC LIMIT 12", ['fid' => $id]);

        $this->render('flat.view', ['flat' => $flat, 'owner' => $owner, 'tenant' => $tenant, 'bills' => $bills]);
    }
}
