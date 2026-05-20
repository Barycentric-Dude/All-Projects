<?php
class Audit {
    public static function log($action, $module, $recordId = null, $details = null) {
        $db = Database::getInstance();
        $userId = Session::userId() ?: 0;
        $ip = Security::getIP();
        $userAgent = Security::getUserAgent();
        $db->query("INSERT INTO audit_logs (user_id, action, module, record_id, details, ip_address, user_agent, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())")
            ->bind(1, $userId)
            ->bind(2, $action)
            ->bind(3, $module)
            ->bind(4, $recordId)
            ->bind(5, $details)
            ->bind(6, $ip)
            ->bind(7, $userAgent)
            ->execute();
        return $db->lastInsertId();
    }

    public static function login($userId, $status = 'success') {
        $db = Database::getInstance();
        $ip = Security::getIP();
        $userAgent = Security::getUserAgent();
        $db->query("INSERT INTO audit_logs (user_id, action, module, details, ip_address, user_agent, created_at) VALUES (?, 'login', 'auth', ?, ?, ?, NOW())")
            ->bind(1, $userId)
            ->bind(2, 'Login ' . $status)
            ->bind(3, $ip)
            ->bind(4, $userAgent)
            ->execute();
    }

    public static function logout($userId) {
        $db = Database::getInstance();
        $db->query("INSERT INTO audit_logs (user_id, action, module, details, ip_address, user_agent, created_at) VALUES (?, 'logout', 'auth', 'User logged out', ?, ?, NOW())")
            ->bind(1, $userId)
            ->bind(2, Security::getIP())
            ->bind(3, Security::getUserAgent())
            ->execute();
    }

    public static function getLogs($limit = 50, $offset = 0) {
        $db = Database::getInstance();
        return $db->query("SELECT l.*, u.full_name, u.email FROM audit_logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT ? OFFSET ?")
            ->bind(1, $limit, PDO::PARAM_INT)
            ->bind(2, $offset, PDO::PARAM_INT)
            ->resultSet();
    }

    public static function getByModule($module, $limit = 50) {
        $db = Database::getInstance();
        return $db->query("SELECT l.*, u.full_name FROM audit_logs l LEFT JOIN users u ON l.user_id = u.id WHERE l.module = ? ORDER BY l.created_at DESC LIMIT ?")
            ->bind(1, $module)
            ->bind(2, $limit, PDO::PARAM_INT)
            ->resultSet();
    }

    public static function getByUser($userId, $limit = 50) {
        $db = Database::getInstance();
        return $db->query("SELECT * FROM audit_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?")
            ->bind(1, $userId)
            ->bind(2, $limit, PDO::PARAM_INT)
            ->resultSet();
    }

    public static function countToday() {
        $db = Database::getInstance();
        return $db->query("SELECT COUNT(*) as count FROM audit_logs WHERE DATE(created_at) = CURDATE()")->single()->count;
    }

    public static function cleanOldLogs($days = 365) {
        $db = Database::getInstance();
        return $db->query("DELETE FROM audit_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)")
            ->bind(1, $days, PDO::PARAM_INT)
            ->execute();
    }
}
