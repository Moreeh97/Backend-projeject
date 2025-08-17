<?php
namespace App\Core;

class Session
{
    /**
     * تخزين قيمة داخل السيشن
     */
    public static function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * جلب قيمة من السيشن
     */
    public static function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * حذف قيمة من السيشن
     */
    public static function destroy(string $key): void
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * تدمير كل السيشن
     */
    public static function destroyAll(): void
    {
        session_unset();
        session_destroy();
    }
}
