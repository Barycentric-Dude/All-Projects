<?php
class Logger
{
    public static function log(string $action, string $module, ?int $referenceId = null, ?string $description = null): void
    {
        if (!Auth::check()) return;

        try {
            $db = Database::getInstance();
            $db->insert('audit_logs', [
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => $module,
                'reference_id' => $referenceId,
                'description' => $description,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            ]);
        } catch (\Exception $e) {
        }
    }

    public static function logCreate(string $module, int $referenceId, string $description): void
    {
        self::log('create', $module, $referenceId, $description);
    }

    public static function logUpdate(string $module, int $referenceId, string $description): void
    {
        self::log('update', $module, $referenceId, $description);
    }

    public static function logDelete(string $module, int $referenceId, string $description): void
    {
        self::log('delete', $module, $referenceId, $description);
    }

    public static function logLogin(int $userId): void
    {
        self::log('login', 'auth', $userId, 'User logged in');
    }

    public static function logLogout(int $userId): void
    {
        self::log('logout', 'auth', $userId, 'User logged out');
    }
}
