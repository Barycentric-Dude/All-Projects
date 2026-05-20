<?php

class FormulaEngine {
    private $variables = [];

    public function evaluateFormula(string $formula, array $variables): float {
        $this->variables = $variables;
        $expr = $this->preprocessFormula($formula);
        $result = $this->evaluateExpression($expr);
        return round(floatval($result), 2);
    }

    private function preprocessFormula(string $formula): string {
        $formula = str_ireplace('MIN(', 'min(', $formula);
        $formula = str_ireplace('MAX(', 'max(', $formula);
        $formula = str_ireplace('ROUND(', 'round(', $formula);
        $formula = str_ireplace('ABS(', 'abs(', $formula);
        $formula = str_ireplace('FLOOR(', 'floor(', $formula);
        $formula = str_ireplace('CEIL(', 'ceil(', $formula);

        if (stripos($formula, 'IF(') === 0 || stripos($formula, 'IF(') !== false) {
            $formula = $this->convertIfStatements($formula);
        }

        $formula = str_ireplace('CALCULATE_TDS(', '0', $formula);
        $formula = str_ireplace('CALCULATE_PT(', '0', $formula);

        return $formula;
    }

    private function convertIfStatements(string $formula): string {
        $pattern = '/IF\s*\((.+?),\s*(.+?),\s*(.+?)\)(.*)/is';
        while (preg_match($pattern, $formula, $m)) {
            $condition = trim($m[1]);
            $trueVal = trim($m[2]);
            $falseVal = trim($m[3]);
            $remainder = $m[4] ?? '';
            $condition = $this->convertCondition($condition);
            $formula = "(($condition) ? ($trueVal) : ($falseVal))" . $remainder;
        }
        return $formula;
    }

    private function convertCondition(string $condition): string {
        $condition = preg_replace('/\s*==\s*/', '==', $condition);
        $condition = preg_replace('/\s*!=\s*/', '!=', $condition);
        $condition = preg_replace('/\s*&&\s*/', '&&', $condition);
        $condition = preg_replace('/\s*\|\|\s*/', '||', $condition);
        return $condition;
    }

    private function evaluateExpression(string $expr) {
        $expr = trim($expr);

        if (is_numeric($expr)) {
            return strpos($expr, '.') !== false ? (float)$expr : (int)$expr;
        }

        if ($this->isStringValue($expr)) {
            return trim($expr, "'\"");
        }

        if (preg_match('/^[A-Z_][A-Z_0-9]*$/i', $expr)) {
            return $this->getVariable($expr);
        }

        if (preg_match('/^(min|max|round|abs|floor|ceil)\s*\(/', $expr)) {
            return $this->evaluateFunction($expr);
        }

        if (strpos($expr, '?') !== false && strpos($expr, ':') !== false) {
            return $this->evaluateTernary($expr);
        }

        if (preg_match('/(==|!=|<|>|<=|>=)/', $expr)) {
            return $this->evaluateComparison($expr);
        }

        if (strpos($expr, '||') !== false) {
            $parts = explode('||', $expr);
            foreach ($parts as $part) {
                if ($this->evaluateExpression(trim($part))) {
                    return true;
                }
            }
            return false;
        }

        if (strpos($expr, '&&') !== false) {
            $parts = explode('&&', $expr);
            foreach ($parts as $part) {
                if (!$this->evaluateExpression(trim($part))) {
                    return false;
                }
            }
            return true;
        }

        return $this->evaluateMathExpression($expr);
    }

    private function isStringValue(string $expr): bool {
        return (strpos($expr, "'") === 0 && substr($expr, -1) === "'") ||
               (strpos($expr, '"') === 0 && substr($expr, -1) === '"');
    }

    private function getVariable(string $name) {
        if (array_key_exists($name, $this->variables)) {
            return $this->variables[$name];
        }
        throw new \Exception("Undefined variable: $name");
    }

    private function evaluateFunction(string $expr) {
        if (preg_match('/^(min|max|round|abs|floor|ceil)\((.+)\)$/i', $expr, $m)) {
            $func = strtolower($m[1]);
            $args = $this->parseArguments($m[2]);
            $evaluated = [];
            foreach ($args as $arg) {
                $evaluated[] = $this->evaluateExpression(trim($arg));
            }
            switch ($func) {
                case 'min': return min($evaluated);
                case 'max': return max($evaluated);
                case 'round': return round($evaluated[0]);
                case 'abs': return abs($evaluated[0]);
                case 'floor': return floor($evaluated[0]);
                case 'ceil': return ceil($evaluated[0]);
            }
        }
        throw new \Exception("Unknown function in: $expr");
    }

    private function parseArguments(string $args): array {
        $depth = 0;
        $current = '';
        $result = [];
        for ($i = 0; $i < strlen($args); $i++) {
            $ch = $args[$i];
            if ($ch === '(') $depth++;
            elseif ($ch === ')') $depth--;
            if ($ch === ',' && $depth === 0) {
                $result[] = $current;
                $current = '';
            } else {
                $current .= $ch;
            }
        }
        if (trim($current) !== '') {
            $result[] = $current;
        }
        return $result;
    }

    private function evaluateTernary(string $expr) {
        $parts = preg_split('/\s*\?\s*/', $expr, 2);
        if (count($parts) !== 2) throw new \Exception("Invalid ternary: $expr");
        $condition = trim($parts[0]);
        $rest = $parts[1];
        $colonPos = $this->findTopLevelColon($rest);
        if ($colonPos === false) throw new \Exception("Invalid ternary: $expr");
        $trueVal = trim(substr($rest, 0, $colonPos));
        $falseVal = trim(substr($rest, $colonPos + 1));
        $condResult = $this->evaluateExpression($condition);
        if ($condResult) {
            return $this->evaluateExpression($trueVal);
        } else {
            return $this->evaluateExpression($falseVal);
        }
    }

    private function findTopLevelColon(string $str): ?int {
        $depth = 0;
        for ($i = 0; $i < strlen($str); $i++) {
            $ch = $str[$i];
            if ($ch === '(') $depth++;
            elseif ($ch === ')') $depth--;
            if ($ch === ':' && $depth === 0) return $i;
        }
        return null;
    }

    private function evaluateComparison(string $expr) {
        if (preg_match('/(.+?)(==|!=|<|>|<=|>=)(.+)/s', $expr, $m)) {
            $left = trim($m[1]);
            $op = trim($m[2]);
            $right = trim($m[3]);
            $lVal = $this->evaluateExpression($left);
            $rVal = $this->evaluateExpression($right);
            switch ($op) {
                case '==': return $lVal == $rVal;
                case '!=': return $lVal != $rVal;
                case '<': return $lVal < $rVal;
                case '>': return $lVal > $rVal;
                case '<=': return $lVal <= $rVal;
                case '>=': return $lVal >= $rVal;
            }
        }
        return $this->evaluateMathExpression($expr);
    }

    private function evaluateMathExpression(string $expr): float {
        $expr = str_replace(' ', '', $expr);

        while (preg_match('/\(([^()]+)\)/', $expr, $m)) {
            $val = $this->evaluateSimpleMath($m[1]);
            $expr = str_replace($m[0], $val, $expr);
        }

        return (float)$this->evaluateSimpleMath($expr);
    }

    private function evaluateSimpleMath(string $expr): float {
        $expr = str_replace(' ', '', $expr);
        if ($expr === '') return 0;

        $tokens = [];
        $current = '';
        $isNegative = false;

        for ($i = 0; $i < strlen($expr); $i++) {
            $ch = $expr[$i];
            if ($ch === '+' || $ch === '-') {
                if ($current !== '' || $ch === '-') {
                    if ($current === '' && $ch === '-') {
                        $isNegative = true;
                        continue;
                    }
                    if ($current !== '') {
                        $tokens[] = ['v', $current];
                        $current = '';
                    }
                    $tokens[] = ['o', $ch];
                    continue;
                }
            }
            if ($ch === '*' || $ch === '/' || $ch === '%') {
                if ($current !== '') {
                    $tokens[] = ['v', $current];
                    $current = '';
                }
                $tokens[] = ['o', $ch];
                continue;
            }
            $current .= $ch;
        }
        if ($current !== '') {
            $tokens[] = ['v', $isNegative ? "-$current" : $current];
        } elseif ($isNegative) {
            $tokens[] = ['v', '-1'];
            $tokens[] = ['o', '*'];
        }

        $i = 0;
        while ($i < count($tokens)) {
            if ($tokens[$i][0] === 'o' && in_array($tokens[$i][1], ['*', '/', '%'])) {
                $op = $tokens[$i][1];
                $left = (float)($tokens[$i - 1][1] ?? 0);
                $right = (float)($tokens[$i + 1][1] ?? 0);
                $val = match ($op) {
                    '*' => $left * $right,
                    '/' => $right != 0 ? $left / $right : throw new \Exception("Division by zero"),
                    '%' => $left % $right,
                };
                array_splice($tokens, $i - 1, 3, [['v', $val]]);
                $i--;
            }
            $i++;
        }

        $result = (float)($tokens[0][1] ?? 0);
        for ($i = 1; $i < count($tokens); $i += 2) {
            if ($tokens[$i][0] === 'o') {
                $right = (float)($tokens[$i + 1][1] ?? 0);
                $result = match ($tokens[$i][1]) {
                    '+' => $result + $right,
                    '-' => $result - $right,
                    default => $result
                };
            }
        }

        return $result;
    }

    public function validateFormula(string $formula): array {
        try {
            $this->evaluateFormula($formula, ['CTC' => 100000, 'BASIC' => 40000, 'HRA' => 20000, 'GROSS' => 80000, 'DAYS_WORKED' => 26, 'DAYS_IN_MONTH' => 26, 'state' => 'Maharashtra', 'TOTAL_EARNINGS' => 80000, 'TOTAL_DEDUCTIONS' => 10000, 'NET' => 70000, 'ANNUAL_GROSS' => 1200000, 'regime' => 'new', 'LOAN_EMI' => 5000, 'CONVEYANCE' => 1600, 'MEDICAL' => 1250, 'SPECIAL' => 5000, 'PF' => 1800, 'ESI' => 200, 'TDS' => 5000, 'LOAN' => 5000]);
            return [true, null];
        } catch (\Exception $e) {
            return [false, $e->getMessage()];
        }
    }

    public function detectDependencies(string $formula): array {
        $knownVars = ['CTC', 'GROSS', 'DAYS_WORKED', 'DAYS_IN_MONTH', 'state', 'ANNUAL_GROSS', 'regime', 'LOAN_EMI', 'TOTAL_DEDUCTIONS', 'TOTAL_EARNINGS', 'NET', 'CONVEYANCE', 'MEDICAL', 'SPECIAL'];
        preg_match_all('/\b[A-Z_][A-Z_0-9]*\b/', $formula, $m);
        $deps = [];
        foreach ($m[0] as $var) {
            if (!in_array($var, $knownVars) && !in_array(strtolower($var), ['min', 'max', 'round', 'abs', 'floor', 'ceil', 'if', 'calculate_tds', 'calculate_pt']) && !is_numeric($var)) {
                $deps[] = $var;
            }
        }
        return array_unique($deps);
    }

    public function topologicalSort(array $components): array {
        $graph = [];
        $compMap = [];
        foreach ($components as $c) {
            $compMap[$c['id']] = $c;
            $graph[$c['id']] = [];
        }
        foreach ($components as $c) {
            foreach ($c['dependencies'] ?? [] as $depId) {
                if (isset($graph[$c['id']])) {
                    $graph[$c['id']][] = $depId;
                }
            }
        }
        $visited = [];
        $tempVisited = [];
        $result = [];

        $visit = function($nodeId) use (&$visit, &$graph, &$visited, &$tempVisited, &$result) {
            if (in_array($nodeId, $tempVisited)) {
                throw new \Exception("Circular dependency detected");
            }
            if (in_array($nodeId, $visited)) return;
            $tempVisited[] = $nodeId;
            foreach ($graph[$nodeId] ?? [] as $depId) {
                $visit($depId);
            }
            $tempVisited = array_diff($tempVisited, [$nodeId]);
            $visited[] = $nodeId;
            $result[] = $nodeId;
        };

        foreach (array_keys($graph) as $cid) {
            if (!in_array($cid, $visited)) {
                $visit($cid);
            }
        }

        return array_map(fn($id) => $compMap[$id], array_reverse($result));
    }

    public function calculatePayroll(int $companyId, int $employeeId, float $ctc, int $month, int $year, string $state = 'Maharashtra'): array {
        $pdo = getDB();

        $components = fetchAll("SELECT sc.*, GROUP_CONCAT(scd.depends_on_component_id) as dep_ids FROM salary_components sc LEFT JOIN salary_component_dependencies scd ON scd.component_id = sc.id WHERE sc.company_id = ? AND sc.is_active = 1 GROUP BY sc.id ORDER BY sc.sequence_order", [$companyId]);

        $compList = [];
        foreach ($components as $c) {
            $deps = $c['dep_ids'] ? array_map('intval', explode(',', $c['dep_ids'])) : [];
            $compList[] = ['id' => (int)$c['id'], 'code' => $c['code'], 'type' => $c['type'], 'formula' => $c['formula'], 'dependencies' => $deps];
        }

        $sorted = $this->topologicalSort($compList);
        $workingDays = $this->getWorkingDays($month, $year);
        $ctcMonthly = $ctc / 12;

        $computed = [
            'CTC' => $ctcMonthly,
            'DAYS_WORKED' => $workingDays,
            'DAYS_IN_MONTH' => $workingDays,
            'state' => $state,
        ];

        $formulasUsed = [];

        foreach ($sorted as $comp) {
            $formula = $comp['formula'];
            foreach ($computed as $varName => $varValue) {
                if (is_string($varValue) && !is_numeric($varValue)) {
                    $formula = str_replace($varName, "'$varValue'", $formula);
                } else {
                    $formula = preg_replace('/\b' . preg_quote($varName, '/') . '\b/', strval($varValue), $formula);
                }
            }
            try {
                $value = $this->evaluateFormula($formula, $computed);
                $computed[$comp['code']] = $value;
                $formulasUsed[$comp['code']] = $comp['formula'];
            } catch (\Exception $e) {
                $computed[$comp['code']] = 0;
                $formulasUsed[$comp['code']] = "ERROR: " . $e->getMessage();
            }
        }

        $gross = 0;
        $deductions = 0;
        $earnings = [];
        $deductionsDetail = [];

        foreach ($sorted as $c) {
            $val = $computed[$c['code']] ?? 0;
            if ($c['type'] === 'earning') {
                $gross += $val;
                $earnings[$c['code']] = $val;
            } else {
                $deductions += $val;
                $deductionsDetail[$c['code']] = $val;
            }
        }

        $net = $gross - $deductions;

        return [
            'gross_salary' => round($gross, 2),
            'total_earnings' => round($gross, 2),
            'total_deductions' => round($deductions, 2),
            'net_salary' => round($net, 2),
            'earnings' => $earnings,
            'deductions' => $deductionsDetail,
            'formulas_used' => $formulasUsed,
        ];
    }

    private function getWorkingDays(int $month, int $year): int {
        $totalDays = (int)date('t', mktime(0, 0, 0, $month, 1, $year));
        $sundays = 0;
        for ($d = 1; $d <= $totalDays; $d++) {
            if (date('w', mktime(0, 0, 0, $month, $d, $year)) == 0) {
                $sundays++;
            }
        }
        return $totalDays - $sundays;
    }
}
