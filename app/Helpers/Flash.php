<?php
namespace App\Helpers;

class Flash {
    // Key để lưu trong Session
    const SESSION_KEY = 'flash_messages';

    /**
     * Set a flash message
     * @param string $type (success, danger, warning, info)
     * @param string $message Content
     */
    public static function set($type, $message) {
        if (!isset($_SESSION)) { session_start(); }
        $_SESSION[self::SESSION_KEY] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * Get and clear the flash message
     */
    public static function get() {
        if (!isset($_SESSION)) { session_start(); }
        
        if (isset($_SESSION[self::SESSION_KEY])) {
            $flash = $_SESSION[self::SESSION_KEY];
            unset($_SESSION[self::SESSION_KEY]); // Xóa ngay sau khi lấy để không hiện lại
            return $flash;
        }
        return null;
    }
}