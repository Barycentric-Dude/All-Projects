<?php
namespace App\Services;

class NotificationService
{
    private $db;

    public function __construct()
    {
        $this->db = \App::getInstance()->getDatabase();
    }

    public function notify($userId, $type, $title, $message, $link = null)
    {
        $this->db->query("INSERT INTO notifications (user_id, type, title, message, link) VALUES (?, ?, ?, ?, ?)", [
            $userId, $type, $title, $message, $link,
        ]);
    }

    public function notifyRole($roleId, $type, $title, $message, $link = null)
    {
        $users = $this->db->query("SELECT user_id FROM user_roles WHERE role_id = ?", [$roleId])->fetchAll();
        foreach ($users as $u) {
            $this->notify($u->user_id, $type, $title, $message, $link);
        }
    }

    public function notifyApprovers($entityId, $type, $title, $message, $link = null)
    {
        $approverRoles = $this->db->query("
            SELECT DISTINCT ur.user_id FROM user_roles ur
            JOIN roles r ON ur.role_id = r.id
            JOIN role_permissions rp ON r.id = rp.role_id
            JOIN permissions p ON rp.permission_id = p.id
            WHERE p.slug = 'vouchers.approve'
        ")->fetchAll();

        foreach ($approverRoles as $u) {
            $this->notify($u->user_id, $type, $title, $message, $link);
        }
    }

    public function notifyEntityUsers($entityId, $type, $title, $message, $link = null)
    {
        $users = $this->db->query("
            SELECT DISTINCT u.id FROM users u
            JOIN user_roles ur ON u.id = ur.user_id
            WHERE ur.entity_id = ? OR ur.entity_id IS NULL
        ", [$entityId])->fetchAll();

        foreach ($users as $u) {
            $this->notify($u->id, $type, $title, $message, $link);
        }
    }
}
