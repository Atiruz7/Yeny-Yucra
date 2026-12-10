<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class ShopController
{
    public function index(): void
    {
        Database::ensureProductColumns();

        $search = trim((string) ($_GET['search'] ?? ''));
        $category = trim((string) ($_GET['categoria'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 24;

        $categories = Database::all(
            "SELECT TRIM(category) AS name, COUNT(*) AS total
             FROM products
             WHERE active = 1 AND TRIM(COALESCE(category, '')) != ''
             GROUP BY TRIM(category)
             ORDER BY name ASC"
        );

        $totalAll = (int) (Database::first('SELECT COUNT(*) AS c FROM products WHERE active = 1')['c'] ?? 0);

        $where = ['p.active = 1'];
        $params = [];

        if ($category !== '') {
            $where[] = 'TRIM(COALESCE(p.category, "")) = :category';
            $params['category'] = $category;
        }
        if ($search !== '') {
            $where[] = '(p.title LIKE :q OR COALESCE(p.description, "") LIKE :q OR COALESCE(p.category, "") LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }

        $whereSql = implode(' AND ', $where);
        $total = (int) (Database::first("SELECT COUNT(*) AS c FROM products p WHERE $whereSql", $params)['c'] ?? 0);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort ASC, id ASC LIMIT 1) AS image
                FROM products p
                WHERE $whereSql
                ORDER BY p.in_stock DESC, p.id DESC
                LIMIT $perPage OFFSET $offset";
        $products = Database::all($sql, $params);

        view('shop/index', [
            'products' => $products,
            'categories' => $categories,
            'totalAll' => $totalAll,
            'search' => $search,
            'category' => $category,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'perPage' => $perPage,
        ]);
    }

    public function show(string $id): void
    {
        Database::ensureProductColumns();

        $product = Database::first(
            'SELECT * FROM products WHERE id = :id AND active = 1',
            ['id' => (int) $id]
        );

        if ($product === null) {
            http_response_code(404);
            view('errors/404', [], 'public');
            return;
        }

        $images = Database::all(
            'SELECT * FROM product_images WHERE product_id = :id ORDER BY sort ASC, id ASC',
            ['id' => (int) $id]
        );

        $otherProducts = Database::all(
            'SELECT p.*, (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort ASC, id ASC LIMIT 1) AS image
             FROM products p
             WHERE p.active = 1 AND p.id != :id
             ORDER BY CASE WHEN TRIM(COALESCE(p.category, "")) = :cat AND :cat != "" THEN 0 ELSE 1 END, p.in_stock DESC, p.id DESC
             LIMIT 4',
            [
                'id' => (int) $id,
                'cat' => trim((string) ($product['category'] ?? '')),
            ]
        );

        view('shop/show', [
            'product' => $product,
            'images' => $images,
            'otherProducts' => $otherProducts,
        ]);
    }
}
