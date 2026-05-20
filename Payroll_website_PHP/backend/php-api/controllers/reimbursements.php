<?php
// Reimbursements controller - handles /api/reimbursements/*

if ($action === 'types' && $method === 'GET') {
    requireAuth();
    $companyId = getQueryInt('company_id', 1);
    $rows = fetchAll("SELECT * FROM reimbursement_types WHERE company_id = ? AND is_active = 1", [$companyId]);
    jsonResponse(['types' => $rows]);
}

if (empty($action) && $method === 'GET') {
    $authUser = requireAuth();
    $page = getQueryInt('page', 1);
    $perPage = getQueryInt('per_page', 20);
    $employeeId = getQueryInt('employee_id');
    $status = getQueryParam('status');
    if ($authUser['role'] === 'employee') $employeeId = $authUser['employee_id'];
    [$offset, $perPage, $page] = getPagination($page, $perPage);
    $where = []; $params = [];
    if ($employeeId) { $where[] = "r.employee_id = ?"; $params[] = $employeeId; }
    if ($status) { $where[] = "r.status = ?"; $params[] = $status; }
    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $total = fetchOne("SELECT COUNT(*) as cnt FROM reimbursements r $whereClause", $params)['cnt'];
    $rows = fetchAll("SELECT r.*, rt.name as reimbursement_type_name FROM reimbursements r JOIN reimbursement_types rt ON rt.id = r.reimbursement_type_id $whereClause ORDER BY r.applied_at DESC LIMIT $perPage OFFSET $offset", $params);
    jsonResponse(['reimbursements' => $rows, 'total' => (int)$total, 'page' => $page, 'per_page' => $perPage]);
}

if ($action === 'claim' && $method === 'POST') {
    $authUser = requireAuth();
    $data = getJsonInput();
    if (!$data) jsonError('Request body is required');
    foreach (['employee_id', 'reimbursement_type_id', 'amount', 'expense_date', 'description'] as $f) { if (empty($data[$f])) jsonError("$f is required"); }
    $reimbType = fetchOne("SELECT * FROM reimbursement_types WHERE id = ?", [$data['reimbursement_type_id']]);
    if (!$reimbType) jsonError('Reimbursement type not found', 404);
    if ($reimbType['max_amount'] && (float)$data['amount'] > (float)$reimbType['max_amount']) jsonError('Amount exceeds maximum limit of ' . $reimbType['max_amount']);
    executeSQL("INSERT INTO reimbursements (employee_id, reimbursement_type_id, amount, expense_date, description, bill_file, status, applied_by, applied_at) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, NOW())", [$data['employee_id'], $data['reimbursement_type_id'], $data['amount'], $data['expense_date'], $data['description'], $data['bill_file'] ?? null, $authUser['user_id']]);
    $rId = lastInsertId();
    $reimb = fetchOne("SELECT r.*, rt.name as reimbursement_type_name FROM reimbursements r JOIN reimbursement_types rt ON rt.id = r.reimbursement_type_id WHERE r.id = ?", [$rId]);
    auditLog('REIMBURSEMENT_CLAIM', 'reimbursement', (int)$rId, null, $reimb);
    jsonResponse(['message' => 'Claim submitted successfully', 'reimbursement' => $reimb], 201);
}

if ($id && $action === 'approve' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $reimb = fetchOne("SELECT * FROM reimbursements WHERE id = ?", [$id]);
    if (!$reimb) jsonError('Reimbursement not found', 404);
    if ($reimb['status'] !== 'pending') jsonError('Reimbursement is already ' . $reimb['status']);
    executeSQL("UPDATE reimbursements SET status = 'approved', approved_by = ?, approved_at = NOW() WHERE id = ?", [$authUser['user_id'], $id]);
    auditLog('REIMBURSEMENT_APPROVE', 'reimbursement', $id);
    $reimb = fetchOne("SELECT r.*, rt.name as reimbursement_type_name FROM reimbursements r JOIN reimbursement_types rt ON rt.id = r.reimbursement_type_id WHERE r.id = ?", [$id]);
    jsonResponse(['message' => 'Reimbursement approved', 'reimbursement' => $reimb]);
}

if ($id && $action === 'reject' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $reimb = fetchOne("SELECT * FROM reimbursements WHERE id = ?", [$id]);
    if (!$reimb) jsonError('Reimbursement not found', 404);
    if ($reimb['status'] !== 'pending') jsonError('Reimbursement is already ' . $reimb['status']);
    $data = getJsonInput() ?: [];
    executeSQL("UPDATE reimbursements SET status = 'rejected', approved_by = ?, approved_at = NOW(), rejection_reason = ? WHERE id = ?", [$authUser['user_id'], $data['reason'] ?? 'No reason provided', $id]);
    auditLog('REIMBURSEMENT_REJECT', 'reimbursement', $id);
    $reimb = fetchOne("SELECT r.*, rt.name as reimbursement_type_name FROM reimbursements r JOIN reimbursement_types rt ON rt.id = r.reimbursement_type_id WHERE r.id = ?", [$id]);
    jsonResponse(['message' => 'Reimbursement rejected', 'reimbursement' => $reimb]);
}

if (!isset($resource)) jsonError('Not Found', 404);
