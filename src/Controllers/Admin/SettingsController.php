<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;
use App\Upload;

final class SettingsController
{
    private const KEYS = [
        'site_tagline',
        'purpose_text',
        'footer_about',
        'contact_email',
        'contact_phone',
        'contact_address',
        'whatsapp_number',
        'tiktok_url',
        'facebook_url',
        'instagram_url',
        'cafe_whatsapp_message',
    ];

    public function index(): void
    {
        Auth::require();

        $settings = [];
        foreach (settings_all() as $row) {
            $settings[$row['key']] = (string) $row['value'];
        }

        $benefits = Database::all('SELECT * FROM benefits ORDER BY sort ASC, id ASC');

        view('admin/settings/index', [
            'pageTitle' => 'Ajustes',
            'settings' => $settings,
            'benefits' => $benefits,
        ], 'admin');
    }

    public function update(): void
    {
        Auth::require();
        csrf_verify();

        foreach (self::KEYS as $key) {
            if (array_key_exists($key, $_POST)) {
                Database::execute(
                    'INSERT INTO settings (key, value) VALUES (:key, :value)
                     ON CONFLICT(key) DO UPDATE SET value = excluded.value',
                    ['key' => $key, 'value' => trim((string) $_POST[$key])]
                );
            }
        }

        try {
            $qr = Upload::store('qr_image', 'settings', 'image');
            if ($qr !== null) {
                $previous = setting('qr_image');
                if ($previous) {
                    Upload::delete($previous);
                }
                Database::execute(
                    'INSERT INTO settings (key, value) VALUES (:key, :value)
                     ON CONFLICT(key) DO UPDATE SET value = excluded.value',
                    ['key' => 'qr_image', 'value' => $qr]
                );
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

        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'El título del beneficio es obligatorio.');
            redirect('/admin/settings');
        }

        $maxSort = (int) Database::connection()->query('SELECT COALESCE(MAX(sort), -1) + 1 FROM benefits')->fetchColumn();

        Database::execute(
            'INSERT INTO benefits (icon, title, "text", sort) VALUES (:icon, :title, :text, :sort)',
            [
                'icon' => trim((string) ($_POST['icon'] ?? 'sparkles')),
                'title' => $title,
                'text' => trim((string) ($_POST['text'] ?? '')),
                'sort' => (int) ($_POST['sort'] ?? $maxSort),
            ]
        );

        flash('success', 'Beneficio agregado.');
        redirect('/admin/settings');
    }

    public function updateBenefit(string $id): void
    {
        Auth::require();
        csrf_verify();

        Database::execute(
            'UPDATE benefits SET icon = :icon, title = :title, "text" = :text, sort = :sort WHERE id = :id',
            [
                'icon' => trim((string) ($_POST['icon'] ?? 'sparkles')),
                'title' => trim((string) ($_POST['title'] ?? '')),
                'text' => trim((string) ($_POST['text'] ?? '')),
                'sort' => (int) ($_POST['sort'] ?? 0),
                'id' => (int) $id,
            ]
        );

        flash('success', 'Beneficio actualizado.');
        redirect('/admin/settings');
    }

    public function destroyBenefit(string $id): void
    {
        Auth::require();
        csrf_verify();

        Database::execute('DELETE FROM benefits WHERE id = :id', ['id' => (int) $id]);
        flash('success', 'Beneficio eliminado.');
        redirect('/admin/settings');
    }
}
