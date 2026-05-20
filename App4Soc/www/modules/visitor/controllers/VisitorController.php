<?php
class VisitorController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['super_admin', 'security', 'secretary']);
    }

    public function index() {
        $societyId = Auth::societyId();
        $visitors = $this->db->fetchAll(
            "SELECT v.*, f.flat_number, w.wing_name FROM visitors v 
             LEFT JOIN flats f ON v.flat_id = f.id LEFT JOIN wings w ON f.wing_id = w.id 
             WHERE v.society_id = :sid ORDER BY v.created_at DESC LIMIT 100",
            ['sid' => $societyId]
        );
        $this->render('visitor.index', ['visitors' => $visitors]);
    }

    public function create() {
        $societyId = Auth::societyId();
        $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid", ['sid' => $societyId]);
        $this->render('visitor.form', ['flats' => $flats]);
    }

    public function store() {
        $societyId = Auth::societyId();
        $this->db->insert('visitors', [
            'society_id' => $societyId,
            'visitor_name' => $this->getPost('visitor_name'),
            'contact_no' => $this->getPost('contact_no'),
            'flat_id' => $this->getPost('flat_id') ?: null,
            'purpose' => $this->getPost('purpose'),
            'vehicle_no' => $this->getPost('vehicle_no'),
            'person_to_meet' => $this->getPost('person_to_meet'),
            'entry_time' => $this->getPost('entry_time', date('Y-m-d H:i:s')),
            'pass_no' => 'PASS-' . date('Ymd') . '-' . rand(100, 999),
            'remarks' => $this->getPost('remarks'),
            'created_by' => Auth::userId(),
        ]);
        $this->setFlash('success', 'Visitor entry recorded');
        $this->redirect('visitors');
    }

    public function markExit($id) {
        $this->db->update('visitors', ['exit_time' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Visitor exit marked');
        $this->redirect('visitors');
    }

    public function parcels() {
        $societyId = Auth::societyId();
        $parcels = $this->db->fetchAll(
            "SELECT p.*, f.flat_number, w.wing_name, u.full_name as received_by_name 
             FROM parcels p LEFT JOIN flats f ON p.flat_id = f.id 
             LEFT JOIN wings w ON f.wing_id = w.id 
             LEFT JOIN users u ON p.received_by = u.id 
             WHERE p.society_id = :sid ORDER BY p.created_at DESC LIMIT 100",
            ['sid' => $societyId]
        );
        $this->render('visitor.parcels', ['parcels' => $parcels]);
    }

    public function createParcel() {
        $societyId = Auth::societyId();
        $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid", ['sid' => $societyId]);
        $this->render('visitor.parcel_form', ['flats' => $flats]);
    }

    public function storeParcel() {
        $societyId = Auth::societyId();
        $this->db->insert('parcels', [
            'society_id' => $societyId,
            'flat_id' => $this->getPost('flat_id') ?: null,
            'courier_company' => $this->getPost('courier_company'),
            'tracking_no' => $this->getPost('tracking_no'),
            'received_by' => Auth::userId(),
            'recipient_name' => $this->getPost('recipient_name'),
            'received_at' => date('Y-m-d H:i:s'),
        ]);
        $this->setFlash('success', 'Parcel recorded');
        $this->redirect('parcels');
    }

    public function deliverParcel($id) {
        $this->db->update('parcels', ['status' => 'delivered', 'delivered_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Parcel marked as delivered');
        $this->redirect('parcels');
    }
}
