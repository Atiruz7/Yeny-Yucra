<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class HomeController
{
    public function index(): void
    {
        $hero = Database::first(
            'SELECT * FROM banners WHERE kind = :kind AND active = 1 ORDER BY sort ASC, id ASC LIMIT 1',
            ['kind' => 'hero']
        );

        $cafe = Database::first(
            'SELECT * FROM banners WHERE kind = :kind AND active = 1 ORDER BY sort ASC, id ASC LIMIT 1',
            ['kind' => 'cafe']
        );

        $benefits = Database::all('SELECT * FROM benefits ORDER BY sort ASC, id ASC');
        $courses = Database::all('SELECT * FROM courses WHERE active = 1 ORDER BY id DESC LIMIT 3');
        $products = Database::all(
            'SELECT p.*, (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort ASC, id ASC LIMIT 1) AS image
             FROM products p WHERE p.active = 1 ORDER BY p.id DESC LIMIT 4'
        );

        $cafeWhatsapp = whatsapp_link(setting('cafe_whatsapp_message'));

        view('home', [
            'hero' => $hero,
            'cafe' => $cafe,
            'benefits' => $benefits,
            'courses' => $courses,
            'products' => $products,
            'cafeWhatsapp' => $cafeWhatsapp,
            'purposeText' => setting('purpose_text'),
        ]);
    }
}
