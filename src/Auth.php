<?php

declare(strict_types=1);

namespace App;

/**
 * Autenticación simple del panel administrativo (credenciales en .env).
 */
final class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['admin_authenticated']);
    }

    public static function attempt(string $user, string $password): bool
    {
        $expectedUser = (string) config('auth.user');
        $expectedPass = (string) config('auth.pass');

        if (hash_equals($expectedUser, $user) && hash_equals($expectedPass, $password)) {
            session_regenerate_id(true);
            $_SESSION['admin_authenticated'] = true;
            $_SESSION['admin_user'] = $user;
            return true;
        }

        return false;
    }

    public static function user(): ?string
    {
        return $_SESSION['admin_user'] ?? null;
    }

    public static function logout(): void
    {
        unset($_SESSION['admin_authenticated'], $_SESSION['admin_user']);
        session_regenerate_id(true);
    }

    public static function require(): void
    {
        if (!self::check()) {
            redirect('/admin/login');
        }
    }
}
