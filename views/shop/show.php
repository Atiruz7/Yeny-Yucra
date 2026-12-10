<?php
/** @var array $product */
/** @var array $images */
/** @var array $otherProducts */

$pageTitle = $product['title'] . ' — ' . config('app.name');
$pageDescription = (string) ($product['description'] ?? '');
$price = money(isset($product['price']) ? (float) $product['price'] : null);
$waMessage = 'Hola, estoy interesado(a) en el producto "' . $product['title'] . '". ¿Podrías darme más información?';
$mainImage = $images[0]['path'] ?? null;
?>
<section class="container-x py-10">
    <nav class="flex items-center gap-2 text-sm text-white/50">
        <a href="<?= url('/') ?>" class="hover:text-crimson">Inicio</a>
        <span>/</span>
        <a href="<?= url('/tienda') ?>" class="hover:text-crimson">Tienda</a>
        <span>/</span>
        <span class="truncate text-white/80"><?= e($product['title']) ?></span>
    </nav>

    <div class="mt-8 grid gap-10 lg:grid-cols-2">
        <!-- Galería -->
        <div>
            <div class="overflow-hidden rounded-4xl border border-crimson/45 bg-white shadow-card">
                <div class="aspect-square w-full">
                    <?php if ($mainImage): ?>
                        <img id="product-main-image" src="<?= e(upload_path($mainImage)) ?>" alt="<?= e($product['title']) ?>" class="h-full w-full object-cover">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center bg-black/5 text-crimson/65"><?= icon('bag', 'h-24 w-24') ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (count($images) > 1): ?>
                <div class="mt-4 grid grid-cols-4 gap-3">
                    <?php foreach ($images as $i => $img): ?>
                        <button type="button" data-gallery-thumb data-src="<?= e(upload_path($img['path'])) ?>" class="overflow-hidden rounded-2xl border-2 <?= $i === 0 ? 'border-crimson' : 'border-transparent' ?> bg-white">
                            <img src="<?= e(upload_path($img['path'])) ?>" alt="Vista <?= $i + 1 ?>" class="aspect-square h-full w-full object-cover">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Detalle -->
        <div class="lg:py-6">
            <span class="badge"><?= icon('bag', 'h-4 w-4') ?> Tienda virtual</span>
            <h1 class="mt-5 font-display text-3xl font-semibold text-white sm:text-4xl"><?= e($product['title']) ?></h1>
            <?php if ($price): ?>
                <p class="mt-4 text-2xl font-semibold text-crimson"><?= e($price) ?></p>
            <?php endif; ?>

            <?php if (!empty($product['description'])): ?>
                <div class="prose prose-sm mt-6 max-w-none whitespace-pre-line text-lg leading-relaxed text-white/75"><?= e($product['description']) ?></div>
            <?php endif; ?>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="<?= e(whatsapp_link($waMessage)) ?>" target="_blank" rel="noopener" class="btn-primary">
                    <?= icon('whatsapp', 'h-5 w-5') ?><span>Comprar por WhatsApp</span>
                </a>
                <a href="<?= url('/tienda') ?>" class="btn-outline">Seguir comprando</a>
            </div>

            <div class="mt-8 grid gap-3 rounded-3xl border border-crimson/65 bg-crimson/45 p-6 text-sm text-white/90">
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-white') ?> Atención personalizada por WhatsApp</p>
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-white') ?> Productos seleccionados con cuidado</p>
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-white') ?> Coordinamos el envío contigo</p>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($otherProducts)): ?>
<section class="container-x pb-8 pt-10">
    <h2 class="font-display text-2xl font-semibold text-white">También te puede interesar</h2>
    <div class="mt-8 grid grid-cols-2 gap-6 lg:grid-cols-4">
        <?php foreach ($otherProducts as $p): ?>
            <a href="<?= url('/tienda/' . (int) $p['id']) ?>" class="group card flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-soft">
                <div class="aspect-square w-full overflow-hidden bg-black/5">
                    <?php if (!empty($p['image'])): ?>
                        <img src="<?= e(upload_path($p['image'])) ?>" alt="<?= e($p['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center text-crimson/65"><?= icon('bag', 'h-12 w-12') ?></div>
                    <?php endif; ?>
                </div>
                <div class="p-5">
                    <h3 class="font-display text-base font-semibold text-black"><?= e($p['title']) ?></h3>
                    <span class="mt-2 block text-sm font-semibold text-crimson"><?= e(money(isset($p['price']) ? (float) $p['price'] : null) ?: '') ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
