<?php
require_once __DIR__ . '/BaseController.php';

class CommunicationsController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
    }

    public function index()
    {
        $pageTitle = 'Communication Dashboard';
        $userId = $this->viewData['user_id'];

        $unreadMessages = $this->db->query("SELECT COUNT(*) as count FROM messages WHERE receiver_id = ? AND receiver_deleted_at IS NULL AND read_at IS NULL")
            ->bind(1, $userId)->single()->count;

        $unreadNotifications = $this->db->query("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0")
            ->bind(1, $userId)->single()->count;

        $recentMessages = $this->db->query("SELECT m.*, u.full_name as sender_name, u.username as sender_username FROM messages m LEFT JOIN users u ON m.sender_id = u.id WHERE (m.receiver_id = ? AND m.receiver_deleted_at IS NULL) ORDER BY m.created_at DESC LIMIT 10")
            ->bind(1, $userId)->resultSet();

        $recentNotifications = $this->db->query("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 10")
            ->bind(1, $userId)->resultSet();

        $totalSent = $this->db->query("SELECT COUNT(*) as count FROM messages WHERE sender_id = ? AND sender_deleted_at IS NULL")
            ->bind(1, $userId)->single()->count;

        $announcements = $this->db->query("SELECT id, title, type, published_at FROM announcements WHERE status = 'published' ORDER BY published_at DESC LIMIT 5")->resultSet();

        $this->adminView('communications/index', compact('pageTitle', 'unreadMessages', 'unreadNotifications', 'recentMessages', 'recentNotifications', 'totalSent', 'announcements'));
    }

    public function inbox()
    {
        $pageTitle = 'Inbox';
        $userId = $this->viewData['user_id'];
        $filter = $this->getGet('filter', 'all');
        $search = $this->getGet('search');

        $conditions = ['m.receiver_id = ?', 'm.receiver_deleted_at IS NULL'];
        $params = [$userId];

        if ($filter === 'unread') {
            $conditions[] = 'm.read_at IS NULL';
        } elseif ($filter === 'read') {
            $conditions[] = 'm.read_at IS NOT NULL';
        }

        if ($search) {
            $conditions[] = '(m.subject LIKE ? OR m.body LIKE ? OR u.full_name LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM messages m LEFT JOIN users u ON m.sender_id = u.id WHERE {$where}";
        $query = "SELECT m.*, u.full_name as sender_name, u.username as sender_username, u.avatar FROM messages m LEFT JOIN users u ON m.sender_id = u.id WHERE {$where} ORDER BY m.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $messages = $result['items'];
        $pagination = $result['pagination'];

        $this->adminView('communications/inbox', compact('pageTitle', 'messages', 'pagination', 'filter', 'search'));
    }

    public function sent()
    {
        $pageTitle = 'Sent Messages';
        $userId = $this->viewData['user_id'];

        $conditions = ['m.sender_id = ?', 'm.sender_deleted_at IS NULL'];
        $params = [$userId];

        if ($search = $this->getGet('search')) {
            $conditions[] = '(m.subject LIKE ? OR m.body LIKE ? OR u.full_name LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM messages m LEFT JOIN users u ON m.receiver_id = u.id WHERE {$where}";
        $query = "SELECT m.*, u.full_name as receiver_name, u.username as receiver_username FROM messages m LEFT JOIN users u ON m.receiver_id = u.id WHERE {$where} ORDER BY m.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $messages = $result['items'];
        $pagination = $result['pagination'];

        $this->adminView('communications/sent', compact('pageTitle', 'messages', 'pagination', 'search'));
    }

    public function compose()
    {
        $pageTitle = 'Compose Message';
        $roles = $this->db->query("SELECT id, name FROM roles ORDER BY name")->resultSet();
        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        $this->adminView('communications/compose', compact('pageTitle', 'roles', 'classes'));
    }

    public function send()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'subject' => 'required|max:500',
            'body' => 'required',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            if (isAjaxRequest()) {
                $this->jsonValidationError($validator->errors());
            }
            setOld($data);
            showError('Please fix the errors below.');
            redirect('communications/compose');
            return;
        }

        $recipientIds = [];

        if (!empty($data['recipient_ids'])) {
            $recipientIds = is_array($data['recipient_ids']) ? $data['recipient_ids'] : explode(',', $data['recipient_ids']);
        }

        if (!empty($data['role_id'])) {
            $roleUsers = $this->db->query("SELECT id FROM users WHERE role_id = ? AND status = 'active'")
                ->bind(1, $data['role_id'])->resultSet();
            foreach ($roleUsers as $u) {
                $recipientIds[] = $u->id;
            }
        }

        if (!empty($data['class_id'])) {
            $classUsers = $this->db->query("SELECT u.id FROM users u JOIN students s ON u.id = s.user_id WHERE s.current_class_id = ? AND u.status = 'active'")
                ->bind(1, $data['class_id'])->resultSet();
            foreach ($classUsers as $u) {
                $recipientIds[] = $u->id;
            }
        }

        $recipientIds = array_unique(array_filter(array_map('intval', $recipientIds)));

        if (empty($recipientIds)) {
            showError('Please select at least one recipient.');
            redirect('communications/compose');
            return;
        }

        $senderId = $this->viewData['user_id'];
        $attachmentPath = null;

        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadFile($_FILES['attachment'], 'message_attachments', ['pdf', 'doc', 'docx', 'jpg', 'png', 'zip']);
            if (!$uploadResult['success']) {
                showError('File upload failed: ' . $uploadResult['error']);
                redirect('communications/compose');
                return;
            }
            $attachmentPath = $uploadResult['path'];
        }

        $this->db->beginTransaction();
        try {
            foreach ($recipientIds as $receiverId) {
                $this->db->query("INSERT INTO messages (sender_id, receiver_id, subject, body, attachment, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())")
                    ->bind(1, $senderId)
                    ->bind(2, $receiverId)
                    ->bind(3, $data['subject'])
                    ->bind(4, $data['body'])
                    ->bind(5, $attachmentPath)
                    ->execute();

                $messageId = $this->db->lastInsertId();

                $this->db->query("INSERT INTO notifications (user_id, type, title, message, link, created_at) VALUES (?, 'message', ?, ?, ?, NOW())")
                    ->bind(1, $receiverId)
                    ->bind(2, 'New Message: ' . $data['subject'])
                    ->bind(3, substr(strip_tags($data['body']), 0, 200))
                    ->bind(4, 'communications/show/' . $messageId)
                    ->execute();
            }

            Audit::log('create', 'messages', 0, 'Sent message: ' . $data['subject']);
            $this->db->commit();

            showSuccess('Message sent successfully to ' . count($recipientIds) . ' recipient(s).');
            redirect('communications/sent');
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to send message: ' . $e->getMessage());
            redirect('communications/compose');
        }
    }

    public function show($id)
    {
        $pageTitle = 'Message';
        $userId = $this->viewData['user_id'];

        $message = $this->db->query("SELECT m.*, u.full_name as sender_name, u.username as sender_username, u.avatar, u.email as sender_email FROM messages m LEFT JOIN users u ON m.sender_id = u.id WHERE m.id = ? AND (m.receiver_id = ? OR m.sender_id = ?) AND (m.receiver_deleted_at IS NULL OR m.sender_id = ?)")
            ->bind(1, $id)->bind(2, $userId)->bind(3, $userId)->bind(4, $userId)->single();

        if (!$message) {
            showError('Message not found.');
            redirect('communications/inbox');
            return;
        }

        if ($message->receiver_id == $userId && !$message->read_at) {
            $this->db->query("UPDATE messages SET read_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();
            $message->read_at = date('Y-m-d H:i:s');
        }

        $this->adminView('communications/view', compact('pageTitle', 'message'));
    }

    public function reply($id)
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $userId = $this->viewData['user_id'];

        $original = $this->db->query("SELECT * FROM messages WHERE id = ? AND (receiver_id = ? OR sender_id = ?)")
            ->bind(1, $id)->bind(2, $userId)->bind(3, $userId)->single();

        if (!$original) {
            showError('Message not found.');
            redirect('communications/inbox');
            return;
        }

        $body = $this->getPost('body');
        if (empty($body)) {
            showError('Reply body is required.');
            redirect('communications/show/' . $id);
            return;
        }

        $receiverId = ($original->sender_id == $userId) ? $original->receiver_id : $original->sender_id;

        $this->db->beginTransaction();
        try {
            $this->db->query("INSERT INTO messages (sender_id, receiver_id, subject, body, parent_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())")
                ->bind(1, $userId)
                ->bind(2, $receiverId)
                ->bind(3, 'Re: ' . $original->subject)
                ->bind(4, $body)
                ->bind(5, $id)
                ->execute();

            $newId = $this->db->lastInsertId();

            $this->db->query("INSERT INTO notifications (user_id, type, title, message, link, created_at) VALUES (?, 'message', 'New Reply: ?', ?, ?, NOW())")
                ->bind(1, $receiverId)
                ->bind(2, $original->subject)
                ->bind(3, substr(strip_tags($body), 0, 200))
                ->bind(4, 'communications/show/' . $newId)
                ->execute();

            $this->db->commit();
            showSuccess('Reply sent successfully.');
            redirect('communications/show/' . $id);
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to send reply: ' . $e->getMessage());
            redirect('communications/show/' . $id);
        }
    }

    public function delete($id)
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $userId = $this->viewData['user_id'];

        $message = $this->db->query("SELECT * FROM messages WHERE id = ? AND (receiver_id = ? OR sender_id = ?)")
            ->bind(1, $id)->bind(2, $userId)->bind(3, $userId)->single();

        if (!$message) {
            showError('Message not found.');
            redirect('communications/inbox');
            return;
        }

        if ($message->receiver_id == $userId) {
            $this->db->query("UPDATE messages SET receiver_deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();
        } else {
            $this->db->query("UPDATE messages SET sender_deleted_at = NOW() WHERE id = ?")
                ->bind(1, $id)->execute();
        }

        Audit::log('delete', 'messages', $id, 'Deleted message');
        showSuccess('Message deleted.');
        redirect('communications/inbox');
    }

    public function search()
    {
        $pageTitle = 'Search Messages';
        $userId = $this->viewData['user_id'];
        $query = $this->getGet('q');

        $results = [];
        if ($query) {
            $searchTerm = "%{$query}%";
            $results = $this->db->query("SELECT m.*, u.full_name as other_name, u.username as other_username,
                CASE WHEN m.sender_id = ? THEN 'sent' ELSE 'received' END as direction
                FROM messages m
                LEFT JOIN users u ON (CASE WHEN m.sender_id = ? THEN u.id = m.receiver_id ELSE u.id = m.sender_id END)
                WHERE (m.sender_id = ? OR m.receiver_id = ?)
                AND (m.subject LIKE ? OR m.body LIKE ?)
                AND ((m.receiver_id = ? AND m.receiver_deleted_at IS NULL) OR (m.sender_id = ? AND m.sender_deleted_at IS NULL))
                ORDER BY m.created_at DESC LIMIT 50")
                ->bind(1, $userId)->bind(2, $userId)->bind(3, $userId)->bind(4, $userId)
                ->bind(5, $searchTerm)->bind(6, $searchTerm)->bind(7, $userId)->bind(8, $userId)
                ->resultSet();
        }

        $this->adminView('communications/search', compact('pageTitle', 'results', 'query'));
    }

    public function announcements()
    {
        $pageTitle = 'Announcements';

        $conditions = ['a.deleted_at IS NULL'];
        $params = [];

        if ($type = $this->getGet('type')) {
            $conditions[] = 'a.type = ?';
            $params[] = $type;
        }
        if ($status = $this->getGet('status')) {
            $conditions[] = 'a.status = ?';
            $params[] = $status;
        }
        if ($search = $this->getGet('search')) {
            $conditions[] = 'a.title LIKE ?';
            $params[] = "%{$search}%";
        }

        $where = implode(' AND ', $conditions);

        $countQuery = "SELECT COUNT(*) as count FROM announcements a WHERE {$where}";
        $query = "SELECT a.*, u.full_name as created_by_name FROM announcements a LEFT JOIN users u ON a.created_by = u.id WHERE {$where} ORDER BY a.created_at DESC";

        $result = $this->paginate($query, $countQuery, $params);
        $announcements = $result['items'];
        $pagination = $result['pagination'];

        $this->adminView('communications/announcements', compact('pageTitle', 'announcements', 'pagination', 'type', 'status', 'search'));
    }

    public function announcementCreate()
    {
        $pageTitle = 'Create Announcement';
        $roles = $this->db->query("SELECT id, name FROM roles ORDER BY name")->resultSet();
        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();
        $data = [];

        $this->adminView('communications/announcement_form', compact('pageTitle', 'roles', 'classes', 'data'));
    }

    public function announcementStore()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $validator = new Validator();
        $rules = [
            'title' => 'required|max:255',
            'body' => 'required',
            'type' => 'required|in:notice,event,alert,holiday,achievement,general',
            'publish_date' => 'required|date',
        ];

        $data = $this->getPost();
        if (!$validator->validate($data, $rules)) {
            setOld($data);
            showError('Please fix the errors below.');
            $this->announcementCreate();
            return;
        }

        $targetRoles = !empty($data['target_roles']) ? json_encode($data['target_roles']) : null;
        $targetClasses = !empty($data['target_classes']) ? json_encode($data['target_classes']) : null;

        $this->db->beginTransaction();
        try {
            $this->db->query("INSERT INTO announcements (title, body, type, target_roles, target_classes, publish_date, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'published', ?, NOW(), NOW())")
                ->bind(1, $data['title'])
                ->bind(2, $data['body'])
                ->bind(3, $data['type'])
                ->bind(4, $targetRoles)
                ->bind(5, $targetClasses)
                ->bind(6, $data['publish_date'])
                ->bind(7, $this->viewData['user_id'])
                ->execute();

            $announcementId = $this->db->lastInsertId();

            $userIds = $this->db->query("SELECT id FROM users WHERE status = 'active'")->resultSet();
            foreach ($userIds as $u) {
                $this->db->query("INSERT INTO notifications (user_id, type, title, message, link, created_at) VALUES (?, 'announcement', ?, ?, ?, NOW())")
                    ->bind(1, $u->id)
                    ->bind(2, $data['title'])
                    ->bind(3, substr(strip_tags($data['body']), 0, 200))
                    ->bind(4, 'communications/announcements')
                    ->execute();
            }

            Audit::log('create', 'announcements', $announcementId, 'Created announcement: ' . $data['title']);
            $this->db->commit();

            showSuccess('Announcement published successfully.');
            redirect('communications/announcements');
        } catch (Exception $e) {
            $this->db->rollback();
            showError('Failed to create announcement: ' . $e->getMessage());
            $this->announcementCreate();
        }
    }

    public function announcementEdit($id)
    {
        $pageTitle = 'Edit Announcement';
        $announcement = $this->db->query("SELECT * FROM announcements WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$announcement) {
            showError('Announcement not found.');
            redirect('communications/announcements');
            return;
        }

        $roles = $this->db->query("SELECT id, name FROM roles ORDER BY name")->resultSet();
        $classes = $this->db->query("SELECT id, name FROM classes WHERE deleted_at IS NULL ORDER BY name")->resultSet();

        $this->adminView('communications/announcement_form', compact('pageTitle', 'roles', 'classes', 'announcement'));
    }

    public function announcementDelete($id)
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $announcement = $this->db->query("SELECT * FROM announcements WHERE id = ? AND deleted_at IS NULL")
            ->bind(1, $id)->single();

        if (!$announcement) {
            showError('Announcement not found.');
            redirect('communications/announcements');
            return;
        }

        $this->db->query("UPDATE announcements SET deleted_at = NOW() WHERE id = ?")
            ->bind(1, $id)->execute();
        $this->db->query("UPDATE notifications SET is_read = 1 WHERE link LIKE ?")
            ->bind(1, '%announcements%')->execute();

        Audit::log('delete', 'announcements', $id, 'Deleted announcement');
        showSuccess('Announcement deleted.');
        redirect('communications/announcements');
    }

    public function notifications()
    {
        $pageTitle = 'Notifications';
        $userId = $this->viewData['user_id'];

        $notifications = $this->db->query("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 200")
            ->bind(1, $userId)->resultSet();

        $grouped = [];
        foreach ($notifications as $n) {
            $dateKey = date('Y-m-d', strtotime($n->created_at));
            $grouped[$dateKey][] = $n;
        }

        $unreadCount = $this->db->query("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0")
            ->bind(1, $userId)->single()->count;

        $this->adminView('communications/notifications', compact('pageTitle', 'grouped', 'unreadCount'));
    }

    public function markRead($id)
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }

        $userId = $this->viewData['user_id'];
        $this->db->query("UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = ? AND user_id = ?")
            ->bind(1, $id)->bind(2, $userId)->execute();

        if (isAjaxRequest()) {
            $this->jsonSuccess(null, 'Marked as read');
            return;
        }
        redirect('communications/notifications');
    }

    public function markAllRead()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $userId = $this->viewData['user_id'];
        $this->db->query("UPDATE notifications SET is_read = 1, read_at = NOW() WHERE user_id = ? AND is_read = 0")
            ->bind(1, $userId)->execute();

        showSuccess('All notifications marked as read.');
        redirect('communications/notifications');
    }

    public function getUnreadCount()
    {
        if (!isAjaxRequest()) {
            $this->jsonError('Invalid request');
            return;
        }

        $userId = $this->viewData['user_id'];
        $unreadMessages = $this->db->query("SELECT COUNT(*) as count FROM messages WHERE receiver_id = ? AND receiver_deleted_at IS NULL AND read_at IS NULL")
            ->bind(1, $userId)->single()->count;
        $unreadNotifications = $this->db->query("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0")
            ->bind(1, $userId)->single()->count;

        $this->jsonSuccess([
            'unread_messages' => $unreadMessages,
            'unread_notifications' => $unreadNotifications,
            'total' => $unreadMessages + $unreadNotifications,
        ]);
    }

    public function sendBulkSMS()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $data = $this->getPost();
        $recipients = $data['recipients'] ?? '';
        $message = $data['message'] ?? '';

        if (empty($recipients) || empty($message)) {
            showError('Recipients and message are required.');
            redirect('communications/compose');
            return;
        }

        $phoneNumbers = array_map('trim', explode(',', $recipients));
        $sent = 0;
        $failed = 0;

        $smsProvider = $this->viewData['settings']['sms_provider'] ?? 'twilio';
        $smsApiKey = $this->viewData['settings']['sms_api_key'] ?? '';

        foreach ($phoneNumbers as $phone) {
            if (!preg_match('/^\+?[1-9]\d{9,14}$/', $phone)) {
                $failed++;
                continue;
            }
            try {
                $result = sendSMS($phone, $message, $smsProvider, $smsApiKey);
                if ($result) {
                    $sent++;
                } else {
                    $failed++;
                }
            } catch (Exception $e) {
                $failed++;
            }
        }

        Audit::log('create', 'bulk_sms', 0, "Bulk SMS sent to {$sent} recipients");
        showSuccess("SMS sent: {$sent} successful, {$failed} failed.");
        redirect('communications/sent');
    }

    public function sendBulkEmail()
    {
        if (!Security::checkRequestMethod('POST')) {
            $this->jsonError('Invalid request method');
            return;
        }
        if (!$this->validateCSRF()) return;

        $data = $this->getPost();
        $recipientEmails = $data['recipient_emails'] ?? '';
        $subject = $data['subject'] ?? '';
        $body = $data['body'] ?? '';

        if (empty($recipientEmails) || empty($subject) || empty($body)) {
            showError('All fields are required.');
            redirect('communications/compose');
            return;
        }

        $emails = array_map('trim', explode(',', $recipientEmails));
        $sent = 0;
        $failed = 0;

        foreach ($emails as $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $failed++;
                continue;
            }
            try {
                $result = sendEmail($email, $subject, $body);
                if ($result) {
                    $sent++;
                } else {
                    $failed++;
                }
            } catch (Exception $e) {
                $failed++;
            }
        }

        Audit::log('create', 'bulk_email', 0, "Bulk email sent to {$sent} recipients");
        showSuccess("Email sent: {$sent} successful, {$failed} failed.");
        redirect('communications/sent');
    }
}
