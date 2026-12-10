<?php

declare(strict_types=1);

use App\Router;
use App\Controllers\HomeController;
use App\Controllers\ShopController;
use App\Controllers\CourseController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\BannerController;
use App\Controllers\Admin\ProductController;
use App\Controllers\Admin\CourseController as AdminCourseController;
use App\Controllers\Admin\SettingsController;

require dirname(__DIR__) . '/src/bootstrap.php';

$router = new Router();

/* ----------------------------- Sitio público ----------------------------- */
$router->get('/', [HomeController::class, 'index']);
$router->get('/tienda', [ShopController::class, 'index']);
$router->get('/tienda/{id}', [ShopController::class, 'show']);
$router->get('/cursos', [CourseController::class, 'index']);
$router->get('/cursos/{id}', [CourseController::class, 'show']);

/* --------------------------- Panel administrativo ------------------------ */
$router->get('/admin/login', [AuthController::class, 'showLogin']);
$router->post('/admin/login', [AuthController::class, 'login']);
$router->post('/admin/logout', [AuthController::class, 'logout']);

$router->get('/admin', [DashboardController::class, 'index']);

// Banners
$router->get('/admin/banners', [BannerController::class, 'index']);
$router->get('/admin/banners/create', [BannerController::class, 'create']);
$router->post('/admin/banners', [BannerController::class, 'store']);
$router->get('/admin/banners/{id}/edit', [BannerController::class, 'edit']);
$router->post('/admin/banners/{id}', [BannerController::class, 'update']);
$router->post('/admin/banners/{id}/delete', [BannerController::class, 'destroy']);

// Productos
$router->get('/admin/products', [ProductController::class, 'index']);
$router->get('/admin/products/create', [ProductController::class, 'create']);
$router->post('/admin/products', [ProductController::class, 'store']);
$router->get('/admin/products/{id}/edit', [ProductController::class, 'edit']);
$router->post('/admin/products/{id}', [ProductController::class, 'update']);
$router->post('/admin/products/{id}/delete', [ProductController::class, 'destroy']);
$router->post('/admin/products/{id}/images/{imageId}/delete', [ProductController::class, 'destroyImage']);

// Cursos
$router->get('/admin/courses', [AdminCourseController::class, 'index']);
$router->get('/admin/courses/create', [AdminCourseController::class, 'create']);
$router->post('/admin/courses', [AdminCourseController::class, 'store']);
$router->get('/admin/courses/{id}/edit', [AdminCourseController::class, 'edit']);
$router->post('/admin/courses/{id}', [AdminCourseController::class, 'update']);
$router->post('/admin/courses/{id}/delete', [AdminCourseController::class, 'destroy']);

// Ajustes
$router->get('/admin/settings', [SettingsController::class, 'index']);
$router->post('/admin/settings', [SettingsController::class, 'update']);

// Beneficios
$router->post('/admin/benefits', [SettingsController::class, 'storeBenefit']);
$router->post('/admin/benefits/{id}', [SettingsController::class, 'updateBenefit']);
$router->post('/admin/benefits/{id}/delete', [SettingsController::class, 'destroyBenefit']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
