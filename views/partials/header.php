<?php
$appName = config('app.name');
?>
<header class="sticky top-0 z-50 border-b border-crimson/45 bg-black/90 backdrop-blur-lg">
    <div class="container-x flex h-20 items-center justify-between gap-4">
        <a href="<?= url('/') ?>" class="group flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-crimson font-display text-lg font-semibold text-white shadow-soft">Y</span>
            <span class="flex flex-col leading-tight">
                <span class="font-display text-xl font-semibold tracking-wide text-white"><?= e($appName) ?></span>
                <span class="text-[11px] font-medium uppercase tracking-[0.18em] text-crimson"><?= e(setting('site_tagline', '')) ?></span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex">
            <a href="<?= url('/') ?>" class="nav-link <?= is_active('/') ? 'nav-link-active' : '' ?>">Inicio</a>
            <a href="<?= url('/cursos') ?>" class="nav-link <?= is_active('/cursos') ? 'nav-link-active' : '' ?>">Cursos</a>
            <a href="<?= url('/tienda') ?>" class="nav-link <?= is_active('/tienda') ? 'nav-link-active' : '' ?>">Tienda virtual</a>
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="<?= e(whatsapp_link(setting('cafe_whatsapp_message'))) ?>" target="_blank" rel="noopener" class="btn-primary">
                <?= icon('calendar', 'h-4 w-4') ?>
                <span>Agendar cita</span>
            </a>
        </div>

        <button type="button" data-menu-toggle class="flex h-11 w-11 items-center justify-center rounded-full border border-crimson/65 bg-crimson/45 text-white lg:hidden" aria-label="Abrir menú" aria-expanded="false">
            <span data-menu-open><?= icon('menu', 'h-5 w-5') ?></span>
            <span data-menu-close class="hidden"><?= icon('close', 'h-5 w-5') ?></span>
        </button>
    </div>

    <div data-menu-panel class="hidden border-t border-crimson/45 bg-black lg:hidden">
        <nav class="container-x flex flex-col gap-1 py-4">
            <a href="<?= url('/') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/') ? 'bg-crimson/45 text-white border border-crimson/65' : 'text-white/75' ?>">Inicio</a>
            <a href="<?= url('/cursos') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/cursos') ? 'bg-crimson/45 text-white border border-crimson/65' : 'text-white/75' ?>">Cursos</a>
            <a href="<?= url('/tienda') ?>" class="rounded-xl px-4 py-3 text-sm font-medium <?= is_active('/tienda') ? 'bg-crimson/45 text-white border border-crimson/65' : 'text-white/75' ?>">Tienda virtual</a>
            <a href="<?= e(whatsapp_link(setting('cafe_whatsapp_message'))) ?>" target="_blank" rel="noopener" class="btn-primary mt-2">
                <?= icon('whatsapp', 'h-4 w-4') ?><span>Agendar cita</span>
            </a>
        </nav>
    </div>
</header>
