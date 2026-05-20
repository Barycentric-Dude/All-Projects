<?php
// ============================================================
// TRY ERP - Validator
// ============================================================

namespace App\Core;

class Validator
{
    private $errors = [];
    private $data = [];

    public function validate($data, $rules)
    {
        $this->data = $data;
        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {
            $fieldRules = is_array($fieldRules) ? $fieldRules : explode('|', $fieldRules);
            foreach ($fieldRules as $rule) {
                $params = [];
                if (strpos($rule, ':') !== false) {
                    list($rule, $paramStr) = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                }

                $methodName = 'rule' . ucfirst($rule);
                if (method_exists($this, $methodName)) {
                    $this->$methodName($field, $params);
                }
            }
        }

        return empty($this->errors);
    }

    public function errors()
    {
        return $this->errors;
    }

    public function firstError()
    {
        return !empty($this->errors) ? $this->errors[0] : null;
    }

    private function addError($field, $message)
    {
        $this->errors[] = "{$field}: {$message}";
    }

    private function getValue($field)
    {
        return $this->data[$field] ?? null;
    }

    // Validation Rules
    private function ruleRequired($field, $params)
    {
        $value = $this->getValue($field);
        if ($value === null || $value === '' || (is_array($value) && empty($value))) {
            $this->addError($field, 'This field is required');
        }
    }

    private function ruleEmail($field, $params)
    {
        $value = $this->getValue($field);
        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, 'Must be a valid email address');
        }
    }

    private function ruleMin($field, $params)
    {
        $value = $this->getValue($field);
        $min = (int)($params[0] ?? 0);
        if ($value && strlen($value) < $min) {
            $this->addError($field, "Must be at least {$min} characters");
        }
    }

    private function ruleMax($field, $params)
    {
        $value = $this->getValue($field);
        $max = (int)($params[0] ?? 0);
        if ($value && strlen($value) > $max) {
            $this->addError($field, "Must not exceed {$max} characters");
        }
    }

    private function ruleNumeric($field, $params)
    {
        $value = $this->getValue($field);
        if ($value && !is_numeric($value)) {
            $this->addError($field, 'Must be a number');
        }
    }

    private function ruleInteger($field, $params)
    {
        $value = $this->getValue($field);
        if ($value && !filter_var($value, FILTER_VALIDATE_INT)) {
            $this->addError($field, 'Must be an integer');
        }
    }

    private function ruleAlpha($field, $params)
    {
        $value = $this->getValue($field);
        if ($value && !ctype_alpha(str_replace(' ', '', $value))) {
            $this->addError($field, 'Must contain only letters');
        }
    }

    private function ruleAlphanumeric($field, $params)
    {
        $value = $this->getValue($field);
        if ($value && !ctype_alnum(str_replace(' ', '', $value))) {
            $this->addError($field, 'Must contain only letters and numbers');
        }
    }

    private function ruleUrl($field, $params)
    {
        $value = $this->getValue($field);
        if ($value && !filter_var($value, FILTER_VALIDATE_URL)) {
            $this->addError($field, 'Must be a valid URL');
        }
    }

    private function ruleConfirmed($field, $params)
    {
        $value = $this->getValue($field);
        $confirmation = $this->getValue($field . '_confirmation');
        if ($value && $value !== $confirmation) {
            $this->addError($field, 'Confirmation does not match');
        }
    }

    private function ruleUnique($field, $params)
    {
        $value = $this->getValue($field);
        if (!$value) return;

        $table = $params[0] ?? null;
        $column = $params[1] ?? $field;
        $exceptId = $params[2] ?? null;

        if ($table) {
            $db = \App::getInstance()->getDatabase();
            $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
            $bindings = [$value];

            if ($exceptId) {
                $sql .= " AND id != ?";
                $bindings[] = $exceptId;
            }

            $result = $db->query($sql, $bindings)->fetch();
            if ($result && $result->count > 0) {
                $this->addError($field, 'This value already exists');
            }
        }
    }

    private function ruleDate($field, $params)
    {
        $value = $this->getValue($field);
        if ($value && !strtotime($value)) {
            $this->addError($field, 'Must be a valid date');
        }
    }

    private function ruleIn($field, $params)
    {
        $value = $this->getValue($field);
        if ($value && !in_array($value, $params)) {
            $this->addError($field, 'Invalid value selected');
        }
    }
}
