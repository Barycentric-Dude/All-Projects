<?php
// ============================================================
// TRY ERP - CSRF Protection Middleware
// ============================================================

namespace App\Middleware;

class CsrfMiddleware
{
    public function handle()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            if (!\App\Core\Security::verifyCsrfToken($token)) {
                http_response_code(419);
                die('CSRF token mismatch');
            }
        }
    }
}
