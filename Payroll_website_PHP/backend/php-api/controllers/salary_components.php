<?php
// Salary Components controller - handles /api/salary-components/*
require_once __DIR__ . '/../services/formula_engine.php';
$engine = new FormulaEngine();

if (empty($action) && $method === 'GET') {
    requireAuth();
    $companyId = getQueryInt('company_id', 1);
    $compType = getQueryParam('type');
    $isActive = getQueryParam('is_active');
    $where = ["company_id = ?"]; $params = [$companyId];
    if ($compType) { $where[] = "type = ?"; $params[] = $compType; }
    if ($isActive !== null) { $where[] = "is_active = ?"; $params[] = $isActive ? 1 : 0; }
    $rows = fetchAll("SELECT * FROM salary_components WHERE " . implode(' AND ', $where) . " ORDER BY sequence_order", $params);
    $result = array_map(function($r) {
        $deps = fetchAll("SELECT depends_on_component_id FROM salary_component_dependencies WHERE component_id = ?", [$r['id']]);
        $r['dependencies'] = array_map(fn($d) => (int)$d['depends_on_component_id'], $deps);
        return $r;
    }, $rows);
    jsonResponse(['components' => $result]);
}

if ($id && empty($action) && $method === 'GET') {
    requireAuth();
    $comp = fetchOne("SELECT * FROM salary_components WHERE id = ?", [$id]);
    if (!$comp) jsonError('Component not found', 404);
    $deps = fetchAll("SELECT depends_on_component_id FROM salary_component_dependencies WHERE component_id = ?", [$id]);
    $comp['dependencies'] = array_map(fn($d) => (int)$d['depends_on_component_id'], $deps);
    jsonResponse(['component' => $comp]);
}

if (empty($action) && $method === 'POST') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $data = getJsonInput();
    if (!$data) jsonError('Request body is required');
    foreach (['name', 'code', 'type', 'formula'] as $f) { if (empty($data[$f])) jsonError("$f is required"); }
    if (!in_array($data['type'], ['earning', 'deduction'])) jsonError('Type must be earning or deduction');
    if (fetchOne("SELECT id FROM salary_components WHERE company_id = ? AND code = ?", [$data['company_id'] ?? 1, $data['code']])) jsonError('Component code already exists');
    [$valid, $error] = $engine->validateFormula($data['formula']);
    if (!$valid) jsonError("Invalid formula: $error");
    $deps = $engine->detectDependencies($data['formula']);
    $knownVars = ['CTC', 'GROSS', 'DAYS_WORKED', 'DAYS_IN_MONTH', 'state', 'ANNUAL_GROSS', 'regime', 'LOAN_EMI', 'TOTAL_DEDUCTIONS', 'TOTAL_EARNINGS', 'NET'];

    executeSQL("INSERT INTO salary_components (company_id, name, code, type, category, formula, sequence_order, is_mandatory, is_active, effective_from, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [$data['company_id'] ?? 1, $data['name'], $data['code'], $data['type'], $data['category'] ?? null, $data['formula'], $data['sequence_order'] ?? 0, !empty($data['is_mandatory']) ? 1 : 0, !empty($data['is_active']) ? 1 : 0, $data['effective_from'] ?? date('Y-m-d'), $data['description'] ?? null]);
    $compId = lastInsertId();

    foreach ($deps as $depCode) {
        if (!in_array($depCode, $knownVars)) {
            $depComp = fetchOne("SELECT id FROM salary_components WHERE company_id = ? AND code = ?", [$data['company_id'] ?? 1, $depCode]);
            if ($depComp) executeSQL("INSERT INTO salary_component_dependencies (component_id, depends_on_component_id) VALUES (?, ?)", [$compId, $depComp['id']]);
        }
    }

    $comp = fetchOne("SELECT * FROM salary_components WHERE id = ?", [$compId]);
    auditLog('SALARY_COMPONENT_CREATE', 'salary_component', (int)$compId, null, $comp);
    jsonResponse(['message' => 'Salary component created successfully', 'component' => $comp], 201);
}

if ($id && empty($action) && $method === 'PUT') {
    $authUser = requireRole(['admin', 'hr_manager']);
    $comp = fetchOne("SELECT * FROM salary_components WHERE id = ?", [$id]);
    if (!$comp) jsonError('Component not found', 404);
    $data = getJsonInput();
    if (!$data) jsonError('Request body is required');
    $oldValues = $comp;
    if (isset($data['formula']) && $data['formula'] !== $comp['formula']) {
        [$valid, $error] = $engine->validateFormula($data['formula']);
        if (!$valid) jsonError("Invalid formula: $error");
        executeSQL("INSERT INTO salary_component_history (component_id, old_formula, new_formula, changed_by) VALUES (?, ?, ?, ?)", [$id, $comp['formula'], $data['formula'], $authUser['user_id']]);
        executeSQL("DELETE FROM salary_component_dependencies WHERE component_id = ?", [$id]);
        $newDeps = $engine->detectDependencies($data['formula']);
        $knownVars = ['CTC', 'GROSS', 'DAYS_WORKED', 'DAYS_IN_MONTH', 'state', 'ANNUAL_GROSS', 'regime', 'LOAN_EMI', 'TOTAL_DEDUCTIONS', 'TOTAL_EARNINGS', 'NET'];
        foreach ($newDeps as $depCode) {
            if (!in_array($depCode, $knownVars)) {
                $depComp = fetchOne("SELECT id FROM salary_components WHERE company_id = ? AND code = ?", [$comp['company_id'], $depCode]);
                if ($depComp) executeSQL("INSERT INTO salary_component_dependencies (component_id, depends_on_component_id) VALUES (?, ?)", [$id, $depComp['id']]);
            }
        }
    }
    $updatable = ['name', 'formula', 'type', 'category', 'sequence_order', 'is_mandatory', 'is_active', 'effective_from', 'effective_to', 'description'];
    $updates = []; $params = [];
    foreach ($updatable as $f) {
        if (array_key_exists($f, $data)) { $updates[] = "$f = ?"; $params[] = $data[$f]; }
    }
    if (!empty($updates)) { $params[] = $id; executeSQL("UPDATE salary_components SET " . implode(', ', $updates) . " WHERE id = ?", $params); }
    $comp = fetchOne("SELECT * FROM salary_components WHERE id = ?", [$id]);
    auditLog('SALARY_COMPONENT_UPDATE', 'salary_component', $id, $oldValues, $comp);
    jsonResponse(['message' => 'Component updated successfully', 'component' => $comp]);
}

if ($id && empty($action) && $method === 'DELETE') {
    $authUser = requireRole(['admin']);
    $comp = fetchOne("SELECT * FROM salary_components WHERE id = ?", [$id]);
    if (!$comp) jsonError('Component not found', 404);
    if ($comp['is_system_defined']) jsonError('System-defined components cannot be deleted');
    executeSQL("UPDATE salary_components SET is_active = 0 WHERE id = ?", [$id]);
    jsonResponse(['message' => 'Component deactivated']);
}

if ($action === 'validate-formula' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['formula'])) jsonError('Formula is required');
    [$valid, $error] = $engine->validateFormula($data['formula']);
    $dependencies = $valid ? $engine->detectDependencies($data['formula']) : [];
    jsonResponse(['valid' => $valid, 'error' => $error, 'dependencies' => $dependencies]);
}

if ($action === 'test-formula' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['formula']) || empty($data['variables'])) jsonError('Formula and variables are required');
    [$valid, $error] = $engine->validateFormula($data['formula']);
    if (!$valid) jsonResponse(['valid' => false, 'error' => $error], 400);
    try {
        $result = $engine->evaluateFormula($data['formula'], $data['variables']);
        jsonResponse(['valid' => true, 'result' => $result, 'formula' => $data['formula'], 'variables' => $data['variables']]);
    } catch (\Exception $e) {
        jsonResponse(['valid' => false, 'error' => $e->getMessage()], 400);
    }
}

if ($action === 'order' && $method === 'GET') {
    requireAuth();
    $companyId = getQueryInt('company_id', 1);
    $components = fetchAll("SELECT * FROM salary_components WHERE company_id = ? AND is_active = 1 ORDER BY sequence_order", [$companyId]);
    $compList = array_map(function($c) {
        $deps = fetchAll("SELECT depends_on_component_id FROM salary_component_dependencies WHERE component_id = ?", [$c['id']]);
        $c['dependencies'] = array_map(fn($d) => (int)$d['depends_on_component_id'], $deps);
        return $c;
    }, $components);
    try {
        $sorted = $engine->topologicalSort($compList);
        jsonResponse(['order' => array_map(fn($c) => $c['code'], $sorted), 'components' => $sorted]);
    } catch (\Exception $e) {
        jsonError($e->getMessage(), 400);
    }
}

if ($action === 'simulate' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['ctc'])) jsonError('CTC is required');
    $companyId = $data['company_id'] ?? 1;
    $ctc = (float)$data['ctc'];
    $state = $data['state'] ?? 'Maharashtra';
    $month = $data['month'] ?? (int)date('n');
    $year = $data['year'] ?? (int)date('Y');
    try {
        $result = $engine->calculatePayroll($companyId, 0, $ctc, $month, $year, $state);
        jsonResponse(['simulation' => $result, 'input' => ['ctc' => $ctc, 'state' => $state, 'month' => $month, 'year' => $year]]);
    } catch (\Exception $e) {
        jsonError($e->getMessage(), 400);
    }
}

if (!isset($resource)) jsonError('Not Found', 404);
