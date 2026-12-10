<?php
/** @var array $products */
$pageTitle = 'Tienda virtual — ' . config('app.name');
$pageDescription = 'Productos seleccionados para tu bienestar y crecimiento.';
?>
<section class="relative overflow-hidden border-b border-crimson/45 bg-gradient-to-br from-crimson/45 via-black to-black text-white">
    <div class="pointer-events-none absolute inset-0 bg-grain opacity-50"></div>
    <div class="container-x relative py-16 sm:py-20">
        <span class="badge"><?= icon('bag', 'h-4 w-4') ?> Tienda virtual</span>
        <h1 class="mt-5 font-display text-4xl font-semibold text-white sm:text-5xl">Productos para tu bienestar</h1>
        <p class="mt-4 max-w-xl text-lg text-white/75">Una selección cuidada de productos para acompañar tu crecimiento y tu día a día.</p>
    </div>
</section>

<section class="container-x py-16">
    <?php if (empty($products)): ?>
        <div class="card mx-auto max-w-md p-10 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-crimson/15 text-crimson"><?= icon('bag', 'h-8 w-8') ?></span>
            <h2 class="mt-5 font-display text-xl font-semibold text-black">Aún no hay productos</h2>
            <p class="mt-2 text-sm text-black/65">Muy pronto agregaremos productos a la tienda.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4">
            <?php foreach ($products as $p): ?>
                <a href="<?= url('/tienda/' . (int) $p['id']) ?>" class="group card flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="aspect-square w-full overflow-hidden bg-black/5">
                        <?php if (!empty($p['image'])): ?>
                            <img src="<?= e(upload_path($p['image'])) ?>" alt="<?= e($p['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <?php else: ?>
                            <div class="flex h-full w-full items-center justify-center text-crimson/65"><?= icon('bag', 'h-14 w-14') ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="font-display text-lg font-semibold leading-snug text-black"><?= e($p['title']) ?></h2>
                        <?php if (!empty($p['description'])): ?>
                            <p class="mt-2 line-clamp-2 text-sm text-black/65"><?= e($p['description']) ?></p>
                        <?php endif; ?>
                        <div class="mt-auto flex items-center justify-between pt-4">
                            <span class="text-sm font-semibold text-crimson"><?= e(money(isset($p['price']) ? (float) $p['price'] : null) ?: '') ?></span>
                            <span class="text-crimson transition group-hover:translate-x-1"><?= icon('arrow-right', 'h-5 w-5') ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
