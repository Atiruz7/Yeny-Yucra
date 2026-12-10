<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;
use App\Upload;

final class ProductController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureProductColumns();
        $products = Database::all(
            'SELECT p.*, (SELECT COUNT(*) FROM product_images pi WHERE pi.product_id = p.id) AS images_count,
                    (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort ASC, id ASC LIMIT 1) AS image
             FROM products p ORDER BY p.id DESC'
        );

        view('admin/products/index', [
            'pageTitle' => 'Productos',
            'products' => $products,
        ], 'admin');
    }

    public function create(): void
    {
        Auth::require();
        Database::ensureProductColumns();
        $categories = Database::all("SELECT DISTINCT TRIM(category) AS name FROM products WHERE TRIM(COALESCE(category, '')) != '' ORDER BY name ASC");
        view('admin/products/form', [
            'pageTitle' => 'Nuevo producto',
            'product' => null,
            'images' => [],
            'categories' => array_column($categories, 'name'),
            'action' => '/admin/products',
        ], 'admin');
    }

    public function store(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureProductColumns();

        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'El título del producto es obligatorio.');
            redirect('/admin/products/create');
        }

        Database::execute(
            'INSERT INTO products (title, category, price, description, in_stock, active) VALUES (:title, :category, :price, :description, :in_stock, :active)',
            [
                'title' => $title,
                'category' => trim((string) ($_POST['category'] ?? '')),
                'price' => $this->price($_POST['price'] ?? ''),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'in_stock' => isset($_POST['in_stock']) ? 1 : 0,
                'active' => isset($_POST['active']) ? 1 : 0,
            ]
        );
        $productId = Database::lastId();

        try {
            $paths = Upload::storeMany('images', 'products', 'image');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/products/' . $productId . '/edit');
        }

        $this->saveImages($productId, $paths);

        flash('success', 'Producto creado correctamente.');
        redirect('/admin/products');
    }

    public function edit(string $id): void
    {
        Auth::require();
        Database::ensureProductColumns();
        $product = Database::first('SELECT * FROM products WHERE id = :id', ['id' => (int) $id]);
        if ($product === null) {
            flash('error', 'Producto no encontrado.');
            redirect('/admin/products');
        }

        $images = Database::all('SELECT * FROM product_images WHERE product_id = :id ORDER BY sort ASC, id ASC', ['id' => (int) $id]);
        $categories = Database::all("SELECT DISTINCT TRIM(category) AS name FROM products WHERE TRIM(COALESCE(category, '')) != '' ORDER BY name ASC");

        view('admin/products/form', [
            'pageTitle' => 'Editar producto',
            'product' => $product,
            'images' => $images,
            'categories' => array_column($categories, 'name'),
            'action' => '/admin/products/' . (int) $id,
        ], 'admin');
    }

    public function update(string $id): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureProductColumns();

        $product = Database::first('SELECT * FROM products WHERE id = :id', ['id' => (int) $id]);
        if ($product === null) {
            flash('error', 'Producto no encontrado.');
            redirect('/admin/products');
        }

        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'El título del producto es obligatorio.');
            redirect('/admin/products/' . (int) $id . '/edit');
        }

        Database::execute(
            'UPDATE products SET title = :title, category = :category, price = :price, description = :description, in_stock = :in_stock, active = :active WHERE id = :id',
            [
                'title' => $title,
                'category' => trim((string) ($_POST['category'] ?? '')),
                'price' => $this->price($_POST['price'] ?? ''),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'in_stock' => isset($_POST['in_stock']) ? 1 : 0,
                'active' => isset($_POST['active']) ? 1 : 0,
                'id' => (int) $id,
            ]
        );

        try {
            $paths = Upload::storeMany('images', 'products', 'image');
            $this->saveImages((int) $id, $paths);
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
        }

        flash('success', 'Producto actualizado correctamente.');
        redirect('/admin/products/' . (int) $id . '/edit');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        csrf_verify();

        $images = Database::all('SELECT * FROM product_images WHERE product_id = :id', ['id' => (int) $id]);
        foreach ($images as $img) {
            Upload::delete($img['path']);
        }

        Database::execute('DELETE FROM products WHERE id = :id', ['id' => (int) $id]);
        flash('success', 'Producto eliminado.');
        redirect('/admin/products');
    }

    public function destroyImage(string $id, string $imageId): void
    {
        Auth::require();
        csrf_verify();

        $image = Database::first(
            'SELECT * FROM product_images WHERE id = :image AND product_id = :product',
            ['image' => (int) $imageId, 'product' => (int) $id]
        );

        if ($image !== null) {
            Upload::delete($image['path']);
            Database::execute('DELETE FROM product_images WHERE id = :id', ['id' => (int) $imageId]);
            flash('success', 'Imagen eliminada.');
        }

        redirect('/admin/products/' . (int) $id . '/edit');
    }

    private function saveImages(int $productId, array $paths): void
    {
        if (empty($paths)) {
            return;
        }
        $sort = (int) Database::connection()
            ->query('SELECT COALESCE(MAX(sort), -1) + 1 FROM product_images WHERE product_id = ' . $productId)
            ->fetchColumn();

        foreach ($paths as $path) {
            Database::execute(
                'INSERT INTO product_images (product_id, path, sort) VALUES (:product, :path, :sort)',
                ['product' => $productId, 'path' => $path, 'sort' => $sort++]
            );
        }
    }

    private function price(mixed $value): ?float
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $clean = preg_replace('/[^0-9.,]/', '', $value) ?? '';
        $clean = str_replace(',', '.', $clean);
        $number = (float) $clean;
        return $number > 0 ? $number : null;
    }
}
