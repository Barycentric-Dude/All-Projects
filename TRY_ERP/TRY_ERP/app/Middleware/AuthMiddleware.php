<?php
// ============================================================
// TRY ERP - Authentication Middleware
// ============================================================

namespace App\Middleware;

class AuthMiddleware
{
    public function handle()
    {
        $auth = \App\Core\Auth::getInstance();
        if (!$auth->check()) {
            header('Location: /login');
            exit;
        }
    }
}
