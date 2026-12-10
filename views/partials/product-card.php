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
<article class="group card flex flex-col overflow-hidden transition hover:-translate-y-1 hover:border-crimson hover:shadow-soft">
    <a href="<?= e($detailUrl) ?>" class="relative block aspect-square w-full overflow-hidden bg-black/5">
        <?php if ($imgUrl !== ''): ?>
            <img src="<?= e($imgUrl) ?>" alt="<?= e($p['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        <?php else: ?>
            <div class="flex h-full w-full items-center justify-center text-crimson/60">
                <?= icon('bag', 'h-14 w-14') ?>
            </div>
        <?php endif; ?>

        <?php if (!$inStock): ?>
            <span class="absolute left-3 top-3 rounded-full bg-black/85 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white">
                Agotado
            </span>
        <?php endif; ?>
    </a>

    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <?php if ($category !== ''): ?>
            <p class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-black/50"><?= e($category) ?></p>
        <?php endif; ?>

        <a href="<?= e($detailUrl) ?>" class="line-clamp-2 font-display text-base font-semibold leading-snug text-black transition group-hover:text-crimson sm:text-lg">
            <?= e($p['title']) ?>
        </a>

        <div class="mt-auto flex items-center justify-between gap-2 pt-4">
            <span class="text-sm font-bold text-crimson sm:text-base"><?= e($priceLabel) ?></span>

            <button
                type="button"
                data-add-to-cart
                data-product="<?= e($cartPayload ?: '{}') ?>"
                aria-label="Agregar <?= e($p['title']) ?> al carrito"
                title="<?= $inStock ? 'Agregar al carrito' : 'Producto agotado' ?>"
                <?= $inStock ? '' : 'disabled' ?>
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full transition <?= $inStock ? 'bg-crimson text-white shadow-soft hover:bg-crimson/80 active:scale-95' : 'cursor-not-allowed bg-black/15 text-black/35' ?>"
            >
                <span data-add-icon><?= icon('plus', 'h-4 w-4') ?></span>
                <span data-added-icon class="hidden"><?= icon('check', 'h-4 w-4') ?></span>
            </button>
        </div>
    </div>
</article>
