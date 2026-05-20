<?php
class DashboardController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index() {
        $societyId = Auth::societyId();
        $isSuper = Auth::checkRole(['super_admin']);

        if ($isSuper) {
            $data['total_societies'] = $this->db->fetch("SELECT COUNT(*) as c FROM societies")['c'];
            $data['total_users'] = $this->db->fetch("SELECT COUNT(*) as c FROM users")['c'];
            $data['total_flats'] = $this->db->fetch("SELECT COUNT(*) as c FROM flats")['c'];
            $data['total_bills'] = $this->db->fetch("SELECT COUNT(*) as c FROM maintenance_bills")['c'];
            $data['recent_societies'] = $this->db->fetchAll("SELECT * FROM societies ORDER BY created_at DESC LIMIT 5");
            $data['recent_users'] = $this->db->fetchAll("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.created_at DESC LIMIT 5");
            $this->render('dashboard.super', $data);
        } else {
            $data['total_flats'] = $this->db->fetch("SELECT COUNT(*) as c FROM flats WHERE society_id = :sid", ['sid' => $societyId])['c'];
            $data['occupied_flats'] = $this->db->fetch("SELECT COUNT(*) as c FROM flats WHERE society_id = :sid AND occupancy_status != 'vacant'", ['sid' => $societyId])['c'];
            $data['total_owners'] = $this->db->fetch("SELECT COUNT(DISTINCT flat_id) as c FROM owners WHERE society_id = :sid AND is_current = 1", ['sid' => $societyId])['c'];
            $data['total_tenants'] = $this->db->fetch("SELECT COUNT(*) as c FROM tenants WHERE society_id = :sid AND status = 'active'", ['sid' => $societyId])['c'];

            $data['total_receivable'] = $this->db->fetch("SELECT COALESCE(SUM(total_payable),0) as c FROM maintenance_bills WHERE society_id = :sid AND status != 'cancelled'", ['sid' => $societyId])['c'];
            $data['total_collected'] = $this->db->fetch("SELECT COALESCE(SUM(total_paid),0) as c FROM maintenance_bills WHERE society_id = :sid AND status != 'cancelled'", ['sid' => $societyId])['c'];
            $data['outstanding'] = $data['total_receivable'] - $data['total_collected'];

            $data['open_complaints'] = $this->db->fetch("SELECT COUNT(*) as c FROM complaints WHERE society_id = :sid AND status NOT IN ('closed','resolved')", ['sid' => $societyId])['c'];
            $data['recent_bills'] = $this->db->fetchAll(
                "SELECT mb.*, f.flat_number, f.wing_id, w.wing_name FROM maintenance_bills mb 
                 JOIN flats f ON mb.flat_id = f.id LEFT JOIN wings w ON f.wing_id = w.id 
                 WHERE mb.society_id = :sid ORDER BY mb.created_at DESC LIMIT 5",
                ['sid' => $societyId]
            );
            $data['recent_complaints'] = $this->db->fetchAll(
                "SELECT c.*, f.flat_number FROM complaints c LEFT JOIN flats f ON c.flat_id = f.id 
                 WHERE c.society_id = :sid ORDER BY c.created_at DESC LIMIT 5",
                ['sid' => $societyId]
            );
            $data['recent_notices'] = $this->db->fetchAll(
                "SELECT * FROM notices WHERE society_id = :sid AND status = 'published' ORDER BY published_at DESC LIMIT 3",
                ['sid' => $societyId]
            );
            $data['monthly_income'] = $this->db->fetchAll(
                "SELECT DATE_FORMAT(entry_date, '%Y-%m') as month, SUM(CASE WHEN ledger_side='cr' THEN amount ELSE 0 END) as income,
                 SUM(CASE WHEN ledger_side='dr' THEN amount ELSE 0 END) as expense 
                 FROM ledger_entries WHERE society_id = :sid AND entry_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                 GROUP BY DATE_FORMAT(entry_date, '%Y-%m') ORDER BY month",
                ['sid' => $societyId]
            );

            $society = $this->db->fetch("SELECT * FROM societies WHERE id = :sid", ['sid' => $societyId]);
            $data['society'] = $society;

            $this->render('dashboard.index', $data);
        }
    }
}
