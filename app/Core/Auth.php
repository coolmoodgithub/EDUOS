<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    public static function user(): ?array
    {
        $config = app_config('auth');
        return Session::get($config['session_key']);
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function attempt(string $login, string $password): bool
    {
        $userModel = new User();
        $user = $userModel->findByLogin($login);

        if (!$user) {
            return false;
        }

        if ((int)($user['is_active'] ?? 0) !== 1) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        $config = app_config('auth');

        Session::put($config['session_key'], [
            'id' => $user['id'],
            'school_id' => $user['school_id'],
            'username' => $user['username'],
            'email' => $user['email'],
        ]);

        return true;
    }

    public static function logout(): void
    {
        $config = app_config('auth');
        Session::forget($config['session_key']);
    }
}