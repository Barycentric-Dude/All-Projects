<?php
// ============================================================
// TRY ERP - Entity Context Middleware
// ============================================================

namespace App\Middleware;

class EntityMiddleware
{
    public function handle()
    {
        $auth = \App\Core\Auth::getInstance();

        if (!$auth->check()) {
            header('Location: /login');
            exit;
        }

        if (!$auth->getCurrentEntityId()) {
            header('Location: /entities/select');
            exit;
        }
    }
}
