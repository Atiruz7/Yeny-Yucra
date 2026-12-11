<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;
use App\Upload;

final class BannerController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();
        $banners = Database::all('SELECT * FROM banners ORDER BY kind ASC, sort ASC, id ASC');
        $benefits = Database::all('SELECT * FROM benefits ORDER BY sort ASC, id ASC');

        view('admin/banners/index', [
            'pageTitle' => 'Banners',
            'banners' => $banners,
            'benefits' => $benefits,
        ], 'admin');
    }

    public function create(): void
    {
        Auth::require();
        view('admin/banners/form', [
            'pageTitle' => 'Nuevo banner',
            'banner' => null,
            'action' => '/admin/banners',
        ], 'admin');
    }

    public function store(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $kind = $this->kind($_POST['kind'] ?? 'hero');
        $bg = null;
        $video = null;

        try {
            $bgSubdir = $kind === 'cafe' ? 'cafe' : 'hero';
            $bg = Upload::store('bg_image', $bgSubdir, 'image');
            if ($kind === 'cafe') {
                $video = Upload::store('video', 'cafe', 'video');
            }
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/banners/create');
        }

        Database::execute(
            'INSERT INTO banners (kind, title, description, bg_image, video, button1_title, button1_url, button2_title, button2_url, active, sort)
             VALUES (:kind, :title, :description, :bg, :video, :b1t, :b1u, :b2t, :b2u, :active, :sort)',
            [
                'kind' => $kind,
                'title' => trim((string) ($_POST['title'] ?? '')),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'bg' => $bg,
                'video' => $video,
                'b1t' => trim((string) ($_POST['button1_title'] ?? '')),
                'b1u' => trim((string) ($_POST['button1_url'] ?? '')),
                'b2t' => trim((string) ($_POST['button2_title'] ?? '')),
                'b2u' => trim((string) ($_POST['button2_url'] ?? '')),
                'active' => isset($_POST['active']) ? 1 : 0,
                'sort' => (int) ($_POST['sort'] ?? 0),
            ]
        );

        flash('success', 'Banner creado correctamente.');
        redirect('/admin/banners');
    }

    public function edit(string $id): void
    {
        Auth::require();
        $banner = Database::first('SELECT * FROM banners WHERE id = :id', ['id' => (int) $id]);
        if ($banner === null) {
            flash('error', 'Banner no encontrado.');
            redirect('/admin/banners');
        }

        view('admin/banners/form', [
            'pageTitle' => 'Editar banner',
            'banner' => $banner,
            'action' => '/admin/banners/' . (int) $id,
        ], 'admin');
    }

    public function update(string $id): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $banner = Database::first('SELECT * FROM banners WHERE id = :id', ['id' => (int) $id]);
        if ($banner === null) {
            flash('error', 'Banner no encontrado.');
            redirect('/admin/banners');
        }

        $kind = $this->kind($_POST['kind'] ?? $banner['kind']);
        $bgSubdir = $kind === 'cafe' ? 'cafe' : 'hero';

        try {
            $newBg = Upload::store('bg_image', $bgSubdir, 'image');
            $bg = $newBg ?? $banner['bg_image'];
            if (!empty($_POST['remove_bg_image']) && $newBg === null) {
                $bg = null;
            }

            if ($kind === 'cafe') {
                $newVideo = Upload::store('video', 'cafe', 'video');
                $video = $newVideo ?? $banner['video'];
                if (!empty($_POST['remove_video']) && $newVideo === null) {
                    $video = null;
                }
            } else {
                $video = null;
            }
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/banners/' . (int) $id . '/edit');
        }

        if ($bg !== $banner['bg_image'] && $banner['bg_image']) {
            Upload::delete($banner['bg_image']);
        }
        if ($video !== $banner['video'] && $banner['video']) {
            Upload::delete($banner['video']);
        }

        Database::execute(
            'UPDATE banners SET kind = :kind, title = :title, description = :description, bg_image = :bg, video = :video,
             button1_title = :b1t, button1_url = :b1u, button2_title = :b2t, button2_url = :b2u, active = :active, sort = :sort
             WHERE id = :id',
            [
                'kind' => $kind,
                'title' => trim((string) ($_POST['title'] ?? '')),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'bg' => $bg,
                'video' => $video,
                'b1t' => trim((string) ($_POST['button1_title'] ?? '')),
                'b1u' => trim((string) ($_POST['button1_url'] ?? '')),
                'b2t' => trim((string) ($_POST['button2_title'] ?? '')),
                'b2u' => trim((string) ($_POST['button2_url'] ?? '')),
                'active' => isset($_POST['active']) ? 1 : 0,
                'sort' => (int) ($_POST['sort'] ?? 0),
                'id' => (int) $id,
            ]
        );

        flash('success', 'Banner actualizado correctamente.');
        redirect('/admin/banners');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        csrf_verify();

        $banner = Database::first('SELECT * FROM banners WHERE id = :id', ['id' => (int) $id]);
        if ($banner !== null) {
            Upload::delete($banner['bg_image']);
            Upload::delete($banner['video']);
            Database::execute('DELETE FROM banners WHERE id = :id', ['id' => (int) $id]);
            flash('success', 'Banner eliminado.');
        }

        redirect('/admin/banners');
    }

    private function kind(mixed $kind): string
    {
        return in_array($kind, ['hero', 'cafe'], true) ? (string) $kind : 'hero';
    }
}
