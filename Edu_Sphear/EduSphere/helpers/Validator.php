<?php
class Validator {
    private $errors = [];
    private $data = [];

    public function validate($data, $rules) {
        $this->data = $data;
        $this->errors = [];
        foreach ($rules as $field => $ruleSet) {
            $ruleList = explode('|', $ruleSet);
            $value = isset($data[$field]) ? $data[$field] : null;
            foreach ($ruleList as $rule) {
                $params = [];
                if (strpos($rule, ':') !== false) {
                    $parts = explode(':', $rule);
                    $rule = $parts[0];
                    $params = explode(',', $parts[1]);
                }
                $methodName = 'rule' . ucfirst($rule);
                if (method_exists($this, $methodName)) {
                    $this->$methodName($field, $value, $params);
                }
            }
        }
        return empty($this->errors);
    }

    public function errors() {
        return $this->errors;
    }

    public function error($field) {
        return isset($this->errors[$field]) ? $this->errors[$field][0] : '';
    }

    public function errorList() {
        $list = [];
        foreach ($this->errors as $field => $msgs) {
            foreach ($msgs as $msg) {
                $list[] = $msg;
            }
        }
        return $list;
    }

    private function addError($field, $message) {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }

    private function ruleRequired($field, $value, $params) {
        if ($value === null || $value === '' || (is_array($value) && empty($value))) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' is required');
        }
    }

    private function ruleEmail($field, $value, $params) {
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, 'Please enter a valid email address');
        }
    }

    private function ruleMin($field, $value, $params) {
        $min = (int)$params[0];
        if (!empty($value) && strlen($value) < $min) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' must be at least ' . $min . ' characters');
        }
    }

    private function ruleMax($field, $value, $params) {
        $max = (int)$params[0];
        if (!empty($value) && strlen($value) > $max) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' must not exceed ' . $max . ' characters');
        }
    }

    private function ruleNumeric($field, $value, $params) {
        if (!empty($value) && !is_numeric($value)) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' must be numeric');
        }
    }

    private function ruleInteger($field, $value, $params) {
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_INT)) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' must be an integer');
        }
    }

    private function ruleAlpha($field, $value, $params) {
        if (!empty($value) && !ctype_alpha(str_replace(' ', '', $value))) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' must contain only letters');
        }
    }

    private function ruleAlphanumeric($field, $value, $params) {
        if (!empty($value) && !preg_match('/^[a-zA-Z0-9\s]+$/', $value)) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' must contain only letters and numbers');
        }
    }

    private function rulePhone($field, $value, $params) {
        if (!empty($value) && !preg_match('/^[+]?[\d\s\-\(\)]{7,20}$/', $value)) {
            $this->addError($field, 'Please enter a valid phone number');
        }
    }

    private function ruleUrl($field, $value, $params) {
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
            $this->addError($field, 'Please enter a valid URL');
        }
    }

    private function ruleConfirmed($field, $value, $params) {
        $confirmationField = $field . '_confirmation';
        if (isset($this->data[$confirmationField]) && $value !== $this->data[$confirmationField]) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' confirmation does not match');
        }
    }

    private function ruleUnique($field, $value, $params) {
        if (!empty($value)) {
            $table = $params[0];
            $column = isset($params[1]) ? $params[1] : $field;
            $excludeId = isset($params[2]) ? $params[2] : null;
            $excludeColumn = isset($params[3]) ? $params[3] : 'id';
            $db = Database::getInstance();
            $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
            if ($excludeId) {
                $sql .= " AND {$excludeColumn} != ?";
                $db->query($sql)->bind(1, $value)->bind(2, $excludeId);
            } else {
                $db->query($sql)->bind(1, $value);
            }
            $result = $db->single();
            if ($result && $result->count > 0) {
                $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' already exists');
            }
        }
    }

    private function ruleIn($field, $value, $params) {
        if (!empty($value) && !in_array($value, $params)) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' is invalid');
        }
    }

    private function ruleDate($field, $value, $params) {
        if (!empty($value)) {
            $d = DateTime::createFromFormat('Y-m-d', $value);
            if (!$d || $d->format('Y-m-d') !== $value) {
                $this->addError($field, 'Please enter a valid date');
            }
        }
    }

    private function ruleFile($field, $value, $params) {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
            $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $this->addError($field, 'File type not allowed');
            }
        }
    }

    public function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function isValidPhone($phone) {
        return preg_match('/^[+]?[\d\s\-\(\)]{7,20}$/', $phone);
    }

    public function isValidUrl($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    public function isValidDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
}
