<?php

namespace App\Core;

class Response
{
    public static function redirect(string $path): void
    {
        $base = rtrim(app_config('app')['base'], '/');
        header('Location: ' . $base . $path);
        exit;
    }
}