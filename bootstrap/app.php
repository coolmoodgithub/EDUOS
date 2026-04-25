<?php

require_once __DIR__ . '/autoload.php';

function base_path(string $path = ''): string
{
    $base = dirname(__DIR__);
    return $path ? $base . '/' . ltrim($path, '/') : $base;
}

function app_config(string $file): array
{
    $path = base_path("config/{$file}.php");

    if (!file_exists($path)) {
        throw new RuntimeException("Config file not found: {$file}");
    }

    return require $path;
}

function env_load(string $path): void
{
    if (!file_exists($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$name, $value] = explode('=', $line, 2);

        $name = trim($name);
        $value = trim($value);

        $value = trim($value, '"\'');

        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
        putenv("{$name}={$value}");
    }
}

env_load(base_path('.env'));

date_default_timezone_set('Africa/Lagos');