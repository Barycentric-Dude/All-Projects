<?php
class ApiController extends Controller {
    public function __construct() {
        parent::__construct();
        header('Content-Type: application/json');
    }

    public function getFlats() {
        Auth::requireLogin();
        $societyId = Auth::societyId() ?: $this->getPost('society_id');
        $flats = $this->db->fetchAll("SELECT f.*, w.wing_name FROM flats f LEFT JOIN wings w ON f.wing_id = w.id WHERE f.society_id = :sid", ['sid' => $societyId]);
        $this->json($flats);
    }

    public function getOwners() {
        Auth::requireLogin();
        $societyId = Auth::societyId() ?: $this->getPost('society_id');
        $flatId = $this->getPost('flat_id');
        $where = $flatId ? "AND flat_id = :fid" : "";
        $params = ['sid' => $societyId];
        if ($flatId) $params['fid'] = $flatId;
        $owners = $this->db->fetchAll("SELECT * FROM owners WHERE society_id = :sid AND is_current = 1 {$where}", $params);
        $this->json($owners);
    }

    public function dashboardStats() {
        if (!Auth::isLoggedIn()) {
            $this->json(['error' => 'Not authenticated'], 401);
        }
        $societyId = Auth::societyId();
        $unread = 0;
        if ($societyId) {
            $unread = $this->db->fetch("SELECT COUNT(*) as c FROM notifications WHERE society_id = :sid AND user_id = :uid AND is_read = 0",
                ['sid' => $societyId, 'uid' => Auth::userId()])['c'];
        }
        $this->json(['notifications' => $unread]);
    }
}
