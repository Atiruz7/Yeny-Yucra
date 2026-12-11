<?php
/** @var array $product */
$p = $product;
$id = (int) $p['id'];
$inStock = !isset($p['in_stock']) || (int) $p['in_stock'] === 1;
$priceNum = isset($p['price']) && (float) $p['price'] > 0 ? (float) $p['price'] : null;
$priceLabel = money($priceNum) ?: 'Consultar';
$imgUrl = !empty($p['image']) ? upload_path($p['image']) : '';
$detailUrl = url('/tienda/' . $id);
$category = trim((string) ($p['category'] ?? ''));

$cartPayload = json_encode([
    'id' => $id,
    'title' => (string) $p['title'],
    'price' => $priceNum,
    'image' => $imgUrl,
    'url' => $detailUrl,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
<article class="card-course group h-full">
    <a href="<?= e($detailUrl) ?>" class="relative block aspect-square w-full overflow-hidden bg-neutral-100 dark:bg-neutral-900">
        <?php if ($imgUrl !== ''): ?>
            <img src="<?= e($imgUrl) ?>" alt="<?= e($p['title']) ?>" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
        <?php else: ?>
            <div class="flex h-full w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-neutral-900 via-brand-900 to-black p-6 text-center text-white/80">
                <span class="font-display text-xs font-bold uppercase tracking-[0.2em] text-crimson"><?= e($category !== '' ? $category : 'Yeny Yucra') ?></span>
                <span class="font-display text-sm font-semibold leading-snug text-white/90 line-clamp-2"><?= e($p['title']) ?></span>
            </div>
        <?php endif; ?>

        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

        <?php if (!$inStock): ?>
            <span class="absolute left-3 top-3 rounded-full bg-black/85 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white">
                Agotado
            </span>
        <?php endif; ?>
    </a>

    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <?php if ($category !== ''): ?>
            <p class="mb-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-crimson"><?= e($category) ?></p>
        <?php endif; ?>

        <a href="<?= e($detailUrl) ?>" class="line-clamp-2 font-display text-base font-bold leading-snug text-neutral-900 transition-colors duration-300 group-hover:text-crimson dark:text-white sm:text-lg">
            <?= e($p['title']) ?>
        </a>

        <?php if (!empty($p['description'])): ?>
            <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">
                <?= e($p['description']) ?>
            </p>
        <?php endif; ?>

        <div class="mt-auto flex items-center justify-between gap-2 pt-4">
            <span class="text-sm font-extrabold text-crimson sm:text-base"><?= e($priceLabel) ?></span>

            <button
                type="button"
                data-add-to-cart
                data-product="<?= e($cartPayload ?: '{}') ?>"
                aria-label="Agregar <?= e($p['title']) ?> al carrito"
                title="<?= $inStock ? 'Agregar al carrito' : 'Producto agotado' ?>"
                <?= $inStock ? '' : 'disabled' ?>
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full transition-all duration-300 <?= $inStock ? 'bg-crimson text-white shadow-soft hover:scale-105 hover:bg-brand-600 active:scale-95' : 'cursor-not-allowed bg-neutral-200 text-neutral-400 dark:bg-neutral-800 dark:text-neutral-600' ?>"
            >
                <span data-add-icon><?= icon('plus', 'h-4 w-4') ?></span>
                <span data-added-icon class="hidden"><?= icon('check', 'h-4 w-4') ?></span>
            </button>
        </div>
    </div>
</article>
