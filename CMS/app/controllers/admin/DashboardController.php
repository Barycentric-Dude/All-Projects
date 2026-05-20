<?php
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $userModel = new User();
        $pageModel = new Page();
        $auditLog = new AuditLog();
        $setting = new Setting();

        $pageStats = $pageModel->getCountByStatus();
        $publishedPages = 0;
        $draftPages = 0;
        foreach ($pageStats as $stat) {
            if ($stat['status'] === 'published') $publishedPages = $stat['count'];
            if ($stat['status'] === 'draft') $draftPages = $stat['count'];
        }

        $stats = [
            'total_users' => $userModel->count(),
            'active_users' => $userModel->getActiveCount(),
            'total_pages' => $userModel->raw("SELECT COUNT(*) as c FROM pages")[0]['c'] ?? 0,
            'published_pages' => $publishedPages,
            'draft_pages' => $draftPages,
            'recent_users' => $userModel->getRecentUsers(5),
            'recent_pages' => $pageModel->getRecentPages(5),
            'recent_activity' => $auditLog->getRecent(8),
            'current_user' => Auth::user(),
            'activity_stats' => $auditLog->getStatsByDay(7),
            'site_name' => $setting->get('site_name', 'general', 'CMS Framework'),
            'php_version' => PHP_VERSION,
            'db_driver' => 'MySQL',
        ];

        echo $this->view('admin/dashboard/index', $stats, 'admin');
    }
}
