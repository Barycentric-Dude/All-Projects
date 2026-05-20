<?php
class Session {
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value) {
        $_SESSION[SESSION_PREFIX . $key] = $value;
    }

    public static function get($key, $default = null) {
        $sessionKey = SESSION_PREFIX . $key;
        return isset($_SESSION[$sessionKey]) ? $_SESSION[$sessionKey] : $default;
    }

    public static function has($key) {
        return isset($_SESSION[SESSION_PREFIX . $key]);
    }

    public static function remove($key) {
        unset($_SESSION[SESSION_PREFIX . $key]);
    }

    public static function destroy() {
        $_SESSION = [];
        session_destroy();
    }

    public static function setFlash($key, $value) {
        $_SESSION[SESSION_PREFIX . 'flash_' . $key] = $value;
    }

    public static function getFlash($key, $default = null) {
        $sessionKey = SESSION_PREFIX . 'flash_' . $key;
        if (isset($_SESSION[$sessionKey])) {
            $value = $_SESSION[$sessionKey];
            unset($_SESSION[$sessionKey]);
            return $value;
        }
        return $default;
    }

    public static function hasFlash($key) {
        return isset($_SESSION[SESSION_PREFIX . 'flash_' . $key]);
    }
}
