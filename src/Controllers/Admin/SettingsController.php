<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;
use App\Upload;

final class SettingsController
{
    private const KEYS = [
        'brand_name',
        'site_tagline',
        'purpose_badge',
        'purpose_title',
        'purpose_subtitle',
        'purpose_quote',
        'purpose_text',
        'benefits_badge',
        'benefits_title',
        'benefits_subtitle',
        'courses_badge',
        'courses_title',
        'courses_subtitle',
        'products_badge',
        'products_title',
        'products_subtitle',
        'cta_title',
        'cta_subtitle',
        'cta_button_text',
        'footer_about',
        'footer_extra',
        'contact_email',
        'contact_phone',
        'contact_address',
        'whatsapp_number',
        'tiktok_url',
        'facebook_url',
        'instagram_url',
        'cafe_whatsapp_message',
        'sec_hero_order',
        'sec_purpose_order',
        'sec_cafe_order',
        'sec_benefits_order',
        'sec_courses_order',
        'sec_products_order',
        'sec_cta_order',
    ];

    private const SECTION_TOGGLES = [
        'sec_hero_active',
        'sec_purpose_active',
        'sec_cafe_active',
        'sec_benefits_active',
        'sec_courses_active',
        'sec_products_active',
        'sec_cta_active',
    ];

    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();

        $settings = [];
        foreach (settings_all() as $row) {
            $settings[$row['key']] = (string) $row['value'];
        }

        $benefits = Database::all('SELECT * FROM benefits ORDER BY sort ASC, id ASC');

        view('admin/settings/index', [
            'pageTitle' => 'Ajustes y Secciones',
            'settings' => $settings,
            'benefits' => $benefits,
        ], 'admin');
    }

    public function update(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        foreach (self::KEYS as $key) {
            if (array_key_exists($key, $_POST)) {
                $this->saveSetting($key, trim((string) $_POST[$key]));
            }
        }

        foreach (self::SECTION_TOGGLES as $toggleKey) {
            $this->saveSetting($toggleKey, isset($_POST[$toggleKey]) ? '1' : '0');
        }

        if (isset($_POST['purpose_cards']) && is_array($_POST['purpose_cards'])) {
            $cards = [];
            foreach ($_POST['purpose_cards'] as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $text = trim((string) ($row['text'] ?? ''));
                if ($text === '') {
                    continue;
                }
                $cards[] = [
                    'text' => $text,
                    'sort' => (int) ($row['sort'] ?? count($cards) + 1),
                    'active' => isset($row['active']) ? 1 : 0,
                ];
            }
            usort($cards, static fn (array $a, array $b): int => $a['sort'] <=> $b['sort']);
            $this->saveSetting(
                'purpose_cards',
                json_encode($cards, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]'
            );
            $activeTexts = array_map(
                static fn (array $c): string => $c['text'],
                array_filter($cards, static fn (array $c): bool => $c['active'] === 1)
            );
            if (!empty($activeTexts)) {
                $this->saveSetting('purpose_text', implode("\n", $activeTexts));
            }
        }

        $imageFields = [
            'qr_image' => 'settings',
            'brand_logo' => 'settings',
            'purpose_image' => 'sections',
        ];

        try {
            foreach ($imageFields as $field => $subdir) {
                $uploaded = Upload::store($field, $subdir, 'image');
                $previous = setting($field);

                if ($uploaded !== null) {
                    if ($previous) {
                        Upload::delete($previous);
                    }
                    $this->saveSetting($field, $uploaded);
                } elseif (!empty($_POST['remove_' . $field]) && $previous) {
                    Upload::delete($previous);
                    $this->saveSetting($field, '');
                }
            }
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/settings');
        }

        flash('success', 'Ajustes guardados correctamente.');
        redirect('/admin/settings');
    }

    public function storeBenefit(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'El título del área de oportunidad es obligatorio.');
            redirect('/admin/settings');
        }

        $image = null;
        try {
            $image = Upload::store('image', 'benefits', 'image');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/settings');
        }

        $maxSort = (int) Database::connection()->query('SELECT COALESCE(MAX(sort), -1) + 1 FROM benefits')->fetchColumn();

        Database::execute(
            'INSERT INTO benefits (icon, title, "text", image, link, active, sort) VALUES (:icon, :title, :text, :image, :link, :active, :sort)',
            [
                'icon' => trim((string) ($_POST['icon'] ?? 'sparkles')),
                'title' => $title,
                'text' => trim((string) ($_POST['text'] ?? '')),
                'image' => $image,
                'link' => trim((string) ($_POST['link'] ?? '')),
                'active' => isset($_POST['active']) ? 1 : 0,
                'sort' => (int) ($_POST['sort'] ?? $maxSort),
            ]
        );

        flash('success', 'Área de oportunidad agregada.');
        redirect('/admin/settings');
    }

    public function updateBenefit(string $id): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $benefit = Database::first('SELECT * FROM benefits WHERE id = :id', ['id' => (int) $id]);
        if ($benefit === null) {
            flash('error', 'Registro no encontrado.');
            redirect('/admin/settings');
        }

        $image = $benefit['image'] ?? null;
        try {
            $newImage = Upload::store('image', 'benefits', 'image');
            if ($newImage !== null) {
                if ($image) {
                    Upload::delete($image);
                }
                $image = $newImage;
            }
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/settings');
        }

        Database::execute(
            'UPDATE benefits SET icon = :icon, title = :title, "text" = :text, image = :image, link = :link, active = :active, sort = :sort WHERE id = :id',
            [
                'icon' => trim((string) ($_POST['icon'] ?? 'sparkles')),
                'title' => trim((string) ($_POST['title'] ?? '')),
                'text' => trim((string) ($_POST['text'] ?? '')),
                'image' => $image,
                'link' => trim((string) ($_POST['link'] ?? '')),
                'active' => isset($_POST['active']) ? 1 : 0,
                'sort' => (int) ($_POST['sort'] ?? 0),
                'id' => (int) $id,
            ]
        );

        flash('success', 'Área de oportunidad actualizada.');
        redirect('/admin/settings');
    }

    public function destroyBenefit(string $id): void
    {
        Auth::require();
        csrf_verify();

        $benefit = Database::first('SELECT * FROM benefits WHERE id = :id', ['id' => (int) $id]);
        if ($benefit !== null && !empty($benefit['image'])) {
            Upload::delete($benefit['image']);
        }

        Database::execute('DELETE FROM benefits WHERE id = :id', ['id' => (int) $id]);
        flash('success', 'Área de oportunidad eliminada.');
        redirect('/admin/settings');
    }

    private function saveSetting(string $key, string $value): void
    {
        Database::execute(
            'INSERT INTO settings (key, value) VALUES (:key, :value)
             ON CONFLICT(key) DO UPDATE SET value = excluded.value',
            ['key' => $key, 'value' => $value]
        );
    }
}
