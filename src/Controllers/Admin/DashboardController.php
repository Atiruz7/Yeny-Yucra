<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;

final class DashboardController
{
    public function index(): void
    {
        Auth::require();

        $stats = [
            'banners'  => (int) Database::connection()->query('SELECT COUNT(*) FROM banners')->fetchColumn(),
            'products' => (int) Database::connection()->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'courses'  => (int) Database::connection()->query('SELECT COUNT(*) FROM courses')->fetchColumn(),
            'benefits' => (int) Database::connection()->query('SELECT COUNT(*) FROM benefits')->fetchColumn(),
        ];

        $recentProducts = Database::all('SELECT * FROM products ORDER BY id DESC LIMIT 5');
        $recentCourses = Database::all('SELECT * FROM courses ORDER BY id DESC LIMIT 5');

        view('admin/dashboard', [
            'pageTitle' => 'Panel',
            'stats' => $stats,
            'recentProducts' => $recentProducts,
            'recentCourses' => $recentCourses,
        ], 'admin');
    }
}
