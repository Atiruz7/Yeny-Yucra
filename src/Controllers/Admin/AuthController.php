<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;

final class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }
        $error = flash('error');
        view('admin/login', ['error' => $error], 'blank');
    }

    public function login(): void
    {
        csrf_verify();

        $user = trim((string) ($_POST['user'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($user === '' || $password === '' || !Auth::attempt($user, $password)) {
            $_SESSION['_old']['user'] = $user;
            flash('error', 'Usuario o contraseña incorrectos.');
            redirect('/admin/login');
        }

        unset($_SESSION['_old']);
        redirect('/admin');
    }

    public function logout(): void
    {
        csrf_verify();
        Auth::logout();
        redirect('/admin/login');
    }
}
