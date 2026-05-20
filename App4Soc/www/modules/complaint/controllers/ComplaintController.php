<?php
class ComplaintController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index() {
        $societyId = Auth::societyId();
        $where = Auth::checkRole(['super_admin']) ? '1=1' : 'c.society_id = :sid';
        $params = Auth::checkRole(['super_admin']) ? [] : ['sid' => $societyId];

        if (Auth::checkRole(['flat_owner', 'tenant'])) {
            $where .= " AND c.user_id = :uid";
            $params['uid'] = Auth::userId();
        }

        $complaints = $this->db->fetchAll(
            "SELECT c.*, f.flat_number, w.wing_name, cat.category_name, 
             assigned.full_name as assigned_name 
             FROM complaints c LEFT JOIN flats f ON c.flat_id = f.id 
             LEFT JOIN wings w ON f.wing_id = w.id 
             LEFT JOIN complaint_categories cat ON c.category_id = cat.id 
             LEFT JOIN users assigned ON c.assigned_to = assigned.id 
             WHERE {$where} ORDER BY c.created_at DESC", $params
        );
        $this->render('complaint.index', ['complaints' => $complaints]);
    }

    public function create() {
        $societyId = Auth::societyId();
        $categories = $this->db->fetchAll("SELECT * FROM complaint_categories");
        $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid", ['sid' => $societyId]);
        $this->render('complaint.form', ['categories' => $categories, 'flats' => $flats]);
    }

    public function store() {
        $societyId = Auth::societyId();
        $this->db->insert('complaints', [
            'society_id' => $societyId,
            'flat_id' => $this->getPost('flat_id') ?: null,
            'user_id' => Auth::userId(),
            'category_id' => $this->getPost('category_id') ?: null,
            'subject' => $this->getPost('subject'),
            'description' => $this->getPost('description'),
            'priority' => $this->getPost('priority', 'medium'),
        ]);
        $this->setFlash('success', 'Complaint raised successfully');
        $this->redirect('complaints');
    }

    public function view($id) {
        $complaint = $this->db->fetch(
            "SELECT c.*, f.flat_number, w.wing_name, cat.category_name, u.full_name as user_name,
             assigned.full_name as assigned_name FROM complaints c 
             LEFT JOIN flats f ON c.flat_id = f.id LEFT JOIN wings w ON f.wing_id = w.id 
             LEFT JOIN complaint_categories cat ON c.category_id = cat.id 
             LEFT JOIN users u ON c.user_id = u.id 
             LEFT JOIN users assigned ON c.assigned_to = assigned.id 
             WHERE c.id = :id", ['id' => $id]
        );
        if (!$complaint) { $this->setFlash('error', 'Complaint not found'); $this->redirect('complaints'); }
        $this->render('complaint.view', ['complaint' => $complaint]);
    }

    public function assign($id) {
        Auth::requireRole(['super_admin', 'secretary', 'chairman']);
        if ($this->isPost()) {
            $this->db->update('complaints', [
                'assigned_to' => $this->getPost('assigned_to'),
                'status' => 'assigned',
            ], 'id = :id', ['id' => $id]);
            $this->setFlash('success', 'Complaint assigned');
            $this->redirect('complaints');
        }
        $staff = $this->db->fetchAll("SELECT id, full_name FROM users WHERE society_id = :sid AND role_id IN (SELECT id FROM roles WHERE role_slug IN ('secretary','security'))", ['sid' => Auth::societyId()]);
        $complaint = $this->db->fetch("SELECT * FROM complaints WHERE id = :id", ['id' => $id]);
        $this->render('complaint.assign', ['complaint' => $complaint, 'staff' => $staff]);
    }

    public function resolve($id) {
        if ($this->isPost()) {
            $this->db->update('complaints', [
                'status' => 'resolved',
                'resolution_notes' => $this->getPost('resolution_notes'),
                'resolved_at' => date('Y-m-d H:i:s'),
            ], 'id = :id', ['id' => $id]);
            $this->setFlash('success', 'Complaint resolved');
            $this->redirect('complaints');
        }
        $complaint = $this->db->fetch("SELECT * FROM complaints WHERE id = :id", ['id' => $id]);
        $this->render('complaint.resolve', ['complaint' => $complaint]);
    }

    public function close($id) {
        $this->db->update('complaints', ['status' => 'closed', 'closed_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Complaint closed');
        $this->redirect('complaints');
    }
}
