<?php
// Payroll controller - handles /api/payroll/*
require_once __DIR__ . '/../services/formula_engine.php';

$engine = new FormulaEngine();

if ($action === 'runs' && $method === 'GET') {
    requireAuth();
    $companyId = getQueryInt('company_id', 1);
    $year = getQueryInt('year');
    $status = getQueryParam('status');
    $where = ["company_id = ?"]; $params = [$companyId];
    if ($year) { $where[] = "year = ?"; $params[] = $year; }
    if ($status) { $where[] = "status = ?"; $params[] = $status; }
    $rows = fetchAll("SELECT * FROM payroll_runs WHERE " . implode(' AND ', $where) . " ORDER BY year DESC, month DESC", $params);
    jsonResponse(['payroll_runs' => $rows]);
}

if ($action === 'runs' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $data = getJsonInput();
    if (!$data || empty($data['month']) || empty($data['year'])) jsonError('Month and year are required');
    $companyId = $data['company_id'] ?? 1;
    if (fetchOne("SELECT id FROM payroll_runs WHERE company_id = ? AND month = ? AND year = ?", [$companyId, $data['month'], $data['year']])) jsonError('Payroll run already exists for this month');
    executeSQL("INSERT INTO payroll_runs (company_id, month, year, status) VALUES (?, ?, ?, 'draft')", [$companyId, $data['month'], $data['year']]);
    $runId = lastInsertId();
    $run = fetchOne("SELECT * FROM payroll_runs WHERE id = ?", [$runId]);
    jsonResponse(['message' => 'Payroll run created', 'payroll_run' => $run], 201);
}

if ($id && $action === 'process' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $run = fetchOne("SELECT * FROM payroll_runs WHERE id = ?", [$id]);
    if (!$run) jsonError('Payroll run not found', 404);
    if (in_array($run['status'], ['completed', 'locked'])) jsonError('Payroll run is already ' . $run['status']);
    executeSQL("UPDATE payroll_runs SET status = 'processing' WHERE id = ?", [$id]);
    $employees = fetchAll("SELECT * FROM employees WHERE company_id = ? AND status = 'active'", [$run['company_id']]);
    $state = 'Maharashtra';
    if (!empty($employees)) {
        $loc = fetchOne("SELECT state FROM locations WHERE id = ?", [$employees[0]['location_id']]);
        if ($loc && $loc['state']) $state = $loc['state'];
    }
    $totalEarnings = 0; $totalDeductions = 0; $totalNet = 0; $processed = 0; $errors = [];

    foreach ($employees as $emp) {
        try {
            $startDate = sprintf('%04d-%02d-01', $run['year'], $run['month']);
            $endDate = $run['month'] == 12 ? sprintf('%04d-01-01', $run['year'] + 1) : sprintf('%04d-%02d-01', $run['year'], $run['month'] + 1);
            $att = fetchAll("SELECT status FROM attendance WHERE employee_id = ? AND attendance_date >= ? AND attendance_date < ?", [$emp['id'], $startDate, $endDate]);
            $daysPresent = count(array_filter($att, fn($a) => in_array($a['status'], ['present', 'late'])));
            $daysAbsent = count(array_filter($att, fn($a) => $a['status'] === 'absent'));
            $daysLeave = count(array_filter($att, fn($a) => $a['status'] === 'on_leave'));
            $daysWorked = $daysPresent + $daysLeave;

            $existingRecord = fetchOne("SELECT id FROM payroll_records WHERE payroll_run_id = ? AND employee_id = ?", [$id, $emp['id']]);
            if ($existingRecord) {
                executeSQL("DELETE FROM payroll_component_values WHERE payroll_record_id = ?", [$existingRecord['id']]);
                executeSQL("DELETE FROM payroll_records WHERE id = ?", [$existingRecord['id']]);
            }

            $result = $engine->calculatePayroll((int)$run['company_id'], (int)$emp['id'], (float)($emp['ctc'] ?? 0), (int)$run['month'], (int)$run['year'], $state);

            executeSQL("INSERT INTO payroll_records (payroll_run_id, employee_id, gross_salary, total_earnings, total_deductions, net_salary, days_worked, days_present, days_absent, days_leave, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'processed')", [$id, $emp['id'], $result['gross_salary'], $result['total_earnings'], $result['total_deductions'], $result['net_salary'], $daysWorked, $daysPresent, $daysAbsent, $daysLeave]);
            $recordId = lastInsertId();

            foreach (['earnings', 'deductions'] as $type) {
                foreach ($result[$type] as $compCode => $value) {
                    $comp = fetchOne("SELECT id FROM salary_components WHERE company_id = ? AND code = ?", [$run['company_id'], $compCode]);
                    if ($comp) {
                        executeSQL("INSERT INTO payroll_component_values (payroll_record_id, component_id, value, formula_used) VALUES (?, ?, ?, ?)", [$recordId, $comp['id'], $value, $result['formulas_used'][$compCode] ?? null]);
                    }
                }
            }

            $totalEarnings += $result['total_earnings'];
            $totalDeductions += $result['total_deductions'];
            $totalNet += $result['net_salary'];
            $processed++;
        } catch (\Exception $e) {
            $errors[] = ['employee_id' => (int)$emp['id'], 'employee_code' => $emp['employee_code'], 'error' => $e->getMessage()];
        }
    }

    executeSQL("UPDATE payroll_runs SET status = 'completed', total_employees = ?, total_earnings = ?, total_deductions = ?, total_net_pay = ?, processed_by = ?, processed_at = NOW() WHERE id = ?", [$processed, $totalEarnings, $totalDeductions, $totalNet, $authUser['user_id'], $id]);
    $run = fetchOne("SELECT * FROM payroll_runs WHERE id = ?", [$id]);
    auditLog('PAYROLL_PROCESS', 'payroll_run', $id);
    jsonResponse(['message' => "Payroll processed for $processed employees", 'payroll_run' => $run, 'errors' => $errors]);
}

if ($id && $action === 'records' && $method === 'GET') {
    requireAuth();
    $page = getQueryInt('page', 1);
    $perPage = getQueryInt('per_page', 50);
    [$offset, $perPage, $page] = getPagination($page, $perPage);
    $total = fetchOne("SELECT COUNT(*) as cnt FROM payroll_records WHERE payroll_run_id = ?", [$id])['cnt'];
    $rows = fetchAll("SELECT pr.*, e.employee_code, e.first_name, e.last_name, d.name as department_name, des.name as designation_name FROM payroll_records pr LEFT JOIN employees e ON e.id = pr.employee_id LEFT JOIN departments d ON d.id = e.department_id LEFT JOIN designations des ON des.id = e.designation_id WHERE pr.payroll_run_id = ? ORDER BY e.employee_code LIMIT $perPage OFFSET $offset", [$id]);
    jsonResponse(['records' => $rows, 'total' => (int)$total, 'page' => $page, 'per_page' => $perPage]);
}

if ($id && $action === 'lock' && $method === 'POST') {
    $au = requireRole(['admin']);
    $run = fetchOne("SELECT * FROM payroll_runs WHERE id = ?", [$id]);
    if (!$run) jsonError('Payroll run not found', 404);
    if ($run['status'] !== 'completed') jsonError('Payroll must be completed before locking');
    executeSQL("UPDATE payroll_runs SET status = 'locked', locked_by = ?, locked_at = NOW() WHERE id = ?", [$au['user_id'], $id]);
    $run = fetchOne("SELECT * FROM payroll_runs WHERE id = ?", [$id]);
    auditLog('PAYROLL_LOCK', 'payroll_run', $id);
    jsonResponse(['message' => 'Payroll run locked', 'payroll_run' => $run]);
}

if ($id && $action === 'generate-payslips' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $run = fetchOne("SELECT * FROM payroll_runs WHERE id = ?", [$id]);
    if (!$run) jsonError('Payroll run not found', 404);
    $records = fetchAll("SELECT id FROM payroll_records WHERE payroll_run_id = ?", [$id]);
    require_once __DIR__ . '/../services/pdf_service.php';
    $pdfService = new PdfService();
    $generated = []; $errors = [];
    foreach ($records as $rec) {
        try {
            $generated[] = $pdfService->generatePayslip((int)$rec['id']);
        } catch (\Exception $e) {
            $errors[] = ['record_id' => (int)$rec['id'], 'error' => $e->getMessage()];
        }
    }
    jsonResponse(['message' => 'Generated ' . count($generated) . ' payslips', 'generated' => $generated, 'errors' => $errors]);
}

if ($id && empty($action) && $method === 'DELETE') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $run = fetchOne("SELECT * FROM payroll_runs WHERE id = ?", [$id]);
    if (!$run) jsonError('Payroll run not found', 404);
    if ($run['status'] !== 'draft') jsonError('Only draft payroll runs can be deleted');
    executeSQL("DELETE FROM payroll_records WHERE payroll_run_id = ?", [$id]);
    executeSQL("DELETE FROM payroll_runs WHERE id = ?", [$id]);
    auditLog('PAYROLL_DELETE', 'payroll_run', $id);
    jsonResponse(['message' => 'Payroll run deleted successfully']);
}

if ($action === 'records' && $id && $method === 'GET') {
    requireAuth();
    $rec = fetchOne("SELECT pr.*, e.employee_code, e.first_name, e.last_name FROM payroll_records pr LEFT JOIN employees e ON e.id = pr.employee_id WHERE pr.id = ?", [$id]);
    if (!$rec) jsonError('Record not found', 404);
    jsonResponse(['record' => $rec]);
}

if ($action === 'payslip' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['employee_id']) || empty($data['month']) || empty($data['year'])) jsonError('employee_id, month, and year are required');
    $run = fetchOne("SELECT * FROM payroll_runs WHERE company_id = ? AND month = ? AND year = ?", [$data['company_id'] ?? 1, $data['month'], $data['year']]);
    if (!$run) jsonError('Payroll run not found for the specified month', 404);
    $record = fetchOne("SELECT id FROM payroll_records WHERE payroll_run_id = ? AND employee_id = ?", [$run['id'], $data['employee_id']]);
    if (!$record) jsonError('Payroll record not found', 404);
    require_once __DIR__ . '/../services/pdf_service.php';
    $pdfService = new PdfService();
    $result = $pdfService->generatePayslip((int)$record['id']);
    jsonResponse(['payslip' => $result]);
}

if (!isset($resource)) jsonError('Not Found', 404);
