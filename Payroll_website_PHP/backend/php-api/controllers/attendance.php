<?php
// Attendance controller - handles /api/attendance/*

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

if ($action === 'summary' && $method === 'GET') {
    requireAuth();
    $employeeId = getQueryInt('employee_id');
    $month = getQueryInt('month');
    $year = getQueryInt('year');
    if (!$employeeId || !$month || !$year) jsonError('employee_id, month, and year are required');
    $startDate = sprintf('%04d-%02d-01', $year, $month);
    if ($month == 12) $endDate = sprintf('%04d-01-01', $year + 1); else $endDate = sprintf('%04d-%02d-01', $year, $month + 1);
    $rows = fetchAll("SELECT status, working_hours, overtime_hours FROM attendance WHERE employee_id = ? AND attendance_date >= ? AND attendance_date < ?", [$employeeId, $startDate, $endDate]);
    $summary = ['present' => 0, 'absent' => 0, 'half_day' => 0, 'late' => 0, 'on_leave' => 0, 'holiday' => 0, 'week_off' => 0, 'total_working_hours' => 0, 'total_overtime' => 0, 'total_days' => count($rows)];
    foreach ($rows as $r) {
        $s = $r['status']; $summary[$s] = ($summary[$s] ?? 0) + 1;
        $summary['total_working_hours'] += (float)($r['working_hours'] ?? 0);
        $summary['total_overtime'] += (float)($r['overtime_hours'] ?? 0);
    }
    jsonResponse(['summary' => $summary]);
}

if ($action === 'holidays' && $method === 'GET') {
    requireAuth();
    $companyId = getQueryInt('company_id', 1);
    $year = getQueryInt('year', (int)date('Y'));
    $rows = fetchAll("SELECT * FROM holidays WHERE company_id = ? AND YEAR(holiday_date) = ? ORDER BY holiday_date", [$companyId, $year]);
    jsonResponse(['holidays' => $rows]);
}

if ($action === 'holidays' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $data = getJsonInput();
    if (!$data || empty($data['name']) || empty($data['holiday_date'])) jsonError('name and holiday_date are required');
    executeSQL("INSERT INTO holidays (company_id, name, holiday_date, holiday_type, description) VALUES (?, ?, ?, ?, ?)", [$data['company_id'] ?? 1, $data['name'], $data['holiday_date'], $data['holiday_type'] ?? 'national', $data['description'] ?? null]);
    $hId = lastInsertId();
    $h = fetchOne("SELECT * FROM holidays WHERE id = ?", [$hId]);
    auditLog('HOLIDAY_CREATE', 'holiday', (int)$hId, null, $h);
    jsonResponse(['message' => 'Holiday created successfully', 'holiday' => $h], 201);
}

if ($action === 'grid' && $method === 'GET') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $month = getQueryInt('month');
    $year = getQueryInt('year');
    if (!$month || !$year) jsonError('month and year are required');
    $daysInMonth = (int)date('t', mktime(0, 0, 0, $month, 1, $year));
    $startDate = sprintf('%04d-%02d-01', $year, $month);
    if ($month == 12) $endDate = sprintf('%04d-01-01', $year + 1); else $endDate = sprintf('%04d-%02d-01', $year, $month + 1);
    $employees = fetchAll("SELECT e.*, d.name as department_name FROM employees e LEFT JOIN departments d ON d.id = e.department_id WHERE e.status IN ('active', 'inactive') ORDER BY e.employee_code");
    $attRows = fetchAll("SELECT * FROM attendance WHERE attendance_date >= ? AND attendance_date < ?", [$startDate, $endDate]);
    $attMap = [];
    foreach ($attRows as $a) { $attMap[$a['employee_id'] . '_' . date('j', strtotime($a['attendance_date']))] = $a; }
    $holidays = fetchAll("SELECT DAY(holiday_date) as day, name FROM holidays WHERE holiday_date >= ? AND holiday_date < ?", [$startDate, $endDate]);
    $weekends = [];
    $result = ['employees' => [], 'days_in_month' => $daysInMonth, 'month' => $month, 'year' => $year, 'holidays' => $holidays, 'weekends' => []];
    foreach ($employees as $emp) {
        $days = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $w = (int)date('w', mktime(0, 0, 0, $month, $d, $year));
            if ($w === 0 || $w === 6) $weekends[] = $d;
            $key = $emp['id'] . '_' . $d;
            $days[$d] = isset($attMap[$key]) ? $attMap[$key] : null;
        }
        $result['employees'][] = ['employee_id' => (int)$emp['id'], 'employee_code' => $emp['employee_code'], 'name' => trim($emp['first_name'] . ' ' . ($emp['last_name'] ?? '')), 'department' => $emp['department_name'], 'days' => $days];
    }
    $result['weekends'] = array_unique($weekends);
    jsonResponse($result);
}

if ($action === 'grid' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $data = getJsonInput();
    if (!$data || !isset($data['entries'])) jsonError('entries array is required');
    $month = $data['month'] ?? null;
    $year = $data['year'] ?? null;
    if (!$month || !$year) jsonError('month and year are required');
    $created = 0; $updated = 0; $deleted = 0; $errors = [];
    $statusMap = ['present' => 'present', 'absent' => 'absent', 'half_day' => 'half_day'];
    foreach ($data['entries'] as $entry) {
        try {
            $employeeId = $entry['employee_id'] ?? null; $day = $entry['day'] ?? null; $status = $entry['status'] ?? null;
            if (!$employeeId || !$day) continue;
            $attDate = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $existing = fetchOne("SELECT id FROM attendance WHERE employee_id = ? AND attendance_date = ?", [$employeeId, $attDate]);
            if ($status === '' || $status === null) {
                if ($existing) { executeSQL("DELETE FROM attendance WHERE id = ?", [$existing['id']]); $deleted++; }
                continue;
            }
            $workingHours = match($status) { 'half_day' => 4.0, 'present' => 8.0, default => 0.0 };
            $dbStatus = $statusMap[$status] ?? 'present';
            if ($existing) {
                executeSQL("UPDATE attendance SET status = ?, working_hours = ?, source = 'manual' WHERE id = ?", [$dbStatus, $workingHours, $existing['id']]);
                $updated++;
            } else {
                executeSQL("INSERT INTO attendance (employee_id, attendance_date, status, working_hours, source) VALUES (?, ?, ?, ?, 'manual')", [$employeeId, $attDate, $dbStatus, $workingHours]);
                $created++;
            }
        } catch (\Exception $e) { $errors[] = ['entry' => $entry, 'error' => $e->getMessage()]; }
    }
    auditLog('ATTENDANCE_GRID_SAVE', 'attendance', null, null, ['month' => $month, 'year' => $year, 'created' => $created, 'updated' => $updated, 'deleted' => $deleted]);
    jsonResponse(['message' => "Created: $created, Updated: $updated, Deleted: $deleted", 'created' => $created, 'updated' => $updated, 'deleted' => $deleted, 'errors' => $errors]);
}

if ($action === 'template' && $method === 'GET') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $month = getQueryInt('month', (int)date('m'));
    $year = getQueryInt('year', (int)date('Y'));
    $daysInMonth = (int)date('t', mktime(0, 0, 0, $month, 1, $year));

    $employees = fetchAll("SELECT e.employee_code, e.first_name, e.last_name FROM employees e WHERE e.status IN ('active','inactive') ORDER BY e.employee_code");

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle("Attendance Template");

    // Header row: A=Employee Code, B=Employee Name, C..=Day 1..N
    $sheet->setCellValue('A1', 'Employee Code');
    $sheet->setCellValue('B1', 'Employee Name');
    $lastCol = 2 + $daysInMonth;
    for ($d = 1; $d <= $daysInMonth; $d++) {
        $colLetter = getExcelColumn(2 + $d);
        $sheet->setCellValue($colLetter . '1', "Day $d");
    }
    $sheet->getStyle('A1:' . getExcelColumn($lastCol) . '1')->getFont()->setBold(true);

    // Legend row
    $sheet->setCellValue('A2', 'Legend:');
    $sheet->setCellValue('B2', 'P = Present, A = Absent, H = Half Day, (blank) = No entry');

    // Data rows
    $rowNum = 3;
    foreach ($employees as $emp) {
        $sheet->setCellValue("A$rowNum", $emp['employee_code']);
        $sheet->setCellValue("B$rowNum", trim($emp['first_name'] . ' ' . ($emp['last_name'] ?? '')));
        $rowNum++;
    }

    // Auto-size
    for ($ci = 1; $ci <= $lastCol; $ci++) {
        $sheet->getColumnDimension(getExcelColumn($ci))->setAutoSize(true);
    }

    // Output
    $filename = "attendance_template_{$month}_{$year}.xlsx";
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    if (ob_get_level()) ob_end_clean();

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

if ($action === 'upload' && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        jsonError('File upload failed. Please upload a valid .xlsx file.');
    }

    $tmpPath = $_FILES['file']['tmp_name'];
    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['xlsx', 'xls'])) jsonError('Only .xlsx or .xls files are accepted.');

    try {
        $spreadsheet = IOFactory::load($tmpPath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();
    } catch (\Exception $e) {
        jsonError('Failed to parse Excel file: ' . $e->getMessage());
    }

    if (count($rows) < 3) jsonError('File is empty or missing data rows.');

    // Determine month/year from column headers or use current
    $month = getQueryInt('month', (int)date('m'));
    $year = getQueryInt('year', (int)date('Y'));
    $daysInMonth = (int)date('t', mktime(0, 0, 0, $month, 1, $year));

    $created = 0;
    $updated = 0;
    $errors = [];

    // Build employee code -> id map
    $empMap = [];
    $emps = fetchAll("SELECT id, employee_code FROM employees WHERE status IN ('active','inactive')");
    foreach ($emps as $e) {
        $empMap[$e['employee_code']] = (int)$e['id'];
    }

    for ($i = 2; $i < count($rows); $i++) {
        $row = $rows[$i];
        $empCode = trim($row[0] ?? '');
        if (empty($empCode)) continue;

        $empId = $empMap[$empCode] ?? null;
        if (!$empId) {
            $errors[] = "Row $i: Employee code '$empCode' not found";
            continue;
        }

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $cellVal = trim($row[1 + $d] ?? '');
            if (empty($cellVal)) continue;

            $status = match (strtoupper($cellVal[0])) {
                'P' => 'present',
                'A' => 'absent',
                'H' => 'half_day',
                default => null
            };
            if (!$status) {
                $errors[] = "Row $i, Day $d: Invalid value '$cellVal'. Use P, A, H, or leave blank.";
                continue;
            }

            $attDate = sprintf('%04d-%02d-%02d', $year, $month, $d);
            $workingHours = match($status) { 'half_day' => 4.0, 'present' => 8.0, default => 0.0 };

            try {
                $existing = fetchOne("SELECT id FROM attendance WHERE employee_id = ? AND attendance_date = ?", [$empId, $attDate]);
                if ($existing) {
                    executeSQL("UPDATE attendance SET status = ?, working_hours = ?, source = 'api' WHERE id = ?", [$status, $workingHours, $existing['id']]);
                    $updated++;
                } else {
                    executeSQL("INSERT INTO attendance (employee_id, attendance_date, status, working_hours, source) VALUES (?, ?, ?, ?, 'api')", [$empId, $attDate, $status, $workingHours]);
                    $created++;
                }
            } catch (\Exception $e) {
                $errors[] = "Row $i, Day $d: " . $e->getMessage();
            }
        }
    }

    auditLog('ATTENDANCE_UPLOAD', 'attendance', null, null, ['month' => $month, 'year' => $year, 'created' => $created, 'updated' => $updated, 'errors' => count($errors)]);
    jsonResponse(['message' => "Upload processed. Created: $created, Updated: $updated", 'created' => $created, 'updated' => $updated, 'errors' => $errors]);
}

if ($action === 'biometric' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['employee_code']) || empty($data['timestamp'])) jsonError('employee_code and timestamp are required');
    $emp = fetchOne("SELECT id FROM employees WHERE employee_code = ?", [$data['employee_code']]);
    if (!$emp) jsonError('Employee not found', 404);
    $ts = new DateTime($data['timestamp']);
    $attDate = $ts->format('Y-m-d');
    $checkTime = $ts->format('H:i:s');
    $existing = fetchOne("SELECT * FROM attendance WHERE employee_id = ? AND attendance_date = ?", [$emp['id'], $attDate]);
    if (!$existing) {
        executeSQL("INSERT INTO attendance (employee_id, attendance_date, check_in, status, source) VALUES (?, ?, ?, 'present', 'biometric')", [$emp['id'], $attDate, $checkTime]);
    } elseif (empty($existing['check_out'])) {
        executeSQL("UPDATE attendance SET check_out = ?, working_hours = ROUND(TIMESTAMPDIFF(MINUTE, check_in, ?) / 60, 2) WHERE id = ?", [$checkTime, $checkTime, $existing['id']]);
    } else {
        jsonError('Already checked out for the day', 400);
    }
    $att = fetchOne("SELECT * FROM attendance WHERE employee_id = ? AND attendance_date = ?", [$emp['id'], $attDate]);
    jsonResponse(['message' => 'Biometric attendance recorded', 'attendance' => $att]);
}

if (empty($action) && $method === 'GET') {
    $authUser = requireAuth();
    $page = getQueryInt('page', 1);
    $perPage = getQueryInt('per_page', 50);
    $employeeId = getQueryInt('employee_id');
    $startDate = getQueryParam('start_date');
    $endDate = getQueryParam('end_date');
    $status = getQueryParam('status');
    if ($authUser['role'] === 'employee') $employeeId = $authUser['employee_id'];
    [$offset, $perPage, $page] = getPagination($page, $perPage);
    $where = []; $params = [];
    if ($employeeId) { $where[] = "employee_id = ?"; $params[] = $employeeId; }
    if ($startDate) { $where[] = "attendance_date >= ?"; $params[] = $startDate; }
    if ($endDate) { $where[] = "attendance_date <= ?"; $params[] = $endDate; }
    if ($status) { $where[] = "status = ?"; $params[] = $status; }
    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $total = fetchOne("SELECT COUNT(*) as cnt FROM attendance $whereClause", $params)['cnt'];
    $rows = fetchAll("SELECT * FROM attendance $whereClause ORDER BY attendance_date DESC LIMIT $perPage OFFSET $offset", $params);
    jsonResponse(['attendance' => $rows, 'total' => (int)$total, 'page' => $page, 'per_page' => $perPage]);
}

if (empty($action) && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['employee_id']) || empty($data['attendance_date'])) jsonError('employee_id and attendance_date are required');
    $existing = fetchOne("SELECT id FROM attendance WHERE employee_id = ? AND attendance_date = ?", [$data['employee_id'], $data['attendance_date']]);
    if ($existing) jsonError('Attendance already recorded for this date');
    executeSQL("INSERT INTO attendance (employee_id, attendance_date, check_in, check_out, status, working_hours, overtime_hours, late_minutes, source, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [$data['employee_id'], $data['attendance_date'], $data['check_in'] ?? null, $data['check_out'] ?? null, $data['status'] ?? 'present', $data['working_hours'] ?? 0, $data['overtime_hours'] ?? 0, $data['late_minutes'] ?? 0, $data['source'] ?? 'manual', $data['remarks'] ?? null]);
    $aId = lastInsertId();
    $att = fetchOne("SELECT * FROM attendance WHERE id = ?", [$aId]);
    auditLog('ATTENDANCE_CREATE', 'attendance', (int)$aId, null, $att);
    jsonResponse(['message' => 'Attendance recorded successfully', 'attendance' => $att], 201);
}

if ($action === 'bulk' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || !isset($data['records'])) jsonError('Array of attendance records is required');
    $created = 0; $updated = 0; $errors = [];
    foreach ($data['records'] as $rec) {
        try {
            $existing = fetchOne("SELECT id FROM attendance WHERE employee_id = ? AND attendance_date = ?", [$rec['employee_id'], $rec['attendance_date']]);
            if ($existing) {
                executeSQL("UPDATE attendance SET status = ?, check_in = ?, check_out = ?, working_hours = ? WHERE id = ?", [$rec['status'] ?? 'present', $rec['check_in'] ?? null, $rec['check_out'] ?? null, $rec['working_hours'] ?? 0, $existing['id']]);
                $updated++;
            } else {
                executeSQL("INSERT INTO attendance (employee_id, attendance_date, check_in, check_out, status, working_hours, source) VALUES (?, ?, ?, ?, ?, ?, ?)", [$rec['employee_id'], $rec['attendance_date'], $rec['check_in'] ?? null, $rec['check_out'] ?? null, $rec['status'] ?? 'present', $rec['working_hours'] ?? 0, $rec['source'] ?? 'api']);
                $created++;
            }
        } catch (\Exception $e) { $errors[] = ['record' => $rec, 'error' => $e->getMessage()]; }
    }
    jsonResponse(['message' => "Created: $created, Updated: $updated", 'errors' => $errors]);
}

if ($id && $method === 'PUT') {
    requireAuth();
    $att = fetchOne("SELECT id FROM attendance WHERE id = ?", [$id]);
    if (!$att) jsonError('Attendance record not found', 404);
    $data = getJsonInput();
    if (!$data) jsonError('Request body is required');
    $updatable = ['check_in', 'check_out', 'status', 'working_hours', 'overtime_hours', 'late_minutes', 'remarks'];
    $updates = []; $params = [];
    foreach ($updatable as $f) {
        if (array_key_exists($f, $data)) { $updates[] = "$f = ?"; $params[] = $data[$f]; }
    }
    if (!empty($updates)) { $params[] = $id; executeSQL("UPDATE attendance SET " . implode(', ', $updates) . " WHERE id = ?", $params); }
    $att = fetchOne("SELECT * FROM attendance WHERE id = ?", [$id]);
    jsonResponse(['message' => 'Attendance updated successfully', 'attendance' => $att]);
}

if (!isset($resource)) jsonError('Not Found', 404);
