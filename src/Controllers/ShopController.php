<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class ShopController
{
    public function index(): void
    {
        $products = Database::all(
            'SELECT p.*, (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort ASC, id ASC LIMIT 1) AS image
             FROM products p WHERE p.active = 1 ORDER BY p.id DESC'
        );

        view('shop/index', ['products' => $products]);
    }

    public function show(string $id): void
    {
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
             FROM products p WHERE p.active = 1 AND p.id != :id ORDER BY p.id DESC LIMIT 4',
            ['id' => (int) $id]
        );

        view('shop/show', [
            'product' => $product,
            'images' => $images,
            'otherProducts' => $otherProducts,
        ]);
    }
}
