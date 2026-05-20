<?php
// Auth controller - handles /api/auth/*

switch ($action) {
    case 'signup':
        if ($method !== 'POST') jsonError('Method not allowed', 405);
        $data = getJsonInput();
        if (!$data) jsonError('Request body is required');
        foreach (['username', 'email', 'password'] as $f) {
            if (empty($data[$f])) jsonError("$f is required");
        }
        if (fetchOne("SELECT id FROM users WHERE username = ?", [$data['username']])) jsonError('Username already exists');
        if (fetchOne("SELECT id FROM users WHERE email = ?", [$data['email']])) jsonError('Email already exists');
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);
        $role = $data['role'] ?? 'employee';
        executeSQL("INSERT INTO users (username, email, password_hash, role, employee_id, is_active) VALUES (?, ?, ?, ?, ?, 1)", [$data['username'], $data['email'], $hash, $role, $data['employee_id'] ?? null]);
        $userId = lastInsertId();
        $user = fetchOne("SELECT id, username, email, role, is_active, employee_id FROM users WHERE id = ?", [$userId]);
        auditLog('USER_SIGNUP', 'user', (int)$userId, null, $user);
        jsonResponse(['message' => 'User registered successfully', 'user' => $user], 201);

    case 'signin':
        if ($method !== 'POST') jsonError('Method not allowed', 405);
        $data = getJsonInput();
        if (!$data || empty($data['username']) || empty($data['password'])) jsonError('Username and password are required');
        $user = fetchOne("SELECT * FROM users WHERE (username = ? OR email = ?)", [$data['username'], $data['username']]);
        if (!$user) jsonError('Invalid credentials', 401);
        if (!$user['is_active']) jsonError('Account is deactivated', 401);
        if ($user['locked_until'] && strtotime($user['locked_until']) > time()) jsonError('Account locked. Try again later', 401);
        if (!password_verify($data['password'], $user['password_hash'])) {
            executeSQL("UPDATE users SET failed_login_attempts = failed_login_attempts + 1 WHERE id = ?", [$user['id']]);
            $user = fetchOne("SELECT * FROM users WHERE id = ?", [$user['id']]);
            if (($user['failed_login_attempts'] ?? 0) >= 5) {
                executeSQL("UPDATE users SET locked_until = DATE_ADD(NOW(), INTERVAL 30 MINUTE) WHERE id = ?", [$user['id']]);
                jsonError('Too many failed attempts. Account locked for 30 minutes', 401);
            }
            jsonError('Invalid credentials', 401);
        }
        executeSQL("UPDATE users SET failed_login_attempts = 0, locked_until = NULL, last_login = NOW() WHERE id = ?", [$user['id']]);
        $payload = ['user_id' => (int)$user['id'], 'role' => $user['role'], 'username' => $user['username'], 'employee_id' => $user['employee_id'] ? (int)$user['employee_id'] : null];
        $accessToken = createJWT($payload);
        $refreshPayload = $payload;
        $refreshToken = createJWT($refreshPayload, JWT_REFRESH_EXPIRY);
        $employee = null;
        if ($user['employee_id']) {
            $emp = fetchOne("SELECT e.*, d.name as department_name, des.name as designation_name FROM employees e LEFT JOIN departments d ON d.id = e.department_id LEFT JOIN designations des ON des.id = e.designation_id WHERE e.id = ?", [$user['employee_id']]);
            if ($emp) $employee = $emp;
        }
        $userData = ['id' => (int)$user['id'], 'username' => $user['username'], 'email' => $user['email'], 'role' => $user['role'], 'is_active' => (bool)$user['is_active'], 'employee_id' => $user['employee_id'] ? (int)$user['employee_id'] : null];
        auditLog('USER_SIGNIN', 'user', (int)$user['id']);
        jsonResponse(['message' => 'Login successful', 'user' => $userData, 'access_token' => $accessToken, 'refresh_token' => $refreshToken]);

    case 'refresh':
        if ($method !== 'POST') jsonError('Method not allowed', 405);
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!preg_match('/Bearer\s+(.+)/', $authHeader, $m)) jsonError('Refresh token required', 401);
        $payload = decodeJWT($m[1]);
        if (!$payload || !isset($payload['user_id'])) jsonError('Invalid refresh token', 401);
        $newPayload = ['user_id' => $payload['user_id'], 'role' => $payload['role'] ?? 'employee', 'username' => $payload['username'] ?? '', 'employee_id' => $payload['employee_id'] ?? null];
        $accessToken = createJWT($newPayload);
        jsonResponse(['access_token' => $accessToken]);

    case 'me':
        if ($method !== 'GET') jsonError('Method not allowed', 405);
        $authUser = requireAuth();
        $user = fetchOne("SELECT id, username, email, role, is_active, employee_id, last_login FROM users WHERE id = ?", [$authUser['user_id']]);
        if (!$user) jsonError('User not found', 404);
        if ($user['employee_id']) {
            $emp = fetchOne("SELECT e.*, d.name as department_name, des.name as designation_name FROM employees e LEFT JOIN departments d ON d.id = e.department_id LEFT JOIN designations des ON des.id = e.designation_id WHERE e.id = ?", [$user['employee_id']]);
            $user['employee'] = $emp;
        }
        jsonResponse(['user' => $user]);

    case 'change-password':
        if ($method !== 'POST') jsonError('Method not allowed', 405);
        $authUser = requireAuth();
        $data = getJsonInput();
        if (!$data || empty($data['old_password']) || empty($data['new_password'])) jsonError('Old and new passwords are required');
        $user = fetchOne("SELECT * FROM users WHERE id = ?", [$authUser['user_id']]);
        if (!$user || !password_verify($data['old_password'], $user['password_hash'])) jsonError('Current password is incorrect');
        executeSQL("UPDATE users SET password_hash = ? WHERE id = ?", [password_hash($data['new_password'], PASSWORD_BCRYPT), $authUser['user_id']]);
        auditLog('PASSWORD_CHANGE', 'user', (int)$authUser['user_id']);
        jsonResponse(['message' => 'Password changed successfully']);

    case 'users':
        if ($method === 'GET') {
            $authUser = requireRole(['admin', 'hr_manager']);
            $users = fetchAll("SELECT u.id, u.username, u.email, u.role, u.is_active, u.employee_id, u.last_login, e.first_name as emp_first_name, e.last_name as emp_last_name, e.employee_code as emp_code FROM users u LEFT JOIN employees e ON e.id = u.employee_id ORDER BY u.username");
            $result = array_map(function($u) {
                return ['id' => (int)$u['id'], 'username' => $u['username'], 'email' => $u['email'], 'role' => $u['role'], 'is_active' => (bool)$u['is_active'], 'employee_id' => $u['employee_id'] ? (int)$u['employee_id'] : null, 'last_login' => $u['last_login'], 'employee_name' => $u['emp_first_name'] ? ($u['emp_first_name'] . ' ' . ($u['emp_last_name'] ?? '')) : '', 'employee_code' => $u['emp_code'] ?? ''];
            }, $users);
            jsonResponse(['users' => $result]);
        } elseif ($method === 'POST') {
            $authUser = requireRole(['admin', 'hr_manager']);
            $data = getJsonInput();
            if (!$data) jsonError('Request body required');
            foreach (['username', 'email', 'password'] as $f) {
                if (empty($data[$f])) jsonError("$f is required");
            }
            if (fetchOne("SELECT id FROM users WHERE username = ? OR email = ?", [$data['username'], $data['email']])) jsonError('Username or email already exists');
            $hash = password_hash($data['password'], PASSWORD_BCRYPT);
            executeSQL("INSERT INTO users (username, email, password_hash, role, employee_id, is_active) VALUES (?, ?, ?, ?, ?, 1)", [$data['username'], $data['email'], $hash, $data['role'] ?? 'employee', $data['employee_id'] ?? null]);
            $userId = lastInsertId();
            $user = fetchOne("SELECT id, username, email, role, is_active, employee_id FROM users WHERE id = ?", [$userId]);
            auditLog('CREATE_USER', 'user', (int)$userId, null, ['username' => $user['username'], 'role' => $user['role']]);
            jsonResponse(['message' => 'User created', 'user' => $user], 201);
        }
        break;

    default:
        if ($id && $action === 'toggle-active' && $method === 'PUT') {
            $authUser = requireRole(['admin', 'hr_manager']);
            $user = fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
            if (!$user) jsonError('User not found', 404);
            if ((int)$user['id'] === (int)$authUser['user_id']) jsonError('Cannot deactivate yourself', 400);
            $newActive = $user['is_active'] ? 0 : 1;
            executeSQL("UPDATE users SET is_active = ? WHERE id = ?", [$newActive, $id]);
            $status = $newActive ? 'activated' : 'deactivated';
            auditLog('TOGGLE_USER', 'user', $id, null, ['is_active' => (bool)$newActive]);
            jsonResponse(['message' => "User $status", 'is_active' => (bool)$newActive]);
        } elseif ($id && $method === 'PUT') {
            $authUser = requireRole(['admin', 'hr_manager']);
            $user = fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
            if (!$user) jsonError('User not found', 404);
            $data = getJsonInput();
            if (!$data) jsonError('Request body required');
            $updates = [];
            $params = [];
            foreach (['username', 'email', 'role', 'employee_id'] as $f) {
                if (isset($data[$f])) { $updates[] = "$f = ?"; $params[] = $data[$f]; }
            }
            if (!empty($data['password'])) { $updates[] = "password_hash = ?"; $params[] = password_hash($data['password'], PASSWORD_BCRYPT); }
            if (!empty($updates)) {
                $params[] = $id;
                executeSQL("UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?", $params);
            }
            $user = fetchOne("SELECT id, username, email, role, is_active, employee_id FROM users WHERE id = ?", [$id]);
            auditLog('UPDATE_USER', 'user', $id, null, $user);
            jsonResponse(['message' => 'User updated', 'user' => $user]);
        } else {
            jsonError('Not Found', 404);
        }
}
