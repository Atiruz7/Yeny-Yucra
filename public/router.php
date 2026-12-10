<?php

/**
 * Router para el servidor embebido de PHP:
 *   php -S localhost:8000 -t public public/router.php
 * Sirve archivos estáticos si existen; de lo contrario delega al front controller.
 */

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    return false; // deja que el servidor embebido entregue el archivo
}

require __DIR__ . '/index.php';
