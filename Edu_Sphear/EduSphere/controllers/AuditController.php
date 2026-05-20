<?php
require_once __DIR__ . '/BaseController.php';

class AuditController extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index() {
        $page = max(1, intval($this->getGet('page', 1)));
        $limit = 50;
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];
        $userId = $this->getGet('user_id');
        $action = $this->getGet('action');
        $module = $this->getGet('module');
        $dateFrom = $this->getGet('date_from');
        $dateTo = $this->getGet('date_to');
        if (!empty($userId)) {
            $where[] = "l.user_id = ?";
            $params[] = $userId;
        }
        if (!empty($action)) {
            $where[] = "l.action = ?";
            $params[] = $action;
        }
        if (!empty($module)) {
            $where[] = "l.module = ?";
            $params[] = $module;
        }
        if (!empty($dateFrom)) {
            $where[] = "l.created_at >= ?";
            $params[] = $dateFrom . ' 00:00:00';
        }
        if (!empty($dateTo)) {
            $where[] = "l.created_at <= ?";
            $params[] = $dateTo . ' 23:59:59';
        }
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $countQuery = "SELECT COUNT(*) as count FROM audit_logs l {$whereClause}";
        $count = $this->db->query($countQuery);
        foreach ($params as $i => $val) {
            $count->bind($i + 1, $val);
        }
        $totalItems = $count->single()->count;
        $logsQuery = "SELECT l.*, u.full_name, u.email FROM audit_logs l LEFT JOIN users u ON l.user_id = u.id {$whereClause} ORDER BY l.created_at DESC LIMIT ? OFFSET ?";
        $logs = $this->db->query($logsQuery);
        foreach ($params as $i => $val) {
            $logs->bind($i + 1, $val);
        }
        $logs->bind(count($params) + 1, $limit, PDO::PARAM_INT);
        $logs->bind(count($params) + 2, $offset, PDO::PARAM_INT);
        $this->viewData['logs'] = $logs->resultSet();
        $this->viewData['pagination'] = paginate($totalItems, $page, $limit);
        $this->viewData['users'] = $this->db->query("SELECT DISTINCT u.id, u.full_name FROM audit_logs l JOIN users u ON l.user_id = u.id ORDER BY u.full_name")->resultSet();
        $this->viewData['actions'] = $this->db->query("SELECT DISTINCT action FROM audit_logs ORDER BY action")->resultSet();
        $this->viewData['modules'] = $this->db->query("SELECT DISTINCT module FROM audit_logs ORDER BY module")->resultSet();
        $this->viewData['filters'] = [
            'user_id' => $userId,
            'action' => $action,
            'module' => $module,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];
        $this->viewData['page_title'] = 'Audit Logs';
        $this->adminView('settings/audit');
    }

    public function export() {
        if (!isAjaxRequest() && $_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->jsonError('Invalid request');
        }
        $where = [];
        $params = [];
        $userId = $this->getGet('user_id');
        $action = $this->getGet('action');
        $module = $this->getGet('module');
        $dateFrom = $this->getGet('date_from');
        $dateTo = $this->getGet('date_to');
        if (!empty($userId)) {
            $where[] = "l.user_id = ?";
            $params[] = $userId;
        }
        if (!empty($action)) {
            $where[] = "l.action = ?";
            $params[] = $action;
        }
        if (!empty($module)) {
            $where[] = "l.module = ?";
            $params[] = $module;
        }
        if (!empty($dateFrom)) {
            $where[] = "l.created_at >= ?";
            $params[] = $dateFrom;
        }
        if (!empty($dateTo)) {
            $where[] = "l.created_at <= ?";
            $params[] = $dateTo . ' 23:59:59';
        }
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $query = "SELECT l.created_at, u.full_name, u.email, l.action, l.module, l.record_id, l.ip_address, l.details 
                  FROM audit_logs l LEFT JOIN users u ON l.user_id = u.id {$whereClause} ORDER BY l.created_at DESC";
        $stmt = $this->db->query($query);
        foreach ($params as $i => $val) {
            $stmt->bind($i + 1, $val);
        }
        $logs = $stmt->resultSet();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="audit_logs_' . date('Y-m-d') . '.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Timestamp', 'User', 'Email', 'Action', 'Module', 'Record ID', 'IP Address', 'Details']);
        foreach ($logs as $log) {
            fputcsv($output, [
                $log->created_at,
                $log->full_name,
                $log->email,
                $log->action,
                $log->module,
                $log->record_id,
                $log->ip_address,
                $log->details,
            ]);
        }
        fclose($output);
        Audit::log('audit_exported', 'audit', null, 'Audit logs exported');
        exit;
    }

    public function clean() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonError('Invalid request method');
        }
        if (!$this->validateCSRF()) return;
        $days = max(1, intval($this->getPost('days', 365)));
        $deleted = Audit::cleanOldLogs($days);
        Audit::log('audit_logs_cleaned', 'audit', null, "Audit logs older than {$days} days cleaned");
        showSuccess("Audit logs older than {$days} days have been deleted");
        redirect('settings/audit');
    }

    public function userActivity($userId) {
        $user = $this->db->query("SELECT id, full_name, email, role_id FROM users WHERE id = ?")->bind(1, $userId)->single();
        if (!$user) {
            showError('User not found');
            redirect('settings/audit');
        }
        $page = max(1, intval($this->getGet('page', 1)));
        $limit = 50;
        $offset = ($page - 1) * $limit;
        $count = $this->db->query("SELECT COUNT(*) as count FROM audit_logs WHERE user_id = ?")->bind(1, $userId)->single()->count;
        $logs = $this->db->query("SELECT * FROM audit_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?")
            ->bind(1, $userId)
            ->bind(2, $limit, PDO::PARAM_INT)
            ->bind(3, $offset, PDO::PARAM_INT)
            ->resultSet();
        $this->viewData['user'] = $user;
        $this->viewData['logs'] = $logs;
        $this->viewData['pagination'] = paginate($count, $page, $limit);
        $this->viewData['page_title'] = 'Activity Log: ' . $user->full_name;
        $this->adminView('settings/audit');
    }
}
