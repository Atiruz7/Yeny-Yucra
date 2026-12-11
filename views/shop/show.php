<?php
/** @var array $product */
/** @var array $images */
/** @var array $otherProducts */

$id = (int) $product['id'];
$category = trim((string) ($product['category'] ?? ''));
$inStock = !isset($product['in_stock']) || (int) $product['in_stock'] === 1;
$pageTitle = $product['title'] . ' — ' . config('app.name');
$pageDescription = (string) ($product['description'] ?? '');
$priceNum = isset($product['price']) && (float) $product['price'] > 0 ? (float) $product['price'] : null;
$priceLabel = money($priceNum) ?: 'Consultar';
$mainImage = $images[0]['path'] ?? null;
$mainImageUrl = $mainImage ? upload_path($mainImage) : '';
$waOutMessage = 'Hola, me interesa el producto "' . $product['title'] . '". ¿Podrías avisarme cuando vuelva a estar disponible?';

$cartPayload = json_encode([
    'id' => $id,
    'title' => (string) $product['title'],
    'price' => $priceNum,
    'image' => $mainImageUrl,
    'url' => url('/tienda/' . $id),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>

<section class="container-x py-10 <?= $inStock ? 'pb-28 md:pb-12' : '' ?>">
    <nav class="flex flex-wrap items-center gap-2 text-sm text-black/50 dark:text-white/50">
        <a href="<?= url('/tienda') ?>" class="hover:text-crimson">Tienda</a>
        <?php if ($category !== ''): ?>
            <span>›</span>
            <a href="<?= url('/tienda?categoria=' . rawurlencode($category)) ?>" class="hover:text-crimson"><?= e($category) ?></a>
        <?php endif; ?>
        <span>›</span>
        <span class="truncate text-black/80 dark:text-white/80"><?= e($product['title']) ?></span>
    </nav>

    <div class="mt-8 grid gap-10 md:grid-cols-2">
        <!-- Galería -->
        <div>
            <div class="group relative overflow-hidden rounded-3xl border border-neutral-200 bg-white shadow-card dark:border-crimson/45 dark:bg-neutral-950">
                <div class="aspect-square w-full overflow-hidden">
                    <?php if ($mainImage): ?>
                        <img id="product-main-image" src="<?= e($mainImageUrl) ?>" alt="<?= e($product['title']) ?>" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                    <?php else: ?>
                        <div class="flex h-full w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-neutral-900 via-brand-900 to-black p-8 text-center text-white">
                            <span class="text-xs font-bold uppercase tracking-[0.2em] text-crimson"><?= e($category !== '' ? $category : 'Yeny Yucra') ?></span>
                            <span class="font-display text-xl font-bold"><?= e($product['title']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (!$inStock): ?>
                    <span class="absolute left-4 top-4 rounded-full bg-black/85 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-white">
                        Agotado
                    </span>
                <?php endif; ?>
            </div>

            <?php if (count($images) > 1): ?>
                <div class="mt-4 flex snap-x snap-mandatory gap-3 overflow-x-auto pb-1">
                    <?php foreach ($images as $i => $img): ?>
                        <button
                            type="button"
                            data-gallery-thumb
                            data-src="<?= e(upload_path($img['path'])) ?>"
                            class="h-20 w-20 shrink-0 snap-start overflow-hidden rounded-2xl border-2 <?= $i === 0 ? 'border-crimson' : 'border-transparent' ?> bg-white"
                        >
                            <img src="<?= e(upload_path($img['path'])) ?>" alt="Vista <?= $i + 1 ?>" class="h-full w-full object-cover">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Detalle -->
        <div class="flex flex-col md:py-4">
            <?php if ($category !== ''): ?>
                <span class="text-xs font-semibold uppercase tracking-wider text-crimson"><?= e($category) ?></span>
            <?php else: ?>
                <span class="badge w-fit"><?= icon('bag', 'h-4 w-4') ?> Tienda virtual</span>
            <?php endif; ?>

            <h1 class="mt-3 font-display text-3xl font-semibold text-black dark:text-white sm:text-4xl">
                <?= e($product['title']) ?>
            </h1>

            <p class="mt-4 text-3xl font-bold text-crimson"><?= e($priceLabel) ?></p>

            <?php if (!empty($product['description'])): ?>
                <div class="mt-6 whitespace-pre-line text-base leading-relaxed text-black/75 dark:text-white/75 sm:text-lg">
                    <?= e($product['description']) ?>
                </div>
            <?php endif; ?>

            <?php if ($inStock): ?>
                <!-- Selector de cantidad + Agregar al carrito -->
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center" data-detail-cart>
                    <div class="inline-flex h-12 items-center justify-between rounded-full border border-black/20 bg-white px-2 text-black dark:border-white/25 dark:bg-black dark:text-white">
                        <button
                            type="button"
                            data-qty-dec
                            disabled
                            aria-label="Disminuir cantidad"
                            class="flex h-8 w-8 items-center justify-center rounded-full transition hover:bg-black/5 disabled:cursor-not-allowed disabled:opacity-35 dark:hover:bg-white/10"
                        >
                            <?= icon('minus', 'h-4 w-4') ?>
                        </button>
                        <span data-qty-value class="min-w-[2.5rem] text-center text-sm font-bold">1</span>
                        <button
                            type="button"
                            data-qty-inc
                            aria-label="Aumentar cantidad"
                            class="flex h-8 w-8 items-center justify-center rounded-full transition hover:bg-black/5 dark:hover:bg-white/10"
                        >
                            <?= icon('plus', 'h-4 w-4') ?>
                        </button>
                    </div>

                    <button
                        type="button"
                        data-detail-add
                        data-product="<?= e($cartPayload ?: '{}') ?>"
                        class="btn-primary h-12 flex-1 text-base"
                    >
                        <?= icon('bag', 'h-5 w-5') ?>
                        <span data-detail-add-label>Agregar al carrito</span>
                    </button>
                </div>

                <div class="mt-6 flex items-center gap-3 text-xs text-black/60 dark:text-white/60">
                    <?= icon('whatsapp', 'h-4 w-4 text-crimson') ?>
                    <span>Arma tu carrito y envía tu pedido completo por WhatsApp.</span>
                </div>
            <?php else: ?>
                <div class="mt-8 rounded-3xl border border-crimson/45 bg-crimson/10 p-6 text-sm text-black dark:border-crimson/65 dark:bg-crimson/45 dark:text-white">
                    <p class="font-semibold">Este producto está agotado por ahora.</p>
                    <p class="mt-1 opacity-80">Escríbenos para saber cuándo vuelve.</p>
                    <a href="<?= e(whatsapp_link($waOutMessage)) ?>" target="_blank" rel="noopener" class="btn-primary mt-4">
                        <?= icon('whatsapp', 'h-4 w-4') ?>
                        <span>Consultar por WhatsApp</span>
                    </a>
                </div>
            <?php endif; ?>

            <div class="mt-8 grid gap-3 rounded-3xl border border-black/10 bg-black/[0.03] p-6 text-sm text-black/80 dark:border-crimson/45 dark:bg-crimson/20 dark:text-white/90">
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-crimson') ?> Atención personalizada por WhatsApp</p>
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-crimson') ?> Productos seleccionados con cuidado</p>
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-crimson') ?> Coordinamos el envío contigo</p>
            </div>
        </div>
    </div>
</section>

<?php if ($inStock): ?>
    <!-- Barra fija móvil -->
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-black/10 bg-white/95 px-4 py-3 backdrop-blur-md dark:border-crimson/45 dark:bg-black/95 md:hidden">
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-black dark:text-white"><?= e($product['title']) ?></p>
                <p class="text-sm font-bold text-crimson"><?= e($priceLabel) ?></p>
            </div>
            <button
                type="button"
                data-detail-add-mobile
                data-product="<?= e($cartPayload ?: '{}') ?>"
                class="btn-primary shrink-0 px-5 py-2.5 text-xs"
            >
                <?= icon('plus', 'h-4 w-4') ?>
                <span>Agregar</span>
            </button>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($otherProducts)): ?>
<section class="container-x pb-8 pt-10">
    <h2 class="font-display text-2xl font-semibold text-black dark:text-white">También te puede interesar</h2>
    <div class="mt-8 grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-4">
        <?php foreach ($otherProducts as $p): ?>
            <?php render_partial('partials/product-card', ['product' => $p]); ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
