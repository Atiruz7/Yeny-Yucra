<?php

declare(strict_types=1);

/**
 * Funciones de apoyo globales.
 */

use App\Database;

if (!function_exists('config')) {
    function config(string $path, mixed $default = null): mixed
    {
        $config = $GLOBALS['__config'] ?? [];
        foreach (explode('.', $path) as $segment) {
            if (!is_array($config) || !array_key_exists($segment, $config)) {
                return $default;
            }
            $config = $config[$segment];
        }
        return $config;
    }
}

if (!function_exists('e')) {
    /** Escapa texto para salida HTML. */
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    /** Genera una URL absoluta a partir de una ruta relativa. */
    function url(string $path = '/'): string
    {
        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }
        return $path;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('/' . ltrim($path, '/'));
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('back')) {
    function back(string $fallback = '/'): never
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? null;
        if ($ref) {
            header('Location: ' . $ref);
            exit;
        }
        redirect($fallback);
    }
}

if (!function_exists('old')) {
    function old(string $key, string $default = ''): string
    {
        return (string) ($_SESSION['_old'][$key] ?? $default);
    }
}

if (!function_exists('flash')) {
    function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }
        $value = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(): void
    {
        $token = $_POST['_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('Token CSRF inválido. Vuelve a intentarlo.');
        }
    }
}

if (!function_exists('setting')) {
    function setting(string $key, string $default = ''): string
    {
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            try {
                $rows = Database::connection()->query('SELECT key, value FROM settings')->fetchAll();
                foreach ($rows as $row) {
                    $cache[$row['key']] = (string) $row['value'];
                }
            } catch (Throwable) {
                $cache = [];
            }
        }
        return $cache[$key] ?? $default;
    }
}

if (!function_exists('settings_all')) {
    function settings_all(): array
    {
        return Database::connection()->query('SELECT key, value FROM settings')->fetchAll() ?: [];
    }
}

if (!function_exists('money')) {
    /** Formatea un precio opcional en soles. Devuelve '' si no hay precio. */
    function money(?float $value): string
    {
        if ($value === null || $value <= 0) {
            return '';
        }
        return 'S/ ' . number_format($value, 2, '.', ',');
    }
}

if (!function_exists('whatsapp_link')) {
    /** Construye el enlace de WhatsApp con mensaje prellenado. */
    function whatsapp_link(?string $message = null): string
    {
        $raw = setting('whatsapp_number', '51958580806');
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        $link = 'https://wa.me/' . $digits;
        if ($message !== null && $message !== '') {
            $link .= '?text=' . rawurlencode($message);
        }
        return $link;
    }
}

if (!function_exists('view')) {
    /** Renderiza una vista dentro de un layout. */
    function view(string $template, array $data = [], string $layout = 'public'): void
    {
        $data['__template'] = $template;
        extract($data, EXTR_SKIP);
        $templatePath = BASE_PATH . '/views/' . $template . '.php';
        if (!is_file($templatePath)) {
            throw new RuntimeException("Vista no encontrada: $template");
        }
        $layoutPath = BASE_PATH . '/views/layouts/' . $layout . '.php';
        // El layout incluirá $templatePath.
        require $layoutPath;
    }
}

if (!function_exists('render_partial')) {
    function render_partial(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require BASE_PATH . '/views/' . $template . '.php';
    }
}

if (!function_exists('is_active')) {
    function is_active(string $path): bool
    {
        $current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $current = rtrim($current, '/') ?: '/';
        $path = rtrim($path, '/') ?: '/';
        return $current === $path || ($path !== '/' && str_starts_with($current, $path));
    }
}

if (!function_exists('upload_path')) {
    function upload_path(string $relative): string
    {
        return config('uploads.url_base') . '/' . ltrim($relative, '/');
    }
}

if (!function_exists('icon')) {
    /** Devuelve el SVG de un ícono por nombre (24x24, stroke currentColor). */
    function icon(string $name, string $class = 'h-6 w-6'): string
    {
        $paths = [
            'sparkles' => '<path d="M12 3l1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3z"/><path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15z"/>',
            'academic' => '<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/>',
            'home' => '<path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-6h6v6"/>',
            'bag' => '<path d="M6 8h12l-1 13H7L6 8z"/><path d="M9 8a3 3 0 0 1 6 0"/>',
            'whatsapp' => '<path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.1-5.4A8.5 8.5 0 1 1 21 11.5z"/><path d="M8.5 8.8c0 3.2 2.5 5.7 5.7 5.7.7 0 1.3-.6 1.3-1.3l-1.9-.9-.9.9a5.2 5.2 0 0 1-2-2l.9-.9-.9-1.9c-.7 0-1.4.6-1.4 1.3z"/>',
            'tiktok' => '<path d="M15 4c.5 2.3 2 3.8 4.3 4.1v3c-1.6 0-3.1-.5-4.4-1.4v5.6a5.8 5.8 0 1 1-5.8-5.8c.3 0 .6 0 .9.1v3a2.8 2.8 0 1 0 2 2.7V4H15z"/>',
            'facebook' => '<path d="M14 8.5V6.7c0-.7.5-1.2 1.2-1.2H17V2.5h-2.3C11.8 2.5 10.5 4 10.5 6.2v2.3H8v3h2.5V21H14v-9.5h2.3l.5-3H14z"/>',
            'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/>',
            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6 8.5-6"/>',
            'phone' => '<path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2 2A16.5 16.5 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/>',
            'pin' => '<path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
            'arrow-right' => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
            'calendar' => '<rect x="3.5" y="5" width="17" height="16" rx="2"/><path d="M3.5 9.5h17M8 3v4M16 3v4"/>',
            'quotes' => '<path d="M7 7H4v6h3c0 2-1 3.2-3 3.7V20c4-.6 6-3.4 6-7V7H7zM19 7h-3v6h3c0 2-1 3.2-3 3.7V20c4-.6 6-3.4 6-7V7h-3z" fill="currentColor" stroke="none"/>',
            'check' => '<path d="M5 12.5l4.5 4.5L19 7"/>',
            'chevron' => '<path d="M9 6l6 6-6 6"/>',
            'trash' => '<path d="M4 7h16"/><path d="M9 7V5h6v2"/><path d="M6 7l1 13h10l1-13"/><path d="M10 11v5M14 11v5"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'edit' => '<path d="M4 20h4l10-10-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/>',
            'logout' => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 12h10"/><path d="M15 8l4 4-4 4"/>',
            'dashboard' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>',
            'image' => '<rect x="3.5" y="4.5" width="17" height="15" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M4.5 17l4.5-4.5L13 17l3-3 3.5 3.5"/>',
            'settings' => '<circle cx="12" cy="12" r="3"/><path d="M12 2.5v3M12 18.5v3M4.2 7l2.6 1.5M17.2 15.5l2.6 1.5M4.2 17l2.6-1.5M17.2 8.5l2.6-1.5"/>',
            'video' => '<rect x="3" y="5" width="13" height="14" rx="2.5"/><path d="M16 10l5-3v10l-5-3"/>',
            'store' => '<path d="M4 9l1-4h14l1 4"/><path d="M4 9h16v11H4z"/><path d="M4 9a2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0"/>',
            'book' => '<path d="M5 4.5h9a3 3 0 0 1 3 3V20H8a3 3 0 0 1-3-3V4.5z"/><path d="M8 20a3 3 0 0 1 0-6h9"/>',
            'star' => '<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9 6.8 19.6l1-5.8L3.5 9.7l5.9-.9L12 3.5z"/>',
            'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>',
            'moon' => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
            'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
            'minus' => '<path d="M5 12h14"/>',
            'download' => '<path d="M12 3v12"/><path d="M7 10l5 5 5-5"/><path d="M4 20h16"/>',
            'qr' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM18 18h3v3h-3zM14 20h2M20 14v2"/>',
            'user' => '<circle cx="12" cy="8" r="4"/><path d="M5 20a7 7 0 0 1 14 0"/>',
            'menu-alt' => '<path d="M4 6h16M4 12h16M4 18h10"/>',
        ];
        $path = $paths[$name] ?? $paths['star'];
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="' . e($class) . '" aria-hidden="true">' . $path . '</svg>';
    }
}
