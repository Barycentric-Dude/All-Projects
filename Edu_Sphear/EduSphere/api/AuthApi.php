<?php
require_once __DIR__ . '/../controllers/BaseController.php';
require_once __DIR__ . '/../models/auth/User.php';

class AuthApi extends BaseController {

    public function post($id = null, $sub = null) {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) $data = $_POST;
        switch ($sub ?: 'login') {
            case 'login':
                $userModel = new User();
                if ($userModel->authenticate($data['email'] ?? '', $data['password'] ?? '')) {
                    $userModel->loadPermissionsIntoSession(Session::userId());
                    return ['success' => true, 'token' => session_id(), 'user' => [
                        'id' => Session::userId(),
                        'name' => Session::userName(),
                        'email' => Session::userEmail(),
                        'role' => Session::userRole(),
                    ]];
                }
                http_response_code(401);
                return ['success' => false, 'message' => 'Invalid credentials'];
            case 'logout':
                $userModel = new User();
                $userModel->logout();
                return ['success' => true, 'message' => 'Logged out'];
            default:
                http_response_code(404);
                return ['error' => 'Unknown endpoint'];
        }
    }

    public function get($id = null, $sub = null) {
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            return ['error' => 'Unauthorized'];
        }
        return ['user' => [
            'id' => Session::userId(),
            'name' => Session::userName(),
            'email' => Session::userEmail(),
            'role' => Session::userRole(),
        ]];
    }
}
