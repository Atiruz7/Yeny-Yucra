<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/**
 * Gestión de archivos subidos (imágenes y videos).
 */
final class Upload
{
    /**
     * Procesa un único archivo de $_FILES[$field].
     *
     * @param string $field   Nombre del input file.
     * @param string $subdir  Subcarpeta dentro de uploads (hero, products, etc).
     * @param string $type    'image' | 'video' | 'any'.
     * @return string|null    Ruta relativa (ej: products/abc.jpg) o null si no se subió nada.
     */
    public static function store(string $field, string $subdir, string $type = 'image'): ?string
    {
        if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
            return null;
        }

        $file = $_FILES[$field];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Error al subir el archivo (código ' . $file['error'] . ').');
        }

        $maxSize = (int) config('uploads.max_size');
        if ($file['size'] > $maxSize) {
            throw new RuntimeException('El archivo supera el tamaño máximo permitido.');
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?? '';

        $allowedImages = (array) config('uploads.image_ext');
        $allowedVideos = (array) config('uploads.video_ext');

        $allowed = match ($type) {
            'image' => $allowedImages,
            'video' => $allowedVideos,
            'any'   => array_merge($allowedImages, $allowedVideos),
            default => $allowedImages,
        };

        if (!in_array($ext, $allowed, true)) {
            throw new RuntimeException('Tipo de archivo no permitido: .' . $ext);
        }

        $base = (string) config('uploads.dir');
        $targetDir = $base . '/' . trim($subdir, '/');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $name = date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
        $destination = $targetDir . '/' . $name;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('No se pudo guardar el archivo subido.');
        }

        return trim($subdir, '/') . '/' . $name;
    }

    /**
     * Procesa múltiples archivos de $_FILES[$field] (input multiple).
     *
     * @return array<int,string> Rutas relativas guardadas.
     */
    public static function storeMany(string $field, string $subdir, string $type = 'image'): array
    {
        if (!isset($_FILES[$field]) || !is_array($_FILES[$field]['name'] ?? null)) {
            return [];
        }

        $saved = [];
        $files = $_FILES[$field];
        $count = is_array($files['name']) ? count($files['name']) : 0;

        for ($i = 0; $i < $count; $i++) {
            if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            // Reconstruye un $_FILES individual para reutilizar store().
            $_FILES['__single_upload'] = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];

            $path = self::store('__single_upload', $subdir, $type);
            if ($path !== null) {
                $saved[] = $path;
            }
        }

        unset($_FILES['__single_upload']);
        return $saved;
    }

    /**
     * Elimina un archivo previamente subido (ruta relativa a uploads).
     */
    public static function delete(?string $relative): void
    {
        if ($relative === null || $relative === '') {
            return;
        }
        $base = realpath((string) config('uploads.dir'));
        $target = realpath((string) config('uploads.dir') . '/' . ltrim($relative, '/'));
        if ($base !== false && $target !== false && str_starts_with($target, $base) && is_file($target)) {
            @unlink($target);
        }
    }
}
