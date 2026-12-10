<?php
/** @var array $products */
?>
<div class="mb-6 flex items-center justify-between">
    <p class="text-sm text-ink/50">Gestiona los productos de la tienda virtual.</p>
    <a href="<?= url('/admin/products/create') ?>" class="btn-primary"><?= icon('plus', 'h-4 w-4') ?> Nuevo producto</a>
</div>

<?php if (empty($products)): ?>
    <div class="card p-10 text-center text-ink/50">No hay productos todavía.</div>
<?php else: ?>
    <div class="grid grid-cols-2 gap-5 md:grid-cols-3 xl:grid-cols-4">
        <?php foreach ($products as $p): ?>
            <article class="card flex flex-col overflow-hidden">
                <div class="aspect-square w-full overflow-hidden bg-brand-50">
                    <?php if (!empty($p['image'])): ?>
                        <img src="<?= e(upload_path($p['image'])) ?>" alt="" class="h-full w-full object-cover">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center text-brand-300"><?= icon('bag', 'h-12 w-12') ?></div>
                    <?php endif; ?>
                </div>
                <div class="flex flex-1 flex-col p-4">
                    <?php if (!empty($p['category'])): ?>
                        <span class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-crimson"><?= e($p['category']) ?></span>
                    <?php endif; ?>
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="font-serif text-base font-semibold leading-snug text-brand-900"><?= e($p['title']) ?></h2>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold <?= !$p['active'] ? 'bg-gray-200 text-gray-600' : (empty($p['in_stock']) ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') ?>">
                            <?= !$p['active'] ? 'Oculto' : (empty($p['in_stock']) ? 'Agotado' : 'Activo') ?>
                        </span>
                    </div>
                    <p class="mt-1 text-sm font-semibold text-brand-700"><?= e(money((float) $p['price']) ?: 'Sin precio') ?></p>
                    <p class="mt-1 text-xs text-ink/40"><?= (int) $p['images_count'] ?> imagen(es)</p>
                    <div class="mt-4 flex items-center gap-2">
                        <a href="<?= url('/admin/products/' . (int) $p['id'] . '/edit') ?>" class="inline-flex items-center gap-1.5 rounded-full bg-brand-100 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-200">
                            <?= icon('edit', 'h-3.5 w-3.5') ?> Editar
                        </a>
                        <form method="post" action="<?= url('/admin/products/' . (int) $p['id'] . '/delete') ?>" data-confirm="¿Eliminar este producto y sus imágenes?">
                            <?= csrf_field() ?>
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                <?= icon('trash', 'h-3.5 w-3.5') ?>
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
