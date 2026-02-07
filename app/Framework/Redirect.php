<?php

namespace App\Framework;

class Redirect
{
    public static function to($url)
    {
        header("Location: $url");
        exit();
    }
}
