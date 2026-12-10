<?php
/** @var array $stats */
/** @var array $recentProducts */
/** @var array $recentCourses */
$cards = [
    ['label' => 'Banners', 'value' => $stats['banners'], 'icon' => 'image', 'url' => '/admin/banners'],
    ['label' => 'Productos', 'value' => $stats['products'], 'icon' => 'bag', 'url' => '/admin/products'],
    ['label' => 'Cursos', 'value' => $stats['courses'], 'icon' => 'academic', 'url' => '/admin/courses'],
    ['label' => 'Beneficios', 'value' => $stats['benefits'], 'icon' => 'sparkles', 'url' => '/admin/banners'],
];
?>
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($cards as $card): ?>
        <a href="<?= url($card['url']) ?>" class="card group flex items-center gap-4 p-6 transition hover:-translate-y-0.5 hover:shadow-soft">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-100 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                <?= icon($card['icon'], 'h-7 w-7') ?>
            </span>
            <div>
                <p class="text-3xl font-semibold text-brand-900"><?= e((string) $card['value']) ?></p>
                <p class="text-sm text-ink/50"><?= e($card['label']) ?></p>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-2">
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-xl font-semibold text-brand-900">Productos recientes</h2>
            <a href="<?= url('/admin/products') ?>" class="text-sm font-medium text-brand-700 hover:underline">Ver todos</a>
        </div>
        <ul class="mt-5 divide-y divide-sand">
            <?php if (empty($recentProducts)): ?>
                <li class="py-4 text-sm text-ink/50">Sin productos todavía.</li>
            <?php endif; ?>
            <?php foreach ($recentProducts as $p): ?>
                <li class="flex items-center justify-between py-3">
                    <span class="truncate pr-4 text-sm font-medium text-ink/80"><?= e($p['title']) ?></span>
                    <span class="text-sm text-brand-700"><?= e(money((float) $p['price']) ?: '—') ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="card p-6">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-xl font-semibold text-brand-900">Cursos recientes</h2>
            <a href="<?= url('/admin/courses') ?>" class="text-sm font-medium text-brand-700 hover:underline">Ver todos</a>
        </div>
        <ul class="mt-5 divide-y divide-sand">
            <?php if (empty($recentCourses)): ?>
                <li class="py-4 text-sm text-ink/50">Sin cursos todavía.</li>
            <?php endif; ?>
            <?php foreach ($recentCourses as $c): ?>
                <li class="flex items-center justify-between py-3">
                    <span class="truncate pr-4 text-sm font-medium text-ink/80"><?= e($c['title']) ?></span>
                    <span class="text-sm text-brand-700"><?= e(money((float) $c['price']) ?: '—') ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<div class="mt-8 rounded-3xl bg-brand-950 p-8 text-white">
    <h2 class="font-serif text-xl font-semibold">Accesos rápidos</h2>
    <div class="mt-5 flex flex-wrap gap-3">
        <a href="<?= url('/admin/banners') ?>" class="btn-light"><?= icon('image', 'h-4 w-4') ?> Editar banners</a>
        <a href="<?= url('/admin/products/create') ?>" class="btn-light"><?= icon('plus', 'h-4 w-4') ?> Nuevo producto</a>
        <a href="<?= url('/admin/courses/create') ?>" class="btn-light"><?= icon('plus', 'h-4 w-4') ?> Nuevo curso</a>
        <a href="<?= url('/admin/settings') ?>" class="btn-light"><?= icon('settings', 'h-4 w-4') ?> Ajustes</a>
    </div>
</div>
