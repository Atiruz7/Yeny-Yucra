<?php
$appName = config('app.name');
?>
<header class="sticky top-0 z-50 border-b border-black/10 bg-white/90 backdrop-blur-lg transition-colors duration-200 dark:border-crimson/45 dark:bg-black/90">
    <div class="container-x flex h-20 items-center justify-between gap-4">
        <a href="<?= url('/') ?>" class="group flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-crimson font-display text-lg font-semibold text-white shadow-soft">Y</span>
            <span class="flex flex-col leading-tight">
                <span class="font-display text-xl font-semibold tracking-wide text-black dark:text-white"><?= e($appName) ?></span>
                <span class="text-[11px] font-medium uppercase tracking-[0.18em] text-crimson"><?= e(setting('site_tagline', '')) ?></span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex">
            <a href="<?= url('/') ?>" class="nav-link <?= is_active('/') ? 'nav-link-active' : '' ?>">Inicio</a>
            <a href="<?= url('/cursos') ?>" class="nav-link <?= is_active('/cursos') ? 'nav-link-active' : '' ?>">Cursos</a>
            <a href="<?= url('/tienda') ?>" class="nav-link <?= is_active('/tienda') ? 'nav-link-active' : '' ?>">Tienda virtual</a>
        </nav>

        <div class="hidden items-center gap-2.5 lg:flex">
            <button type="button" data-theme-toggle aria-pressed="false" aria-label="Cambiar aspecto" class="inline-flex h-10 items-center gap-2 rounded-full border border-black/20 bg-white px-3.5 text-xs font-semibold text-black transition hover:border-crimson hover:text-crimson dark:border-crimson/65 dark:bg-crimson/45 dark:text-white dark:hover:bg-crimson">
                <span data-theme-dark class="inline-flex items-center gap-1.5"><?= icon('moon', 'h-4 w-4') ?><span>Negro</span></span>
                <span data-theme-light class="hidden inline-flex items-center gap-1.5"><?= icon('sun', 'h-4 w-4') ?><span>Blanco</span></span>
            </button>
            <button type="button" data-cart-open class="relative inline-flex h-10 items-center gap-2 rounded-full border border-crimson/45 bg-crimson/10 px-4 text-xs font-semibold text-crimson transition hover:bg-crimson hover:text-white dark:border-crimson/65 dark:bg-crimson/45 dark:text-white dark:hover:bg-crimson">
                <?= icon('bag', 'h-4 w-4') ?>
                <span>Mi carrito</span>
                <span data-cart-count class="hidden -mr-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-crimson px-1.5 text-[11px] font-bold text-white dark:bg-white dark:text-black">0</span>
            </button>
            <a href="<?= e(whatsapp_link(setting('cafe_whatsapp_message'))) ?>" target="_blank" rel="noopener" class="btn-primary">
                <?= icon('calendar', 'h-4 w-4') ?>
                <span>Agendar cita</span>
            </a>
        </div>

        <div class="flex items-center gap-2 lg:hidden">
            <button type="button" data-cart-open aria-label="Mi carrito" class="relative flex h-11 w-11 items-center justify-center rounded-full border border-crimson/45 bg-crimson/10 text-crimson transition hover:bg-crimson hover:text-white dark:border-crimson/65 dark:bg-crimson/45 dark:text-white">
                <?= icon('bag', 'h-5 w-5') ?>
                <span data-cart-count class="hidden absolute -right-1 -top-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-crimson px-1 text-[10px] font-bold text-white">0</span>
            </button>
            <button type="button" data-theme-toggle aria-pressed="false" aria-label="Cambiar aspecto" class="flex h-11 w-11 items-center justify-center rounded-full border border-black/20 bg-white text-black transition hover:border-crimson hover:text-crimson dark:border-crimson/65 dark:bg-crimson/45 dark:text-white">
                <span data-theme-dark><?= icon('moon', 'h-5 w-5') ?></span>
                <span data-theme-light class="hidden"><?= icon('sun', 'h-5 w-5') ?></span>
            </button>
            <button type="button" data-menu-toggle class="flex h-11 w-11 items-center justify-center rounded-full border border-black/20 bg-white text-black dark:border-crimson/65 dark:bg-crimson/45 dark:text-white" aria-label="Abrir menú" aria-expanded="false">
                <span data-menu-open><?= icon('menu', 'h-5 w-5') ?></span>
                <span data-menu-close class="hidden"><?= icon('close', 'h-5 w-5') ?></span>
            </button>
        </div>
    </div>

    <div data-menu-panel class="hidden border-t border-black/10 bg-white dark:border-crimson/45 dark:bg-black lg:hidden">
        <nav class="container-x flex flex-col gap-1 py-4">
            <a href="<?= url('/') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/') ? 'border border-crimson/45 bg-crimson/10 text-crimson dark:border-crimson/65 dark:bg-crimson/45 dark:text-white' : 'text-black/75 dark:text-white/75' ?>">Inicio</a>
            <a href="<?= url('/cursos') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/cursos') ? 'border border-crimson/45 bg-crimson/10 text-crimson dark:border-crimson/65 dark:bg-crimson/45 dark:text-white' : 'text-black/75 dark:text-white/75' ?>">Cursos</a>
            <a href="<?= url('/tienda') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/tienda') ? 'border border-crimson/45 bg-crimson/10 text-crimson dark:border-crimson/65 dark:bg-crimson/45 dark:text-white' : 'text-black/75 dark:text-white/75' ?>">Tienda virtual</a>
            <a href="<?= e(whatsapp_link(setting('cafe_whatsapp_message'))) ?>" target="_blank" rel="noopener" class="btn-primary mt-2">
                <?= icon('whatsapp', 'h-4 w-4') ?><span>Agendar cita</span>
            </a>
        </nav>
    </div>
</header>
