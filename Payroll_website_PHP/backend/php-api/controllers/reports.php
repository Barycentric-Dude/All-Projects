<?php
// Reports controller - handles /api/reports/*

$companyId = getQueryInt('company_id', 1);

if ($action === 'payroll-summary' && $method === 'GET') {
    requireAuth();
    $month = getQueryInt('month');
    $year = getQueryInt('year');
    $where = ["company_id = ?"]; $params = [$companyId];
    if ($month) { $where[] = "month = ?"; $params[] = $month; }
    if ($year) { $where[] = "year = ?"; $params[] = $year; }
    $rows = fetchAll("SELECT * FROM payroll_runs WHERE " . implode(' AND ', $where) . " ORDER BY year DESC, month DESC", $params);
    jsonResponse(['summary' => $rows]);
}

if ($action === 'department-cost' && $method === 'GET') {
    requireAuth();
    $month = getQueryInt('month', (int)date('n'));
    $year = getQueryInt('year', (int)date('Y'));
    $run = fetchOne("SELECT id FROM payroll_runs WHERE company_id = ? AND month = ? AND year = ?", [$companyId, $month, $year]);
    if (!$run) jsonResponse(['error' => 'No payroll data for the specified period', 'departments' => []], 404);
    $records = fetchAll("SELECT pr.*, e.department_id, d.name as dept_name FROM payroll_records pr JOIN employees e ON e.id = pr.employee_id LEFT JOIN departments d ON d.id = e.department_id WHERE pr.payroll_run_id = ?", [$run['id']]);
    $deptCosts = [];
    foreach ($records as $r) {
        $deptName = $r['dept_name'] ?? 'Unassigned';
        if (!isset($deptCosts[$deptName])) $deptCosts[$deptName] = ['department' => $deptName, 'employee_count' => 0, 'total_earnings' => 0, 'total_deductions' => 0, 'total_net' => 0];
        $deptCosts[$deptName]['employee_count']++;
        $deptCosts[$deptName]['total_earnings'] += (float)($r['total_earnings'] ?? 0);
        $deptCosts[$deptName]['total_deductions'] += (float)($r['total_deductions'] ?? 0);
        $deptCosts[$deptName]['total_net'] += (float)($r['net_salary'] ?? 0);
    }
    jsonResponse(['month' => $month, 'year' => $year, 'departments' => array_values($deptCosts)]);
}

if ($action === 'tax-summary' && $method === 'GET') {
    requireAuth();
    $financialYear = getQueryInt('financial_year', (int)date('Y'));
    $decl = fetchAll("SELECT td.* FROM tax_declarations td JOIN employees e ON e.id = td.employee_id WHERE e.company_id = ? AND td.financial_year = ?", [$companyId, $financialYear]);
    $summary = ['total_employees' => count($decl), 'old_regime' => 0, 'new_regime' => 0, 'total_80c' => 0, 'total_80d' => 0, 'total_hra' => 0];
    foreach ($decl as $d) {
        if ($d['regime'] === 'old') $summary['old_regime']++; else $summary['new_regime']++;
        $summary['total_80c'] += (float)($d['section_80c'] ?? 0);
        $summary['total_80d'] += (float)($d['section_80d'] ?? 0);
        $summary['total_hra'] += (float)($d['hra_actual'] ?? 0);
    }
    jsonResponse(['tax_summary' => $summary]);
}

if ($action === 'attendance-summary' && $method === 'GET') {
    requireAuth();
    $month = getQueryInt('month', (int)date('n'));
    $year = getQueryInt('year', (int)date('Y'));
    $startDate = sprintf('%04d-%02d-01', $year, $month);
    $endDate = $month == 12 ? sprintf('%04d-01-01', $year + 1) : sprintf('%04d-%02d-01', $year, $month + 1);
    $employees = fetchAll("SELECT * FROM employees WHERE company_id = ? AND status = 'active'", [$companyId]);
    $summary = [];
    foreach ($employees as $emp) {
        $att = fetchAll("SELECT status, working_hours FROM attendance WHERE employee_id = ? AND attendance_date >= ? AND attendance_date < ?", [$emp['id'], $startDate, $endDate]);
        $stats = ['employee_code' => $emp['employee_code'], 'employee_name' => trim($emp['first_name'] . ' ' . ($emp['last_name'] ?? '')), 'present' => 0, 'absent' => 0, 'late' => 0, 'on_leave' => 0, 'total_working_hours' => 0, 'total_days' => count($att)];
        foreach ($att as $a) {
            $s = $a['status']; $stats[$s] = ($stats[$s] ?? 0) + 1;
            $stats['total_working_hours'] += (float)($a['working_hours'] ?? 0);
        }
        $summary[] = $stats;
    }
    jsonResponse(['month' => $month, 'year' => $year, 'summary' => $summary]);
}

if ($action === 'salary-register' && $method === 'GET') {
    requireAuth();
    $year = getQueryInt('year', (int)date('Y'));
    $runs = fetchAll("SELECT * FROM payroll_runs WHERE company_id = ? AND year = ?", [$companyId, $year]);
    $register = [];
    foreach ($runs as $run) {
        $records = fetchAll("SELECT pr.*, e.employee_code, e.first_name, e.last_name, d.name as dept_name FROM payroll_records pr JOIN employees e ON e.id = pr.employee_id LEFT JOIN departments d ON d.id = e.department_id WHERE pr.payroll_run_id = ?", [$run['id']]);
        foreach ($records as $r) {
            $register[] = ['employee_code' => $r['employee_code'], 'employee_name' => trim($r['first_name'] . ' ' . ($r['last_name'] ?? '')), 'department' => $r['dept_name'] ?? 'N/A', 'month' => (int)$run['month'], 'year' => (int)$run['year'], 'gross_salary' => (float)($r['gross_salary'] ?? 0), 'total_earnings' => (float)($r['total_earnings'] ?? 0), 'total_deductions' => (float)($r['total_deductions'] ?? 0), 'net_salary' => (float)($r['net_salary'] ?? 0)];
        }
    }
    jsonResponse(['year' => $year, 'register' => $register, 'total_records' => count($register)]);
}

if ($action === 'salary-register-detailed' && $method === 'GET') {
    requireAuth();
    $month = getQueryInt('month', (int)date('n'));
    $year = getQueryInt('year', (int)date('Y'));
    $run = fetchOne("SELECT id FROM payroll_runs WHERE company_id = ? AND month = ? AND year = ?", [$companyId, $month, $year]);
    if (!$run) jsonResponse(['error' => 'No payroll data for this period', 'register' => []], 404);
    $components = fetchAll("SELECT * FROM salary_components WHERE company_id = ? AND is_active = 1 ORDER BY sequence_order", [$companyId]);
    $earningComps = array_filter($components, fn($c) => $c['type'] === 'earning');
    $deductionComps = array_filter($components, fn($c) => $c['type'] === 'deduction');
    $records = fetchAll("SELECT pr.*, e.employee_code, e.first_name, e.last_name, e.uan, e.bank_name, e.account_number, e.pan, d.name as dept_name, des.name as desig_name FROM payroll_records pr JOIN employees e ON e.id = pr.employee_id LEFT JOIN departments d ON d.id = e.department_id LEFT JOIN designations des ON des.id = e.designation_id WHERE pr.payroll_run_id = ? ORDER BY e.employee_code", [$run['id']]);
    $register = [];
    $idx = 1;
    foreach ($records as $r) {
        $cv = fetchAll("SELECT pcv.*, sc.code, sc.name FROM payroll_component_values pcv JOIN salary_components sc ON sc.id = pcv.component_id WHERE pcv.payroll_record_id = ?", [$r['id']]);
        $cvMap = [];
        foreach ($cv as $v) { $cvMap[$v['code']] = (float)($v['value'] ?? 0); }
        $earnings = []; $deductions = [];
        foreach ($earningComps as $c) { $earnings[$c['code']] = $cvMap[$c['code']] ?? 0; }
        foreach ($deductionComps as $c) { $deductions[$c['code']] = $cvMap[$c['code']] ?? 0; }
        $register[] = ['sr_no' => $idx++, 'employee_code' => $r['employee_code'], 'employee_name' => trim($r['first_name'] . ' ' . ($r['last_name'] ?? '')), 'department' => $r['dept_name'] ?? 'N/A', 'designation' => $r['desig_name'] ?? '', 'uan' => $r['uan'] ?? '', 'bank_name' => $r['bank_name'] ?? '', 'bank_account' => $r['account_number'] ?? '', 'pan' => $r['pan'] ?? '', 'ctc' => (float)($r['gross_salary'] ?? 0), 'earnings' => $earnings, 'total_earnings' => (float)($r['total_earnings'] ?? 0), 'deductions' => $deductions, 'total_deductions' => (float)($r['total_deductions'] ?? 0), 'net_salary' => (float)($r['net_salary'] ?? 0)];
    }
    jsonResponse(['month' => $month, 'year' => $year, 'earning_components' => array_map(fn($c) => ['code' => $c['code'], 'name' => $c['name']], $earningComps), 'deduction_components' => array_map(fn($c) => ['code' => $c['code'], 'name' => $c['name']], $deductionComps), 'register' => $register, 'total_records' => count($register)]);
}

if ($action === 'component-breakdown' && $method === 'GET') {
    requireAuth();
    $runId = getQueryInt('run_id');
    if (!$runId) jsonError('run_id is required');
    $records = fetchAll("SELECT id FROM payroll_records WHERE payroll_run_id = ?", [$runId]);
    $totals = [];
    foreach ($records as $rec) {
        $values = fetchAll("SELECT pcv.*, sc.code, sc.name, sc.type FROM payroll_component_values pcv JOIN salary_components sc ON sc.id = pcv.component_id WHERE pcv.payroll_record_id = ?", [$rec['id']]);
        foreach ($values as $v) {
            $code = $v['code'];
            if (!isset($totals[$code])) $totals[$code] = ['code' => $code, 'name' => $v['name'], 'type' => $v['type'], 'total' => 0, 'count' => 0, 'average' => 0];
            $totals[$code]['total'] += (float)($v['value'] ?? 0);
            $totals[$code]['count']++;
        }
    }
    foreach ($totals as &$t) { if ($t['count'] > 0) $t['average'] = round($t['total'] / $t['count'], 2); }
    jsonResponse(['components' => array_values($totals)]);
}

if ($action === 'leave-summary' && $method === 'GET') {
    requireAuth();
    $year = getQueryInt('year', (int)date('Y'));
    $leaves = fetchAll("SELECT l.*, lt.name as type_name FROM leaves l JOIN employees e ON e.id = l.employee_id JOIN leave_types lt ON lt.id = l.leave_type_id WHERE e.company_id = ? AND YEAR(l.start_date) = ?", [$companyId, $year]);
    $summary = [];
    foreach ($leaves as $l) {
        $tn = $l['type_name'] ?? 'Unknown';
        if (!isset($summary[$tn])) $summary[$tn] = ['leave_type' => $tn, 'applied' => 0, 'approved' => 0, 'rejected' => 0, 'total_days' => 0];
        $summary[$tn]['applied']++;
        if ($l['status'] === 'approved') { $summary[$tn]['approved']++; $summary[$tn]['total_days'] += (float)($l['total_days'] ?? 0); }
        elseif ($l['status'] === 'rejected') $summary[$tn]['rejected']++;
    }
    jsonResponse(['year' => $year, 'summary' => array_values($summary)]);
}

if (!isset($resource)) jsonError('Not Found', 404);
