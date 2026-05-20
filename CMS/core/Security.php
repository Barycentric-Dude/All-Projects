<?php
class Security
{
    public static function csrfToken(): string
    {
        if (!Session::has('_csrf_token')) {
            Session::set('_csrf_token', bin2hex(random_bytes(32)));
        }
        return Session::get('_csrf_token');
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . self::csrfToken() . '">';
    }

    public static function verifyCsrf(?string $token): bool
    {
        if (empty($token)) return false;
        return hash_equals(Session::get('_csrf_token', ''), $token);
    }

    public static function sanitize(mixed $input): mixed
    {
        if (is_array($input)) {
            return array_map([self::class, 'sanitize'], $input);
        }
        if (is_string($input)) {
            return htmlspecialchars(strip_tags($input), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        return $input;
    }

    public static function sanitizeHtml(string $input): string
    {
        $allowed = '<p><br><b><strong><i><em><u><a><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><pre><code><span><div><img><table><tr><td><th><thead><tbody><hr>';
        return strip_tags($input, $allowed);
    }

    public static function escapeJs(string $input): string
    {
        return json_encode($input, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    public static function generatePassword(int $length = 16): string
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=';
        $password = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, $max)];
        }
        return $password;
    }

    public static function validateFile(array $file, array $allowedTypes = [], int $maxSize = 2097152): array
    {
        $errors = [];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'File upload error';
            return ['valid' => false, 'errors' => $errors];
        }
        if (!empty($allowedTypes) && !in_array($file['type'], $allowedTypes)) {
            $errors[] = 'File type not allowed';
        }
        if ($file['size'] > $maxSize) {
            $errors[] = 'File too large (max ' . ($maxSize / 1048576) . 'MB)';
        }
        return ['valid' => empty($errors), 'errors' => $errors];
    }
}
