<?php
require_once __DIR__ . '/../controllers/BaseController.php';

class NotificationApi extends BaseController {

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'unread-count') {
            return $this->getUnreadCount();
        }
        if ($id) {
            return $this->getNotificationDetail($id);
        }
        return $this->listNotifications();
    }

    public function post($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['success' => false, 'message' => 'Unauthorized'];
        }
        if ($sub === 'send') {
            return $this->sendNotification();
        }
        if ($sub === 'read-all') {
            return $this->markAllRead();
        }
        if ($id && $sub === 'read') {
            return $this->markAsRead($id);
        }
        http_response_code(404);
        return ['success' => false, 'message' => 'Unknown endpoint'];
    }

    private function listNotifications() {
        $userId = Session::userId();
        $userRole = Session::userRole();
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = intval($_GET['per_page'] ?? PAGINATION_LIMIT);
        $type = $_GET['type'] ?? null;
        $unreadOnly = filter_var($_GET['unread_only'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $where = "WHERE (n.recipient_id = ? OR n.recipient_role = ? OR n.recipient_id IS NULL)";
        $params = [$userId, $userRole];

        if ($unreadOnly) {
            $where .= " AND (nr.is_read = 0 OR nr.is_read IS NULL)";
        }
        if ($type) {
            $where .= " AND n.type = ?";
            $params[] = $type;
        }

        $countQuery = "SELECT COUNT(*) as count FROM notifications n
                       LEFT JOIN notification_reads nr ON n.id = nr.notification_id AND nr.user_id = ?
                       {$where}";
        $total = $this->db->query($countQuery)->bind(1, $userId);
        foreach ($params as $i => $val) {
            $total->bind($i + 1, $val);
        }
        $totalItems = $total->single()->count;

        $pagination = paginate($totalItems, $page, $perPage);
        $offset = $pagination['offset'];

        $sql = "SELECT n.*,
                       COALESCE(nr.is_read, 0) as is_read,
                       nr.read_at
                FROM notifications n
                LEFT JOIN notification_reads nr ON n.id = nr.notification_id AND nr.user_id = ?
                {$where}
                ORDER BY n.created_at DESC
                LIMIT ? OFFSET ?";

        $query = $this->db->query($sql)->bind(1, $userId);
        foreach ($params as $i => $val) {
            $query->bind($i + 1, $val);
        }
        $query->bind(count($params) + 1, $perPage, PDO::PARAM_INT);
        $query->bind(count($params) + 2, $offset, PDO::PARAM_INT);
        $notifications = $query->resultSet();

        return [
            'success' => true,
            'data' => ['notifications' => $notifications, 'pagination' => $pagination],
            'message' => 'Notifications retrieved',
        ];
    }

    private function getNotificationDetail($id) {
        $userId = Session::userId();

        $notification = $this->db->query(
            "SELECT n.*, COALESCE(nr.is_read, 0) as is_read, nr.read_at
             FROM notifications n
             LEFT JOIN notification_reads nr ON n.id = nr.notification_id AND nr.user_id = ?
             WHERE n.id = ?"
        )->bind(1, $userId)->bind(2, $id)->single();

        if (!$notification) {
            http_response_code(404);
            return ['success' => false, 'message' => 'Notification not found'];
        }

        return [
            'success' => true,
            'data' => ['notification' => $notification],
            'message' => 'Notification retrieved',
        ];
    }

    private function getUnreadCount() {
        $userId = Session::userId();
        $userRole = Session::userRole();

        $count = $this->db->query(
            "SELECT COUNT(*) as count FROM notifications n
             LEFT JOIN notification_reads nr ON n.id = nr.notification_id AND nr.user_id = ?
             WHERE (n.recipient_id = ? OR n.recipient_role = ? OR n.recipient_id IS NULL)
             AND (nr.is_read = 0 OR nr.is_read IS NULL)"
        )->bind(1, $userId)->bind(2, $userId)->bind(3, $userRole)->single()->count;

        return [
            'success' => true,
            'data' => ['unread_count' => $count],
            'message' => 'Unread count retrieved',
        ];
    }

    private function markAsRead($id) {
        $userId = Session::userId();

        $existing = $this->db->query(
            "SELECT id FROM notification_reads WHERE notification_id = ? AND user_id = ?"
        )->bind(1, $id)->bind(2, $userId)->single();

        if (!$existing) {
            $this->db->query(
                "INSERT INTO notification_reads (notification_id, user_id, is_read, read_at)
                 VALUES (?, ?, 1, NOW())"
            )->bind(1, $id)->bind(2, $userId)->execute();
        }

        return [
            'success' => true,
            'data' => ['notification_id' => $id],
            'message' => 'Notification marked as read',
        ];
    }

    private function markAllRead() {
        $userId = Session::userId();
        $userRole = Session::userRole();

        $notifications = $this->db->query(
            "SELECT n.id FROM notifications n
             LEFT JOIN notification_reads nr ON n.id = nr.notification_id AND nr.user_id = ?
             WHERE (n.recipient_id = ? OR n.recipient_role = ? OR n.recipient_id IS NULL)
             AND (nr.is_read = 0 OR nr.is_read IS NULL)"
        )->bind(1, $userId)->bind(2, $userId)->bind(3, $userRole)->resultSet();

        $count = 0;
        foreach ($notifications as $n) {
            $existing = $this->db->query(
                "SELECT id FROM notification_reads WHERE notification_id = ? AND user_id = ?"
            )->bind(1, $n->id)->bind(2, $userId)->single();

            if (!$existing) {
                $this->db->query(
                    "INSERT INTO notification_reads (notification_id, user_id, is_read, read_at)
                     VALUES (?, ?, 1, NOW())"
                )->bind(1, $n->id)->bind(2, $userId)->execute();
                $count++;
            }
        }

        return [
            'success' => true,
            'data' => ['marked_count' => $count],
            'message' => 'All notifications marked as read',
        ];
    }

    private function sendNotification() {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) $data = $_POST;

        if (empty($data['title']) || empty($data['message'])) {
            http_response_code(422);
            return ['success' => false, 'message' => 'title and message are required'];
        }

        $recipientId = $data['recipient_id'] ?? null;
        $recipientRole = $data['recipient_role'] ?? null;
        $type = $data['type'] ?? 'general';
        $priority = $data['priority'] ?? 'normal';
        $link = $data['link'] ?? null;

        $this->db->beginTransaction();

        $sql = "INSERT INTO notifications (title, message, type, priority, recipient_id, recipient_role, link, sent_by, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

        $query = $this->db->query($sql);
        $query->bind(1, $data['title']);
        $query->bind(2, $data['message']);
        $query->bind(3, $type);
        $query->bind(4, $priority);
        $query->bind(5, $recipientId);
        $query->bind(6, $recipientRole);
        $query->bind(7, $link);
        $query->bind(8, $data['sent_by'] ?? Session::userId());

        if (!$query->execute()) {
            $this->db->rollback();
            http_response_code(500);
            return ['success' => false, 'message' => 'Failed to send notification'];
        }

        $notificationId = $this->db->lastInsertId();

        if (!empty($data['send_email']) && !empty($data['email_recipients'])) {
            foreach ($data['email_recipients'] as $email) {
                sendEmail($email, $data['title'], $data['message']);
            }
        }

        $this->db->commit();

        http_response_code(201);
        return [
            'success' => true,
            'data' => ['notification_id' => $notificationId],
            'message' => 'Notification sent successfully',
        ];
    }
}
