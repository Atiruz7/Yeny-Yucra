<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class HomeController
{
    public function index(): void
    {
        Database::ensureSchema();

        $hero = Database::first(
            'SELECT * FROM banners WHERE kind = :kind AND active = 1 ORDER BY sort ASC, id ASC LIMIT 1',
            ['kind' => 'hero']
        );

        $cafe = Database::first(
            'SELECT * FROM banners WHERE kind = :kind AND active = 1 ORDER BY sort ASC, id ASC LIMIT 1',
            ['kind' => 'cafe']
        );

        $benefits = Database::all('SELECT * FROM benefits WHERE active = 1 ORDER BY sort ASC, id ASC');
        $courses = Database::all('SELECT * FROM courses WHERE active = 1 ORDER BY id DESC');
        $products = Database::all(
            'SELECT p.*, (SELECT path FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort ASC, id ASC LIMIT 1) AS image
             FROM products p WHERE p.active = 1 ORDER BY p.in_stock DESC, p.id DESC LIMIT 12'
        );

        $cafeWhatsapp = whatsapp_link(setting('cafe_whatsapp_message'));

        $sectionDefs = [
            'hero' => 1,
            'purpose' => 2,
            'cafe' => 3,
            'benefits' => 4,
            'courses' => 5,
            'products' => 6,
            'cta' => 7,
        ];
        $sections = [];
        foreach ($sectionDefs as $key => $defaultOrder) {
            $active = setting('sec_' . $key . '_active', '1') === '1';
            $order = (int) setting('sec_' . $key . '_order', (string) $defaultOrder);
            if ($active) {
                $sections[] = ['key' => $key, 'order' => $order];
            }
        }
        usort($sections, static fn (array $a, array $b): int => $a['order'] <=> $b['order']);

        view('home', [
            'hero' => $hero,
            'cafe' => $cafe,
            'benefits' => $benefits,
            'courses' => $courses,
            'products' => $products,
            'sections' => array_column($sections, 'key'),
            'cafeWhatsapp' => $cafeWhatsapp,
            'purposeText' => setting('purpose_text'),
        ]);
    }
}
