<?php
class Validator
{
    private array $errors = [];
    private array $data = [];

    public function validate(array $data, array $rules): array
    {
        $this->data = $data;
        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {
            $ruleList = is_string($fieldRules) ? explode('|', $fieldRules) : $fieldRules;
            foreach ($ruleList as $rule) {
                $this->applyRule($field, $rule, $data[$field] ?? null);
            }
        }

        return [
            'passes' => empty($this->errors),
            'fails' => !empty($this->errors),
            'errors' => $this->errors,
            'validated' => $this->getValidated($rules)
        ];
    }

    private function applyRule(string $field, string $rule, mixed $value): void
    {
        $params = [];
        if (str_contains($rule, ':')) {
            [$rule, $paramStr] = explode(':', $rule, 2);
            $params = explode(',', $paramStr);
        }

        $value = $value ?? '';

        switch ($rule) {
            case 'required':
                if (is_string($value) && trim($value) === '') {
                    $this->addError($field, ucfirst($field) . ' is required');
                }
                break;

            case 'email':
                if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, ucfirst($field) . ' must be a valid email');
                }
                break;

            case 'min':
                $min = (int)$params[0];
                if (is_string($value) && strlen($value) < $min) {
                    $this->addError($field, ucfirst($field) . ' must be at least ' . $min . ' characters');
                }
                break;

            case 'max':
                $max = (int)$params[0];
                if (is_string($value) && strlen($value) > $max) {
                    $this->addError($field, ucfirst($field) . ' must not exceed ' . $max . ' characters');
                }
                break;

            case 'numeric':
                if ($value !== '' && !is_numeric($value)) {
                    $this->addError($field, ucfirst($field) . ' must be a number');
                }
                break;

            case 'alpha':
                if ($value !== '' && !ctype_alpha(str_replace(' ', '', $value))) {
                    $this->addError($field, ucfirst($field) . ' must contain only letters');
                }
                break;

            case 'alphanumeric':
                if ($value !== '' && !ctype_alnum(str_replace(' ', '', $value))) {
                    $this->addError($field, ucfirst($field) . ' must contain only letters and numbers');
                }
                break;

            case 'url':
                if ($value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $this->addError($field, ucfirst($field) . ' must be a valid URL');
                }
                break;

            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if (($this->data[$confirmField] ?? '') !== $value) {
                    $this->addError($field, ucfirst($field) . ' confirmation does not match');
                }
                break;

            case 'unique':
                $table = $params[0];
                $column = $params[1] ?? $field;
                $excludeId = $params[2] ?? null;
                $db = Database::getInstance();
                $sql = "SELECT id FROM {$table} WHERE {$column} = ?";
                $bindings = [$value];
                if ($excludeId) {
                    $sql .= " AND id != ?";
                    $bindings[] = $excludeId;
                }
                $existing = $db->fetch($sql, $bindings);
                if ($existing) {
                    $this->addError($field, ucfirst($field) . ' already exists');
                }
                break;

            case 'exists':
                $table = $params[0];
                $column = $params[1] ?? $field;
                $db = Database::getInstance();
                $existing = $db->fetch("SELECT id FROM {$table} WHERE {$column} = ?", [$value]);
                if (!$existing) {
                    $this->addError($field, ucfirst($field) . ' does not exist');
                }
                break;
        }
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    private function getValidated(array $rules): array
    {
        $validated = [];
        foreach ($rules as $field => $rule) {
            if (array_key_exists($field, $this->data)) {
                $validated[$field] = $this->data[$field];
            }
        }
        return $validated;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        foreach ($this->errors as $fieldErrors) {
            return $fieldErrors[0] ?? null;
        }
        return null;
    }
}
