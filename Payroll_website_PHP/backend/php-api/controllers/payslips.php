<?php
// Payslips controller - handles /api/payslips/*

if (empty($action) && $method === 'GET') {
    $authUser = requireAuth();
    $page = getQueryInt('page', 1);
    $perPage = getQueryInt('per_page', 20);
    $employeeId = getQueryInt('employee_id');
    $year = getQueryInt('year');
    if ($authUser['role'] === 'employee') $employeeId = $authUser['employee_id'];
    [$offset, $perPage, $page] = getPagination($page, $perPage);
    $where = []; $params = [];
    if ($employeeId) { $where[] = "p.employee_id = ?"; $params[] = $employeeId; }
    if ($year) { $where[] = "p.year = ?"; $params[] = $year; }
    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $total = fetchOne("SELECT COUNT(*) as cnt FROM payslips p $whereClause", $params)['cnt'];
    $rows = fetchAll("SELECT p.*, e.employee_code, e.first_name, e.last_name FROM payslips p JOIN employees e ON e.id = p.employee_id $whereClause ORDER BY p.year DESC, p.month DESC LIMIT $perPage OFFSET $offset", $params);
    jsonResponse(['payslips' => $rows, 'total' => (int)$total, 'page' => $page, 'per_page' => $perPage]);
}

if ($id && empty($action) && $method === 'GET') {
    $authUser = requireAuth();
    $payslip = fetchOne("SELECT * FROM payslips WHERE id = ?", [$id]);
    if (!$payslip) jsonError('Payslip not found', 404);
    if ($authUser['role'] === 'employee' && (int)$payslip['employee_id'] !== (int)$authUser['employee_id']) jsonError('Access denied', 403);
    $record = fetchOne("SELECT pr.*, e.employee_code, e.first_name, e.last_name FROM payroll_records pr JOIN employees e ON e.id = pr.employee_id WHERE pr.id = ?", [$payslip['payroll_record_id']]);
    jsonResponse(['payslip' => $payslip, 'record' => $record]);
}

if ($id && $action === 'download' && $method === 'GET') {
    $authUser = requireAuth();
    $payslip = fetchOne("SELECT * FROM payslips WHERE id = ?", [$id]);
    if (!$payslip || !$payslip['file_path']) jsonError('Payslip not found', 404);
    if ($authUser['role'] === 'employee' && (int)$payslip['employee_id'] !== (int)$authUser['employee_id']) jsonError('Access denied', 403);
    $filePath = $payslip['file_path'];
    if (!file_exists($filePath)) jsonError('File not found', 404);
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="payslip_' . $payslip['month'] . '_' . $payslip['year'] . '.pdf"');
    readfile($filePath);
    exit;
}

if (!isset($resource)) jsonError('Not Found', 404);
