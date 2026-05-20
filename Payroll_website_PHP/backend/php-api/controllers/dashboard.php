<?php
// Dashboard controller - handles /api/dashboard/*

$companyId = getQueryInt('company_id', 1);

if ($action === 'stats' && $method === 'GET') {
    $authUser = requireAuth();
    if ($authUser['role'] === 'employee') {
        $employeeId = $authUser['employee_id'];
        $today = date('Y-m-d');
        $todayAtt = fetchOne("SELECT COUNT(*) as cnt FROM attendance WHERE employee_id = ? AND attendance_date = ?", [$employeeId, $today])['cnt'];
        $pendingLeaves = fetchOne("SELECT COUNT(*) as cnt FROM leaves WHERE employee_id = ? AND status = 'pending'", [$employeeId])['cnt'];
        $pendingReimb = fetchOne("SELECT COUNT(*) as cnt FROM reimbursements WHERE employee_id = ? AND status = 'pending'", [$employeeId])['cnt'];
        jsonResponse(['total_employees' => 0, 'monthly_payroll' => null, 'today_attendance' => (int)$todayAtt, 'pending_leaves' => (int)$pendingLeaves, 'pending_reimbursements' => (int)$pendingReimb, 'department_stats' => []]);
    }
    $totalEmployees = fetchOne("SELECT COUNT(*) as cnt FROM employees WHERE company_id = ? AND status = 'active'", [$companyId])['cnt'];
    $currentMonth = (int)date('n');
    $currentYear = (int)date('Y');
    $payrollRun = fetchOne("SELECT * FROM payroll_runs WHERE company_id = ? AND month = ? AND year = ?", [$companyId, $currentMonth, $currentYear]);
    $monthlyPayroll = null;
    if ($payrollRun) $monthlyPayroll = ['status' => $payrollRun['status'], 'total_net' => (float)($payrollRun['total_net_pay'] ?? 0), 'total_earnings' => (float)($payrollRun['total_earnings'] ?? 0), 'total_deductions' => (float)($payrollRun['total_deductions'] ?? 0), 'employees_processed' => (int)$payrollRun['total_employees']];
    $today = date('Y-m-d');
    $todayAtt = fetchOne("SELECT COUNT(*) as cnt FROM attendance a JOIN employees e ON e.id = a.employee_id WHERE a.attendance_date = ? AND e.company_id = ?", [$today, $companyId])['cnt'];
    $pendingLeaves = fetchOne("SELECT COUNT(*) as cnt FROM leaves l JOIN employees e ON e.id = l.employee_id WHERE l.status = 'pending' AND e.company_id = ?", [$companyId])['cnt'];
    $pendingReimb = fetchOne("SELECT COUNT(*) as cnt FROM reimbursements r JOIN employees e ON e.id = r.employee_id WHERE r.status = 'pending' AND e.company_id = ?", [$companyId])['cnt'];
    $deptStats = fetchAll("SELECT e.department_id, d.name as dept_name, COUNT(*) as cnt FROM employees e LEFT JOIN departments d ON d.id = e.department_id WHERE e.company_id = ? AND e.status = 'active' GROUP BY e.department_id, d.name", [$companyId]);
    jsonResponse(['total_employees' => (int)$totalEmployees, 'monthly_payroll' => $monthlyPayroll, 'today_attendance' => (int)$todayAtt, 'pending_leaves' => (int)$pendingLeaves, 'pending_reimbursements' => (int)$pendingReimb, 'department_stats' => array_map(fn($d) => ['dept_id' => (int)$d['department_id'], 'name' => $d['dept_name'] ?? 'Unassigned', 'count' => (int)$d['cnt']], $deptStats)]);
}

if ($action === 'recent-activity' && $method === 'GET') {
    $authUser = requireAuth();
    if ($authUser['role'] === 'employee') {
        $employeeId = $authUser['employee_id'];
        $recentLeaves = fetchAll("SELECT l.*, lt.name as leave_type_name FROM leaves l JOIN leave_types lt ON lt.id = l.leave_type_id WHERE l.employee_id = ? ORDER BY l.applied_at DESC LIMIT 5", [$employeeId]);
        $recentReimb = fetchAll("SELECT r.*, rt.name as reimbursement_type_name FROM reimbursements r JOIN reimbursement_types rt ON rt.id = r.reimbursement_type_id WHERE r.employee_id = ? ORDER BY r.applied_at DESC LIMIT 5", [$employeeId]);
        jsonResponse(['recent_leaves' => $recentLeaves, 'recent_reimbursements' => $recentReimb]);
    }
    $recentEmployees = fetchAll("SELECT e.*, d.name as department_name FROM employees e LEFT JOIN departments d ON d.id = e.department_id WHERE e.company_id = ? ORDER BY e.created_at DESC LIMIT 5", [$companyId]);
    $recentLeaves = fetchAll("SELECT l.*, lt.name as leave_type_name, e.first_name, e.last_name FROM leaves l JOIN employees e ON e.id = l.employee_id JOIN leave_types lt ON lt.id = l.leave_type_id WHERE e.company_id = ? ORDER BY l.applied_at DESC LIMIT 5", [$companyId]);
    $recentReimb = fetchAll("SELECT r.*, rt.name as reimbursement_type_name, e.first_name, e.last_name FROM reimbursements r JOIN employees e ON e.id = r.employee_id JOIN reimbursement_types rt ON rt.id = r.reimbursement_type_id WHERE e.company_id = ? ORDER BY r.applied_at DESC LIMIT 5", [$companyId]);
    jsonResponse(['recent_employees' => $recentEmployees, 'recent_leaves' => $recentLeaves, 'recent_reimbursements' => $recentReimb]);
}

if ($action === 'charts' && $action2 === 'payroll-trend' && $method === 'GET') {
    requireAuth();
    $runs = fetchAll("SELECT * FROM payroll_runs WHERE company_id = ? AND status = 'completed' ORDER BY year, month LIMIT 12", [$companyId]);
    $trend = array_map(fn($r) => ['month' => (int)$r['month'], 'year' => (int)$r['year'], 'label' => $r['month'] . '/' . $r['year'], 'total_net' => (float)($r['total_net_pay'] ?? 0), 'total_earnings' => (float)($r['total_earnings'] ?? 0), 'total_deductions' => (float)($r['total_deductions'] ?? 0)], $runs);
    jsonResponse(['trend' => $trend]);
}

if (!isset($resource)) jsonError('Not Found', 404);
