<?php
$appName = setting('brand_name', config('app.name'));
$brandLogo = trim((string) setting('brand_logo', ''));
$isAdmin = \App\Auth::check();
$adminUrl = url($isAdmin ? '/admin' : '/admin/login');
$adminLabel = $isAdmin ? 'Ir al panel administrativo' : 'Iniciar sesión';
?>
<header class="sticky top-0 z-50 border-b border-neutral-200/80 bg-white/90 backdrop-blur-xl transition-colors duration-300 dark:border-crimson/35 dark:bg-black/90">
    <div class="container-x flex h-20 items-center justify-between gap-4">
        <a href="<?= url('/') ?>" class="group flex items-center gap-3">
            <?php if ($brandLogo !== ''): ?>
                <img src="<?= e(upload_path($brandLogo)) ?>" alt="<?= e($appName) ?>" class="h-11 w-11 rounded-full border border-crimson/40 object-cover shadow-soft transition-transform duration-300 group-hover:scale-105">
            <?php else: ?>
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-crimson font-display text-lg font-bold text-white shadow-soft transition-transform duration-300 group-hover:scale-105">Y</span>
            <?php endif; ?>
            <span class="flex flex-col leading-tight">
                <span class="font-display text-lg font-bold tracking-tight text-neutral-900 transition-colors group-hover:text-crimson dark:text-white sm:text-xl"><?= e($appName) ?></span>
                <span class="hidden text-[10px] font-bold uppercase tracking-[0.18em] text-crimson sm:block"><?= e(setting('site_tagline', '')) ?></span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Principal">
            <a href="<?= url('/') ?>" class="nav-link <?= is_active('/') ? 'nav-link-active' : '' ?>">Inicio</a>
            <a href="<?= url('/cursos') ?>" class="nav-link <?= is_active('/cursos') ? 'nav-link-active' : '' ?>">Cursos</a>
            <a href="<?= url('/tienda') ?>" class="nav-link <?= is_active('/tienda') ? 'nav-link-active' : '' ?>">Tienda virtual</a>
        </nav>

        <div class="hidden items-center gap-2.5 lg:flex">
            <button type="button" data-theme-toggle aria-pressed="false" aria-label="Cambiar aspecto" class="inline-flex h-10 items-center gap-2 rounded-full border border-neutral-300 bg-white px-3.5 text-xs font-semibold text-neutral-900 transition-all duration-300 hover:border-crimson hover:text-crimson active:scale-95 dark:border-crimson/55 dark:bg-crimson/20 dark:text-white dark:hover:bg-crimson">
                <span data-theme-dark class="inline-flex items-center gap-1.5"><?= icon('moon', 'h-4 w-4') ?><span>Oscuro</span></span>
                <span data-theme-light class="hidden inline-flex items-center gap-1.5"><?= icon('sun', 'h-4 w-4') ?><span>Claro</span></span>
            </button>
            <button type="button" data-cart-open class="relative inline-flex h-10 items-center gap-2 rounded-full border border-crimson/40 bg-crimson/10 px-4 text-xs font-semibold text-crimson transition-all duration-300 hover:bg-crimson hover:text-white active:scale-95 dark:border-crimson/60 dark:bg-crimson/25 dark:text-white dark:hover:bg-crimson">
                <?= icon('bag', 'h-4 w-4') ?>
                <span>Mi carrito</span>
                <span data-cart-count class="hidden -mr-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-crimson px-1.5 text-[11px] font-bold text-white dark:bg-white dark:text-black">0</span>
            </button>
            <a href="<?= e(whatsapp_link(setting('cafe_whatsapp_message'))) ?>" target="_blank" rel="noopener" class="btn-primary py-2.5 text-xs">
                <?= icon('calendar', 'h-4 w-4') ?>
                <span>Agendar cita</span>
            </a>
            <a
                href="<?= e($adminUrl) ?>"
                title="<?= e($adminLabel) ?>"
                aria-label="<?= e($adminLabel) ?>"
                class="flex h-9 w-9 items-center justify-center rounded-full border border-neutral-200/80 text-neutral-500 transition-colors duration-200 hover:border-crimson hover:text-crimson dark:border-white/15 dark:text-neutral-400 dark:hover:border-crimson dark:hover:text-white"
            >
                <?= icon('user', 'h-4 w-4') ?>
            </a>
        </div>

        <div class="flex items-center gap-2 lg:hidden">
            <button type="button" data-cart-open aria-label="Mi carrito" class="relative flex h-11 w-11 items-center justify-center rounded-full border border-crimson/40 bg-crimson/10 text-crimson transition hover:bg-crimson hover:text-white active:scale-95 dark:border-crimson/60 dark:bg-crimson/25 dark:text-white">
                <?= icon('bag', 'h-5 w-5') ?>
                <span data-cart-count class="hidden absolute -right-1 -top-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-crimson px-1 text-[10px] font-bold text-white">0</span>
            </button>
            <button type="button" data-theme-toggle aria-pressed="false" aria-label="Cambiar aspecto" class="flex h-11 w-11 items-center justify-center rounded-full border border-neutral-300 bg-white text-neutral-900 transition hover:border-crimson hover:text-crimson active:scale-95 dark:border-crimson/55 dark:bg-crimson/25 dark:text-white">
                <span data-theme-dark><?= icon('moon', 'h-5 w-5') ?></span>
                <span data-theme-light class="hidden"><?= icon('sun', 'h-5 w-5') ?></span>
            </button>
            <button type="button" data-menu-toggle class="flex h-11 w-11 items-center justify-center rounded-full border border-neutral-300 bg-white text-neutral-900 transition active:scale-95 dark:border-crimson/55 dark:bg-crimson/25 dark:text-white" aria-label="Abrir menú" aria-expanded="false">
                <span data-menu-open><?= icon('menu', 'h-5 w-5') ?></span>
                <span data-menu-close class="hidden"><?= icon('close', 'h-5 w-5') ?></span>
            </button>
        </div>
    </div>

    <div data-menu-panel class="hidden border-t border-neutral-200 bg-white dark:border-crimson/35 dark:bg-black lg:hidden">
        <nav class="container-x flex flex-col gap-1.5 py-4" aria-label="Menú móvil">
            <a href="<?= url('/') ?>" class="rounded-xl px-4 py-3 text-sm font-semibold <?= is_active('/') ? 'border border-crimson/40 bg-crimson/10 text-crimson dark:border-crimson/60 dark:bg-crimson/25 dark:text-white' : 'text-neutral-700 dark:text-neutral-300' ?>">Inicio</a>
            <a href="<?= url('/cursos') ?>" class="rounded-xl px-4 py-3 text-sm font-semibold <?= is_active('/cursos') ? 'border border-crimson/40 bg-crimson/10 text-crimson dark:border-crimson/60 dark:bg-crimson/25 dark:text-white' : 'text-neutral-700 dark:text-neutral-300' ?>">Cursos</a>
            <a href="<?= url('/tienda') ?>" class="rounded-xl px-4 py-3 text-sm font-semibold <?= is_active('/tienda') ? 'border border-crimson/40 bg-crimson/10 text-crimson dark:border-crimson/60 dark:bg-crimson/25 dark:text-white' : 'text-neutral-700 dark:text-neutral-300' ?>">Tienda virtual</a>
            <a href="<?= e(whatsapp_link(setting('cafe_whatsapp_message'))) ?>" target="_blank" rel="noopener" class="btn-primary mt-2">
                <?= icon('whatsapp', 'h-4 w-4') ?><span>Agendar cita</span>
            </a>
            <a href="<?= e($adminUrl) ?>" class="mt-1 inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-xs font-medium text-neutral-500 transition hover:text-crimson dark:text-neutral-400 dark:hover:text-white">
                <?= icon('user', 'h-3.5 w-3.5') ?><span><?= e($isAdmin ? 'Panel administrativo' : 'Iniciar sesión') ?></span>
            </a>
        </nav>
    </div>
</header>
