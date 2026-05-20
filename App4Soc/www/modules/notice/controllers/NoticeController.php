<?php
class NoticeController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index() {
        $societyId = Auth::societyId();
        $notices = $this->db->fetchAll(
            "SELECT n.*, u.full_name as published_by_name FROM notices n 
             LEFT JOIN users u ON n.published_by = u.id 
             WHERE n.society_id = :sid ORDER BY n.created_at DESC", ['sid' => $societyId]
        );
        $this->render('notice.index', ['notices' => $notices]);
    }

    public function create() {
        Auth::requireRole(['super_admin', 'secretary', 'chairman']);
        $this->render('notice.form', ['notice' => null]);
    }

    public function store() {
        Auth::requireRole(['super_admin', 'secretary', 'chairman']);
        $societyId = Auth::societyId();
        $this->db->insert('notices', [
            'society_id' => $societyId,
            'title' => $this->getPost('title'),
            'content' => $this->getPost('content'),
            'notice_type' => $this->getPost('notice_type', 'general'),
            'priority' => $this->getPost('priority', 'normal'),
            'status' => 'draft',
            'published_by' => Auth::userId(),
        ]);
        $this->setFlash('success', 'Notice created');
        $this->redirect('notices');
    }

    public function edit($id) {
        $notice = $this->db->fetch("SELECT * FROM notices WHERE id = :id", ['id' => $id]);
        $this->render('notice.form', ['notice' => $notice]);
    }

    public function update($id) {
        $this->db->update('notices', [
            'title' => $this->getPost('title'),
            'content' => $this->getPost('content'),
            'notice_type' => $this->getPost('notice_type'),
            'priority' => $this->getPost('priority'),
        ], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Notice updated');
        $this->redirect('notices');
    }

    public function delete($id) {
        $this->db->delete('notices', 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Notice deleted');
        $this->redirect('notices');
    }

    public function publish($id) {
        Auth::requireRole(['super_admin', 'secretary', 'chairman']);
        $this->db->update('notices', [
            'status' => 'published',
            'published_at' => date('Y-m-d H:i:s'),
        ], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'Notice published');
        $this->redirect('notices');
    }
}
