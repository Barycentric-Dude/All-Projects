<?php
// ============================================================
// TRY ERP - Role-Based Middleware
// ============================================================

namespace App\Middleware;

class RoleMiddleware
{
    private $roles = [];

    public function __construct(...$roles)
    {
        $this->roles = $roles;
    }

    public function handle()
    {
        $auth = \App\Core\Auth::getInstance();

        if (!$auth->check()) {
            header('Location: /login');
            exit;
        }

        if ($auth->isAdmin()) {
            return;
        }

        foreach ($this->roles as $role) {
            if ($auth->hasRole($role)) {
                return;
            }
        }

        http_response_code(403);
        die('Access denied: insufficient permissions');
    }
}
