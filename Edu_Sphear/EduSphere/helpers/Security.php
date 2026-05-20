<?php
class Security {
    private static $csrfTokenKey = 'csrf_token';

    public static function generateCSRFToken() {
        $token = bin2hex(random_bytes(32));
        Session::set(self::$csrfTokenKey . '_' . session_id(), $token);
        return $token;
    }

    public static function getCSRFToken() {
        return Session::get(self::$csrfTokenKey . '_' . session_id());
    }

    public static function validateCSRFToken($token) {
        $stored = Session::get(self::$csrfTokenKey . '_' . session_id());
        return hash_equals((string)$stored, (string)$token);
    }

    public static function csrfField() {
        $token = self::generateCSRFToken();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function encrypt($data, $key) {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
        return base64_encode($iv . '::' . $encrypted);
    }

    public static function decrypt($data, $key) {
        $parts = explode('::', base64_decode($data), 2);
        if (count($parts) !== 2) return null;
        return openssl_decrypt($parts[1], 'aes-256-cbc', $key, 0, $parts[0]);
    }

    public static function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }

    public static function sanitizeOutput($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

    public static function sanitizeFilename($filename) {
        $filename = preg_replace('/[^\w\-_\. ]/', '', $filename);
        $filename = preg_replace('/\s+/', '_', $filename);
        return $filename;
    }

    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    public static function generatePassword($length = 12) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=';
        return substr(str_shuffle($chars), 0, $length);
    }

    public static function generateToken($length = 64) {
        return bin2hex(random_bytes($length / 2));
    }

    public static function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function isValidPhone($phone) {
        return preg_match('/^[+]?[\d\s\-\(\)]{7,20}$/', $phone);
    }

    public static function preventXSS($data) {
        if (is_array($data)) {
            return array_map([self::class, 'preventXSS'], $data);
        }
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

    public static function setSecureHeaders() {
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header("Content-Security-Policy: default-src 'self' https:; script-src 'self' 'unsafe-inline' 'unsafe-eval' https:; style-src 'self' 'unsafe-inline' https:; font-src 'self' https:; img-src 'self' data: https:;");
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }

    public static function rateLimit($key, $maxAttempts = 5, $period = 300) {
        $redisKey = 'rate_limit:' . $key;
        $attempts = Session::get($redisKey, 0);
        if ($attempts >= $maxAttempts) return false;
        Session::set($redisKey, $attempts + 1);
        return true;
    }

    public static function checkRequestMethod($method) {
        return $_SERVER['REQUEST_METHOD'] === strtoupper($method);
    }

    public static function getIP() {
        $headers = ['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'];
        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = explode(',', $_SERVER[$header])[0];
                if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
            }
        }
        return '0.0.0.0';
    }

    public static function getUserAgent() {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    }
}
