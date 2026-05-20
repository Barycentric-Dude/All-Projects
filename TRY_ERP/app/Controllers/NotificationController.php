<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $userId = Auth::getInstance()->id();
        $notifications = $this->db->query("
            SELECT * FROM notifications
            WHERE user_id = ?
            ORDER BY is_read ASC, created_at DESC
            LIMIT 50
        ", [$userId])->fetchAll();

        $unreadCount = $this->db->query("
            SELECT COUNT(*) as cnt FROM notifications
            WHERE user_id = ? AND is_read = 0
        ", [$userId])->fetch()->cnt ?? 0;

        $this->render('notifications.index', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markRead($id)
    {
        $userId = Auth::getInstance()->id();
        $this->db->query("UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = ? AND user_id = ?", [$id, $userId]);
        $this->redirect('/notifications');
    }

    public function markAllRead()
    {
        $userId = Auth::getInstance()->id();
        $this->db->query("UPDATE notifications SET is_read = 1, read_at = NOW() WHERE user_id = ? AND is_read = 0", [$userId]);
        $this->setFlash('success', 'All notifications marked as read');
        $this->redirect('/notifications');
    }
}
