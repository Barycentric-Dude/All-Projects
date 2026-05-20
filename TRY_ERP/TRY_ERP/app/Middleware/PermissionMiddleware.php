<?php
// ============================================================
// TRY ERP - Permission Middleware
// ============================================================

namespace App\Middleware;

class PermissionMiddleware
{
    private $permission;

    public function __construct($permission)
    {
        $this->permission = $permission;
    }

    public function handle()
    {
        $auth = \App\Core\Auth::getInstance();

        if (!$auth->check()) {
            header('Location: /login');
            exit;
        }

        if (!$auth->hasPermission($this->permission)) {
            http_response_code(403);
            die('Access denied: missing permission "' . $this->permission . '"');
        }
    }
}
