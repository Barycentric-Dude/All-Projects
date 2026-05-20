<?php
// Formula controller - handles /api/formula/*
require_once __DIR__ . '/../services/formula_engine.php';
$engine = new FormulaEngine();

if ($action === 'validate' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['formula'])) jsonError('Formula is required');
    [$valid, $error] = $engine->validateFormula($data['formula']);
    $dependencies = $valid ? $engine->detectDependencies($data['formula']) : [];
    jsonResponse(['valid' => $valid, 'error' => $error, 'dependencies' => $dependencies]);
}

if ($action === 'test' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['formula'])) jsonError('Formula is required');
    $variables = $data['variables'] ?? [];
    try {
        $result = $engine->evaluateFormula($data['formula'], $variables);
        jsonResponse(['success' => true, 'result' => $result, 'formula' => $data['formula'], 'variables' => $variables]);
    } catch (\Exception $e) {
        jsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
    }
}

if ($action === 'variables' && $method === 'GET') {
    requireAuth();
    $variables = ['CTC' => 'Cost to Company (monthly)', 'GROSS' => 'Gross Salary', 'BASIC' => 'Basic Salary', 'HRA' => 'House Rent Allowance', 'DAYS_WORKED' => 'Number of working days in the month', 'DAYS_IN_MONTH' => 'Total days in the month', 'state' => 'Employee state (for PT calculation)', 'TOTAL_EARNINGS' => 'Sum of all earnings', 'TOTAL_DEDUCTIONS' => 'Sum of all deductions', 'NET' => 'Net Salary', 'ANNUAL_GROSS' => 'Annual gross salary', 'regime' => 'Tax regime (old/new)', 'LOAN_EMI' => 'Loan EMI amount'];
    $functions = ['MIN(a, b)' => 'Returns the smaller of a and b', 'MAX(a, b)' => 'Returns the larger of a and b', 'ROUND(x)' => 'Rounds x to nearest integer', 'ABS(x)' => 'Returns absolute value of x', 'FLOOR(x)' => 'Rounds x down', 'CEIL(x)' => 'Rounds x up', 'IF(condition, true_val, false_val)' => 'Conditional expression'];
    jsonResponse(['variables' => $variables, 'functions' => $functions, 'operators' => ['+', '-', '*', '/', '%'], 'comparison' => ['==', '!=', '<', '>', '<=', '>='], 'logical' => ['&& (AND)', '|| (OR)']]);
}

if ($action === 'simulate' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['ctc'])) jsonError('CTC is required');
    $companyId = $data['company_id'] ?? 1;
    $ctc = (float)$data['ctc'];
    $state = $data['state'] ?? 'Maharashtra';
    $month = $data['month'] ?? 1;
    $year = $data['year'] ?? 2024;
    try {
        $result = $engine->calculatePayroll($companyId, 0, $ctc, $month, $year, $state);
        jsonResponse(['success' => true, 'simulation' => $result, 'input' => ['ctc' => $ctc, 'annual_ctc' => $ctc * 12, 'state' => $state, 'month' => $month, 'year' => $year]]);
    } catch (\Exception $e) {
        jsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
    }
}

if (!isset($resource)) jsonError('Not Found', 404);
