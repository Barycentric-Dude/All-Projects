<?php
// Leaves controller - handles /api/leaves/*

if ($action === 'types' && $method === 'GET') {
    requireAuth();
    $companyId = getQueryInt('company_id', 1);
    $all = getQueryParam('all');
    if ($all) $rows = fetchAll("SELECT * FROM leave_types WHERE company_id = ? ORDER BY name", [$companyId]);
    else $rows = fetchAll("SELECT * FROM leave_types WHERE company_id = ? AND is_active = 1 ORDER BY name", [$companyId]);
    jsonResponse(['leave_types' => $rows]);
}

if ($action === 'types' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $data = getJsonInput();
    if (!$data) jsonError('Request body required');
    foreach (['name', 'code', 'max_days_per_year'] as $f) { if (empty($data[$f])) jsonError("$f is required"); }
    if (fetchOne("SELECT id FROM leave_types WHERE code = ?", [strtoupper($data['code'])])) jsonError('Leave type with this code already exists');
    executeSQL("INSERT INTO leave_types (company_id, name, code, description, max_days_per_year, carry_forward_allowed, max_carry_forward_days, is_paid, requires_approval) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)", [$data['company_id'] ?? 1, $data['name'], strtoupper($data['code']), $data['description'] ?? '', (int)$data['max_days_per_year'], !empty($data['carry_forward_allowed']) ? 1 : 0, (int)($data['max_carry_forward_days'] ?? 0), !empty($data['is_paid']) ? 1 : 0, !empty($data['requires_approval']) ? 1 : 0]);
    $ltId = lastInsertId();
    $lt = fetchOne("SELECT * FROM leave_types WHERE id = ?", [$ltId]);
    auditLog('create_leave_type', 'leave_type', (int)$ltId, null, $data);
    jsonResponse(['message' => 'Leave type created', 'leave_type' => $lt], 201);
}

if ($action === 'types' && $id && $method === 'PUT') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $lt = fetchOne("SELECT * FROM leave_types WHERE id = ?", [$id]);
    if (!$lt) jsonError('Leave type not found', 404);
    $data = getJsonInput();
    if (!$data) jsonError('Request body required');
    $updates = []; $params = [];
    foreach (['name', 'description', 'max_days_per_year', 'max_carry_forward_days'] as $f) {
        if (isset($data[$f])) { $updates[] = "$f = ?"; $params[] = $data[$f]; }
    }
    foreach (['carry_forward_allowed', 'is_paid', 'requires_approval'] as $f) {
        if (isset($data[$f])) { $updates[] = "$f = ?"; $params[] = !empty($data[$f]) ? 1 : 0; }
    }
    if (!empty($updates)) { $params[] = $id; executeSQL("UPDATE leave_types SET " . implode(', ', $updates) . " WHERE id = ?", $params); }
    $lt = fetchOne("SELECT * FROM leave_types WHERE id = ?", [$id]);
    auditLog('update_leave_type', 'leave_type', $id, null, $data);
    jsonResponse(['message' => 'Leave type updated', 'leave_type' => $lt]);
}

if ($action === 'types' && $id && $method === 'DELETE') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $lt = fetchOne("SELECT id FROM leave_types WHERE id = ?", [$id]);
    if (!$lt) jsonError('Leave type not found', 404);
    executeSQL("UPDATE leave_types SET is_active = 0 WHERE id = ?", [$id]);
    auditLog('deactivate_leave_type', 'leave_type', $id);
    jsonResponse(['message' => 'Leave type deactivated']);
}

if ($action === 'balance' && $method === 'GET') {
    $authUser = requireAuth();
    $employeeId = getQueryInt('employee_id');
    $year = getQueryInt('year', (int)date('Y'));
    if ($authUser['role'] === 'employee') $employeeId = $authUser['employee_id'];
    if (!$employeeId) jsonError('employee_id is required');
    $rows = fetchAll("SELECT la.*, lt.name as leave_type_name, lt.code as leave_type_code FROM leave_allocations la JOIN leave_types lt ON lt.id = la.leave_type_id WHERE la.employee_id = ? AND la.year = ?", [$employeeId, $year]);
    jsonResponse(['balances' => $rows]);
}

if ($action === 'apply' && $method === 'POST') {
    $authUser = requireAuth();
    $data = getJsonInput();
    if (!$data) jsonError('Request body is required');
    foreach (['employee_id', 'leave_type_id', 'start_date', 'end_date', 'reason'] as $f) { if (empty($data[$f])) jsonError("$f is required"); }
    $start = new DateTime($data['start_date']);
    $end = new DateTime($data['end_date']);
    if ($start > $end) jsonError('Start date cannot be after end date');
    $totalDays = $start->diff($end)->days + 1;
    $leaveType = fetchOne("SELECT * FROM leave_types WHERE id = ?", [$data['leave_type_id']]);
    if (!$leaveType) jsonError('Leave type not found');
    $allocation = fetchOne("SELECT * FROM leave_allocations WHERE employee_id = ? AND leave_type_id = ? AND year = ?", [$data['employee_id'], $data['leave_type_id'], (int)$start->format('Y')]);
    if (!$allocation) jsonError('No leave allocation found for this year');
    if ((float)($allocation['balance_days'] ?? 0) < $totalDays) jsonError('Insufficient leave balance. Available: ' . ($allocation['balance_days'] ?? 0));
    $needsApproval = (bool)$leaveType['requires_approval'];
    $status = $needsApproval ? 'pending' : 'approved';
    executeSQL("INSERT INTO leaves (employee_id, leave_type_id, start_date, end_date, total_days, reason, status, applied_by, applied_at" . ($status === 'approved' ? ", approved_by, approved_at" : "") . ") VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW()" . ($status === 'approved' ? ", ?, NOW()" : "") . ")", $status === 'approved' ? [$data['employee_id'], $data['leave_type_id'], $data['start_date'], $data['end_date'], $totalDays, $data['reason'], $status, $authUser['user_id'], $authUser['user_id']] : [$data['employee_id'], $data['leave_type_id'], $data['start_date'], $data['end_date'], $totalDays, $data['reason'], $status, $authUser['user_id']]);
    $leaveId = lastInsertId();
    if ($status === 'approved') {
        executeSQL("UPDATE leave_allocations SET used_days = (used_days + ?) WHERE id = ?", [$totalDays, $allocation['id']]);
    }
    $leave = fetchOne("SELECT l.*, lt.name as leave_type_name, lt.code as leave_type_code FROM leaves l JOIN leave_types lt ON lt.id = l.leave_type_id WHERE l.id = ?", [$leaveId]);
    auditLog('LEAVE_APPLY', 'leave', (int)$leaveId, null, $leave);
    jsonResponse(['message' => 'Leave application submitted successfully', 'leave' => $leave], 201);
}

if ($id && $action === 'approve' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $leave = fetchOne("SELECT * FROM leaves WHERE id = ?", [$id]);
    if (!$leave) jsonError('Leave not found', 404);
    if ($leave['status'] !== 'pending') jsonError('Leave is already ' . $leave['status']);
    executeSQL("UPDATE leaves SET status = 'approved', approved_by = ?, approved_at = NOW() WHERE id = ?", [$authUser['user_id'], $id]);
    executeSQL("UPDATE leave_allocations SET used_days = (used_days + ?) WHERE employee_id = ? AND leave_type_id = ? AND year = ?", [(float)$leave['total_days'], $leave['employee_id'], $leave['leave_type_id'], (int)(new DateTime($leave['start_date']))->format('Y')]);
    auditLog('LEAVE_APPROVE', 'leave', $id);
    $leave = fetchOne("SELECT l.*, lt.name as leave_type_name, lt.code as leave_type_code FROM leaves l JOIN leave_types lt ON lt.id = l.leave_type_id WHERE l.id = ?", [$id]);
    jsonResponse(['message' => 'Leave approved successfully', 'leave' => $leave]);
}

if ($id && $action === 'reject' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $leave = fetchOne("SELECT * FROM leaves WHERE id = ?", [$id]);
    if (!$leave) jsonError('Leave not found', 404);
    if ($leave['status'] !== 'pending') jsonError('Leave is already ' . $leave['status']);
    $data = getJsonInput() ?: [];
    executeSQL("UPDATE leaves SET status = 'rejected', approved_by = ?, approved_at = NOW(), rejection_reason = ? WHERE id = ?", [$authUser['user_id'], $data['reason'] ?? 'No reason provided', $id]);
    auditLog('LEAVE_REJECT', 'leave', $id);
    $leave = fetchOne("SELECT l.*, lt.name as leave_type_name, lt.code as leave_type_code FROM leaves l JOIN leave_types lt ON lt.id = l.leave_type_id WHERE l.id = ?", [$id]);
    jsonResponse(['message' => 'Leave rejected', 'leave' => $leave]);
}

if ($action === 'allocations' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $data = getJsonInput();
    if (!$data || empty($data['employee_ids']) || empty($data['leave_type_id']) || empty($data['year'])) jsonError('employee_ids, leave_type_id, and year are required');
    $leaveType = fetchOne("SELECT * FROM leave_types WHERE id = ?", [$data['leave_type_id']]);
    if (!$leaveType) jsonError('Leave type not found', 404);
    $allocated = 0;
    foreach ($data['employee_ids'] as $empId) {
        $existing = fetchOne("SELECT id FROM leave_allocations WHERE employee_id = ? AND leave_type_id = ? AND year = ?", [$empId, $data['leave_type_id'], $data['year']]);
        $days = $data['days'] ?? $leaveType['max_days_per_year'];
        if ($existing) {
            executeSQL("UPDATE leave_allocations SET allocated_days = ? WHERE id = ?", [$days, $existing['id']]);
        } else {
            executeSQL("INSERT INTO leave_allocations (employee_id, leave_type_id, year, allocated_days, used_days) VALUES (?, ?, ?, ?, 0)", [$empId, $data['leave_type_id'], $data['year'], $days]);
        }
        $allocated++;
    }
    jsonResponse(['message' => "Leave allocated to $allocated employees", 'allocated_count' => $allocated]);
}

if (empty($action) && $method === 'GET') {
    $authUser = requireAuth();
    $page = getQueryInt('page', 1);
    $perPage = getQueryInt('per_page', 20);
    $employeeId = getQueryInt('employee_id');
    $status = getQueryParam('status');
    $leaveTypeId = getQueryInt('leave_type_id');
    if ($authUser['role'] === 'employee') $employeeId = $authUser['employee_id'];
    [$offset, $perPage, $page] = getPagination($page, $perPage);
    $where = []; $params = [];
    if ($employeeId) { $where[] = "l.employee_id = ?"; $params[] = $employeeId; }
    if ($status) { $where[] = "l.status = ?"; $params[] = $status; }
    if ($leaveTypeId) { $where[] = "l.leave_type_id = ?"; $params[] = $leaveTypeId; }
    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $total = fetchOne("SELECT COUNT(*) as cnt FROM leaves l $whereClause", $params)['cnt'];
    $rows = fetchAll("SELECT l.*, lt.name as leave_type_name, lt.code as leave_type_code FROM leaves l JOIN leave_types lt ON lt.id = l.leave_type_id $whereClause ORDER BY l.applied_at DESC LIMIT $perPage OFFSET $offset", $params);
    jsonResponse(['leaves' => $rows, 'total' => (int)$total, 'page' => $page, 'per_page' => $perPage]);
}

if (!isset($resource)) jsonError('Not Found', 404);
