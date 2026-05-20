<?php
namespace App\Middleware;

use App\Helpers\JwtHelper;

class ApiAuthMiddleware
{
    public function handle(): void
    {
        // Check various places for the token: Authorization header, query param, or X-API-Key header
        $token = '';

        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? $_SERVER['HTTP_X_API_KEY'] ?? '';

        if (preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
            $token = $matches[1];
        } elseif (!empty($authHeader) && !preg_match('/^Bearer\s/i', $authHeader)) {
            $token = $authHeader; // X-API-Key or raw token
        }

        if (empty($token)) {
            $token = $_GET['token'] ?? '';
        }

        if (empty($token)) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Missing or invalid Authorization header', 'status' => 401]);
            exit;
        }

        $secret = getenv('JWT_SECRET') ?: 'zX9mP4kL7qR2vW8nB1jH5tY3cF6eA0dS';
        $payload = JwtHelper::decode($token, $secret);

        if (!$payload) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Invalid or expired token', 'status' => 401]);
            exit;
        }

        // Store user info for downstream use
        $_REQUEST['api_user_id'] = $payload['user_id'];
        $_REQUEST['api_entity_id'] = $payload['entity_id'] ?? null;
        $_REQUEST['api_username'] = $payload['username'] ?? '';
    }
}
