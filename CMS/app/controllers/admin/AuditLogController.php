<?php
class AuditLogController extends Controller
{
    private AuditLog $auditLog;

    public function __construct()
    {
        $this->auditLog = new AuditLog();
    }

    public function index(): void
    {
        $this->requireAuth();

        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'action' => $_GET['action'] ?? '',
            'module' => $_GET['module'] ?? '',
            'user_id' => $_GET['user_id'] ?? '',
        ];

        $logs = $this->auditLog->getAllWithUser($page, 20, array_filter($filters));
        $actions = $this->auditLog->getActions();
        $modules = $this->auditLog->getModules();
        $users = (new User())->all();

        echo $this->view('admin/audit-logs/index', [
            'logs' => $logs,
            'actions' => $actions,
            'modules' => $modules,
            'users' => $users,
            'filters' => $filters,
        ], 'admin');
    }

    public function clear(): void
    {
        $this->requireAuth();

        $db = Database::getInstance();
        $db->query("TRUNCATE TABLE audit_logs");

        Logger::log('clear', 'audit', null, 'Cleared all audit logs');
        Session::flash('success', 'Audit logs cleared');
        $this->redirect('admin/audit-logs');
    }
}
