<?php
/** @var string $templatePath */
$appName = config('app.name');
$navItems = [
    ['label' => 'Panel', 'url' => '/admin', 'icon' => 'dashboard', 'match' => '/admin'],
    ['label' => 'Banners', 'url' => '/admin/banners', 'icon' => 'image', 'match' => '/admin/banners'],
    ['label' => 'Productos', 'url' => '/admin/products', 'icon' => 'bag', 'match' => '/admin/products'],
    ['label' => 'Cursos', 'url' => '/admin/courses', 'icon' => 'academic', 'match' => '/admin/courses'],
    ['label' => 'Ajustes', 'url' => '/admin/settings', 'icon' => 'settings', 'match' => '/admin/settings'],
];
$current = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
$success = flash('success');
$error = flash('error');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Panel administrativo') ?> — <?= e($appName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body class="admin-shell min-h-screen bg-white text-black">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside data-admin-sidebar class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full border-r border-crimson/45 bg-black p-5 text-white transition-transform lg:static lg:translate-x-0">
        <div class="flex items-center gap-3 px-2 py-2">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-crimson font-display text-lg font-semibold text-white">Y</span>
            <div>
                <p class="font-serif text-lg font-semibold leading-tight"><?= e($appName) ?></p>
                <p class="text-[10px] uppercase tracking-[0.2em] text-white/40">Admin</p>
            </div>
        </div>

        <nav class="mt-8 space-y-1">
            <?php foreach ($navItems as $item): ?>
                <?php $active = $item['match'] === '/admin' ? $current === '/admin' : str_starts_with($current, $item['match']); ?>
                <a href="<?= url($item['url']) ?>" class="admin-link <?= $active ? 'admin-link-active' : '' ?>">
                    <?= icon($item['icon'], 'h-5 w-5') ?>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="absolute inset-x-5 bottom-5 space-y-3">
            <a href="<?= url('/') ?>" target="_blank" class="admin-link">
                <?= icon('store', 'h-5 w-5') ?><span>Ver sitio</span>
            </a>
            <form method="post" action="<?= url('/admin/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="admin-link w-full">
                    <?= icon('logout', 'h-5 w-5') ?><span>Cerrar sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <div data-admin-overlay class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

    <!-- Main -->
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex h-16 items-center justify-between gap-4 border-b border-sand bg-white/80 px-5 backdrop-blur sm:px-8">
            <div class="flex items-center gap-3">
                <button type="button" data-admin-toggle class="flex h-10 w-10 items-center justify-center rounded-xl border border-sand text-brand-800 lg:hidden" aria-label="Menú">
                    <?= icon('menu', 'h-5 w-5') ?>
                </button>
                <h1 class="font-serif text-xl font-semibold text-brand-900"><?= e($pageTitle ?? 'Panel administrativo') ?></h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden text-sm text-ink/50 sm:block"><?= e(\App\Auth::user() ?? '') ?></span>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 font-semibold text-brand-700"><?= e(strtoupper(substr((string) (\App\Auth::user() ?? 'A'), 0, 1))) ?></span>
            </div>
        </header>

        <main class="flex-1 px-5 py-8 sm:px-8">
            <?php if ($success): ?>
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                    <?= icon('check', 'h-5 w-5') ?><span><?= e($success) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800">
                    <?= icon('close', 'h-5 w-5') ?><span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <?php require $templatePath; ?>
        </main>
    </div>
</div>
<script src="<?= asset('assets/js/app.js') ?>"></script>
<script>
    (function () {
        const sidebar = document.querySelector('[data-admin-sidebar]');
        const overlay = document.querySelector('[data-admin-overlay]');
        const toggle = document.querySelector('[data-admin-toggle]');
        if (!sidebar || !toggle) return;
        const close = () => {
            sidebar.classList.add('-translate-x-full');
            overlay?.classList.add('hidden');
        };
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay?.classList.toggle('hidden');
        });
        overlay?.addEventListener('click', close);
    })();
</script>
</body>
</html>
