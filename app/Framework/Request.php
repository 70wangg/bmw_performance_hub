<?php

namespace App\Framework;

class Request
{
    public static function input($key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    public static function all()
    {
        return $_POST;
    }
}
