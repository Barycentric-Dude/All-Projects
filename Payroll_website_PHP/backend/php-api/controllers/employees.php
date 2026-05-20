<?php
// Employees controller - handles /api/employees/*

function getEmployeeData(array $data): array {
    return [
        'company_id' => $data['company_id'] ?? 1,
        'location_id' => $data['location_id'] ?? null,
        'department_id' => $data['department_id'] ?? null,
        'designation_id' => $data['designation_id'] ?? null,
        'employee_code' => $data['employee_code'],
        'first_name' => $data['first_name'],
        'last_name' => $data['last_name'] ?? null,
        'email' => $data['email'],
        'phone' => $data['phone'] ?? null,
        'date_of_birth' => $data['date_of_birth'] ?? null,
        'gender' => $data['gender'] ?? null,
        'marital_status' => $data['marital_status'] ?? null,
        'pan' => $data['pan'] ?? null,
        'aadhaar' => $data['aadhaar'] ?? null,
        'uan' => $data['uan'] ?? null,
        'esi_number' => $data['esi_number'] ?? null,
        'bank_name' => $data['bank_name'] ?? null,
        'account_number' => $data['account_number'] ?? null,
        'ifsc_code' => $data['ifsc_code'] ?? null,
        'branch_name' => $data['branch_name'] ?? null,
        'date_of_joining' => $data['date_of_joining'],
        'date_of_exit' => $data['date_of_exit'] ?? null,
        'employment_type' => $data['employment_type'] ?? 'permanent',
        'status' => $data['status'] ?? 'active',
        'current_address' => $data['current_address'] ?? null,
        'current_city' => $data['current_city'] ?? null,
        'current_state' => $data['current_state'] ?? null,
        'current_pincode' => $data['current_pincode'] ?? null,
        'permanent_address' => $data['permanent_address'] ?? null,
        'permanent_city' => $data['permanent_city'] ?? null,
        'permanent_state' => $data['permanent_state'] ?? null,
        'permanent_pincode' => $data['permanent_pincode'] ?? null,
        'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
        'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
        'emergency_contact_relation' => $data['emergency_contact_relation'] ?? null,
        'ctc' => $data['ctc'] ?? 0,
    ];
}

if (empty($action) && $method === 'GET') {
    $authUser = requireAuth();
    $page = getQueryInt('page', 1);
    $perPage = getQueryInt('per_page', 20);
    $status = getQueryParam('status');
    $departmentId = getQueryInt('department_id');
    $search = getQueryParam('search');
    [$offset, $perPage, $page] = getPagination($page, $perPage);

    $where = [];
    $params = [];

    if ($authUser['role'] === 'employee') {
        $where[] = "e.id = ?"; $params[] = $authUser['employee_id'];
    }
    if ($status) { $where[] = "e.status = ?"; $params[] = $status; }
    if ($departmentId) { $where[] = "e.department_id = ?"; $params[] = $departmentId; }
    if ($search) { $where[] = "(e.first_name LIKE ? OR e.last_name LIKE ? OR e.employee_code LIKE ? OR e.email LIKE ?)"; $s = "%$search%"; $params = array_merge($params, [$s, $s, $s, $s]); }

    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $total = fetchOne("SELECT COUNT(*) as cnt FROM employees e $whereClause", $params)['cnt'];
    $rows = fetchAll("SELECT e.*, d.name as department_name, des.name as designation_name, l.name as location_name FROM employees e LEFT JOIN departments d ON d.id = e.department_id LEFT JOIN designations des ON des.id = e.designation_id LEFT JOIN locations l ON l.id = e.location_id $whereClause ORDER BY e.employee_code LIMIT $perPage OFFSET $offset", $params);

    $includeSensitive = in_array($authUser['role'], ['admin', 'hr_manager']);
    $employees = array_map(function($r) use ($includeSensitive) {
        $d = ['id' => (int)$r['id'], 'company_id' => (int)$r['company_id'], 'employee_code' => $r['employee_code'], 'first_name' => $r['first_name'], 'last_name' => $r['last_name'], 'full_name' => trim($r['first_name'] . ' ' . ($r['last_name'] ?? '')), 'email' => $r['email'], 'phone' => $r['phone'], 'department_id' => $r['department_id'] ? (int)$r['department_id'] : null, 'designation_id' => $r['designation_id'] ? (int)$r['designation_id'] : null, 'department' => $r['department_name'] ? ['id' => (int)$r['department_id'], 'name' => $r['department_name']] : null, 'designation' => $r['designation_name'] ? ['id' => (int)$r['designation_id'], 'name' => $r['designation_name']] : null, 'status' => $r['status'], 'ctc' => (float)$r['ctc'], 'date_of_joining' => $r['date_of_joining'], 'employment_type' => $r['employment_type']];
        if ($includeSensitive) {
            $d['pan'] = $r['pan']; $d['aadhaar'] = $r['aadhaar']; $d['uan'] = $r['uan']; $d['esi_number'] = $r['esi_number']; $d['bank_name'] = $r['bank_name']; $d['account_number'] = $r['account_number']; $d['ifsc_code'] = $r['ifsc_code']; $d['gender'] = $r['gender']; $d['date_of_birth'] = $r['date_of_birth']; $d['current_city'] = $r['current_city']; $d['current_state'] = $r['current_state'];
        }
        return $d;
    }, $rows);
    jsonResponse(['employees' => $employees, 'total' => (int)$total, 'page' => $page, 'per_page' => $perPage, 'pages' => ceil($total / $perPage)]);
}

if (empty($action) && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $data = getJsonInput();
    if (!$data) jsonError('Request body is required');
    foreach (['employee_code', 'first_name', 'email', 'date_of_joining', 'ctc'] as $f) {
        if (empty($data[$f])) jsonError("$f is required");
    }
    if (fetchOne("SELECT id FROM employees WHERE employee_code = ?", [$data['employee_code']])) jsonError('Employee code already exists');
    if (fetchOne("SELECT id FROM employees WHERE email = ?", [$data['email']])) jsonError('Email already exists');

    $emp = getEmployeeData($data);
    $emp['created_by'] = $authUser['user_id'];
    $cols = implode(', ', array_keys($emp));
    $placeholders = implode(', ', array_fill(0, count($emp), '?'));
    executeSQL("INSERT INTO employees ($cols) VALUES ($placeholders)", array_values($emp));
    $empId = lastInsertId();
    $new = fetchOne("SELECT e.*, d.name as department_name, des.name as designation_name FROM employees e LEFT JOIN departments d ON d.id = e.department_id LEFT JOIN designations des ON des.id = e.designation_id WHERE e.id = ?", [$empId]);
    auditLog('EMPLOYEE_CREATE', 'employee', (int)$empId, null, $new);
    jsonResponse(['message' => 'Employee created successfully', 'employee' => $new], 201);
}

if ($id && empty($action) && $method === 'GET') {
    $authUser = requireAuth();
    if ($authUser['role'] === 'employee' && ($authUser['employee_id'] ?? 0) !== $id) jsonError('Access denied', 403);
    $emp = fetchOne("SELECT e.*, d.name as department_name, des.name as designation_name, l.name as location_name FROM employees e LEFT JOIN departments d ON d.id = e.department_id LEFT JOIN designations des ON des.id = e.designation_id LEFT JOIN locations l ON l.id = e.location_id WHERE e.id = ?", [$id]);
    if (!$emp) jsonError('Employee not found', 404);
    jsonResponse(['employee' => $emp]);
}

if ($id && empty($action) && $method === 'PUT') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $emp = fetchOne("SELECT * FROM employees WHERE id = ?", [$id]);
    if (!$emp) jsonError('Employee not found', 404);
    $data = getJsonInput();
    if (!$data) jsonError('Request body is required');
    $updatable = ['location_id', 'department_id', 'designation_id', 'last_name', 'phone', 'date_of_birth', 'gender', 'marital_status', 'pan', 'aadhaar', 'uan', 'esi_number', 'bank_name', 'account_number', 'ifsc_code', 'branch_name', 'date_of_joining', 'date_of_exit', 'employment_type', 'status', 'current_address', 'current_city', 'current_state', 'current_pincode', 'permanent_address', 'permanent_city', 'permanent_state', 'permanent_pincode', 'emergency_contact_name', 'emergency_contact_phone', 'emergency_contact_relation', 'ctc'];
    $updates = []; $params = [];
    foreach ($updatable as $f) {
        if (array_key_exists($f, $data)) { $updates[] = "$f = ?"; $params[] = $data[$f]; }
    }
    if (!empty($updates)) {
        $params[] = $id;
        executeSQL("UPDATE employees SET " . implode(', ', $updates) . " WHERE id = ?", $params);
    }
    $new = fetchOne("SELECT e.*, d.name as department_name, des.name as designation_name FROM employees e LEFT JOIN departments d ON d.id = e.department_id LEFT JOIN designations des ON des.id = e.designation_id WHERE e.id = ?", [$id]);
    auditLog('EMPLOYEE_UPDATE', 'employee', $id, $emp, $new);
    jsonResponse(['message' => 'Employee updated successfully', 'employee' => $new]);
}

if ($id && empty($action) && $method === 'DELETE') {
    requireRole(['admin']);
    $emp = fetchOne("SELECT id FROM employees WHERE id = ?", [$id]);
    if (!$emp) jsonError('Employee not found', 404);
    executeSQL("UPDATE employees SET status = 'terminated' WHERE id = ?", [$id]);
    auditLog('EMPLOYEE_DELETE', 'employee', $id);
    jsonResponse(['message' => 'Employee marked as terminated']);
}

if ($action === 'departments' && $method === 'GET') {
    requireAuth();
    $companyId = getQueryInt('company_id', 1);
    $rows = fetchAll("SELECT * FROM departments WHERE company_id = ? AND is_active = 1 ORDER BY name", [$companyId]);
    jsonResponse(['departments' => $rows]);
}

if ($action === 'designations' && $method === 'GET') {
    requireAuth();
    $companyId = getQueryInt('company_id', 1);
    $rows = fetchAll("SELECT * FROM designations WHERE company_id = ? AND is_active = 1 ORDER BY name", [$companyId]);
    jsonResponse(['designations' => $rows]);
}

if ($action === 'locations' && $method === 'GET') {
    requireAuth();
    $companyId = getQueryInt('company_id', 1);
    $rows = fetchAll("SELECT * FROM locations WHERE company_id = ? AND is_active = 1 ORDER BY name", [$companyId]);
    jsonResponse(['locations' => $rows]);
}

if ($action === 'bulk' && $method === 'POST') {
    requireRole(['admin', 'hr_manager']);
    $data = getJsonInput();
    if (!$data || !isset($data['employees'])) jsonError('Array of employees is required');
    $created = []; $errors = [];
    foreach ($data['employees'] as $empData) {
        try {
            if (empty($empData['employee_code'])) { $errors[] = ['employee_code' => $empData['employee_code'] ?? '', 'error' => 'Missing employee_code']; continue; }
            if (fetchOne("SELECT id FROM employees WHERE employee_code = ?", [$empData['employee_code']])) { $errors[] = ['employee_code' => $empData['employee_code'], 'error' => 'Already exists']; continue; }
            $d = getEmployeeData($empData);
            $cols = implode(', ', array_keys($d));
            $placeholders = implode(', ', array_fill(0, count($d), '?'));
            executeSQL("INSERT INTO employees ($cols) VALUES ($placeholders)", array_values($d));
            $created[] = fetchOne("SELECT * FROM employees WHERE id = ?", [lastInsertId()]);
        } catch (\Exception $e) {
            $errors[] = ['employee_code' => $empData['employee_code'] ?? '', 'error' => $e->getMessage()];
        }
    }
    jsonResponse(['message' => 'Created ' . count($created) . ' employees', 'created' => $created, 'errors' => $errors], 201);
}

if (!$resource) jsonError('Not Found', 404);
