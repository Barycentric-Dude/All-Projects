<?php
class Session {
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        self::checkTimeout();
    }

    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }

    public static function has($key) {
        return isset($_SESSION[$key]);
    }

    public static function remove($key) {
        unset($_SESSION[$key]);
    }

    public static function destroy() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    public static function flash($key, $message = null) {
        if ($message !== null) {
            $_SESSION['flash_' . $key] = $message;
        } elseif (isset($_SESSION['flash_' . $key])) {
            $msg = $_SESSION['flash_' . $key];
            unset($_SESSION['flash_' . $key]);
            return $msg;
        }
        return null;
    }

    public static function hasFlash($key) {
        return isset($_SESSION['flash_' . $key]);
    }

    public static function setFlash($key, $message, $type = 'info') {
        $_SESSION['flash_' . $key] = ['message' => $message, 'type' => $type];
    }

    public static function getFlash($key) {
        if (isset($_SESSION['flash_' . $key])) {
            $flash = $_SESSION['flash_' . $key];
            unset($_SESSION['flash_' . $key]);
            return $flash;
        }
        return null;
    }

    public static function setUser($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_role'] = $user->role_id;
        $_SESSION['user_name'] = $user->full_name;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_avatar'] = $user->avatar ?? 'default.png';
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
    }

    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function isRole($role) {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] == $role;
    }

    public static function userId() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function userRole() {
        return $_SESSION['user_role'] ?? null;
    }

    public static function userName() {
        return $_SESSION['user_name'] ?? 'Guest';
    }

    public static function userEmail() {
        return $_SESSION['user_email'] ?? '';
    }

    private static function checkTimeout() {
        if (isset($_SESSION['login_time'])) {
            $timeout = defined('SESSION_TIMEOUT') ? SESSION_TIMEOUT : 3600;
            if ((time() - $_SESSION['login_time']) > $timeout) {
                self::destroy();
                return false;
            }
            $_SESSION['login_time'] = time();
        }
        return true;
    }

    public static function regenerate() {
        session_regenerate_id(true);
    }
}
