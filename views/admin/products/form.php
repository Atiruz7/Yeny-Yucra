<?php
/** @var array|null $product */
/** @var array $images */
/** @var string $action */
$isEdit = $product !== null;
?>
<form method="post" action="<?= url($action) ?>" enctype="multipart/form-data" class="max-w-3xl space-y-6">
    <?= csrf_field() ?>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Datos del producto</h2>
        <div class="mt-5 space-y-5">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="title">Título <span class="text-red-500">*</span></label>
                    <input id="title" name="title" type="text" value="<?= e((string) ($product['title'] ?? '')) ?>" required class="field">
                </div>
                <div>
                    <label class="label" for="category">Categoría (opcional)</label>
                    <input id="category" name="category" type="text" list="product-categories" value="<?= e((string) ($product['category'] ?? '')) ?>" placeholder="Ej: Bienestar, Papelería" class="field">
                    <?php if (!empty($categories)): ?>
                        <datalist id="product-categories">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= e((string) $cat) ?>">
                            <?php endforeach; ?>
                        </datalist>
                    <?php endif; ?>
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="price">Precio (opcional)</label>
                    <input id="price" name="price" type="text" inputmode="decimal" value="<?= e($product['price'] !== null && $product['price'] !== '' ? (string) $product['price'] : '') ?>" placeholder="59.90" class="field">
                </div>
                <div class="flex flex-wrap items-end gap-6 pb-3">
                    <label class="flex items-center gap-3 text-sm font-medium text-ink/70">
                        <input type="checkbox" name="in_stock" value="1" <?= !$isEdit || !empty($product['in_stock']) ? 'checked' : '' ?> class="h-4 w-4 rounded border-sand text-brand-600 focus:ring-brand-400">
                        Disponible (en stock)
                    </label>
                    <label class="flex items-center gap-3 text-sm font-medium text-ink/70">
                        <input type="checkbox" name="active" value="1" <?= !$isEdit || $product['active'] ? 'checked' : '' ?> class="h-4 w-4 rounded border-sand text-brand-600 focus:ring-brand-400">
                        Producto visible
                    </label>
                </div>
            </div>
            <div>
                <label class="label" for="description">Descripción (opcional)</label>
                <textarea id="description" name="description" rows="5" class="field"><?= e((string) ($product['description'] ?? '')) ?></textarea>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Fotografías</h2>
        <p class="mt-1 text-sm text-ink/50">Puedes subir varias imágenes. La primera será la portada.</p>

        <?php if (!empty($images)): ?>
            <div class="mt-5 grid grid-cols-3 gap-3 sm:grid-cols-4">
                <?php foreach ($images as $img): ?>
                    <div class="group relative overflow-hidden rounded-2xl border border-sand">
                        <img src="<?= e(upload_path($img['path'])) ?>" alt="" class="aspect-square h-full w-full object-cover">
                        <button
                            type="submit"
                            form="delete-product-image-<?= (int) $img['id'] ?>"
                            data-confirm="¿Eliminar esta imagen?"
                            aria-label="Eliminar imagen"
                            class="absolute right-1.5 top-1.5 flex h-7 w-7 items-center justify-center rounded-full bg-red-600 text-white shadow transition hover:bg-red-700"
                        >
                            <?= icon('trash', 'h-3.5 w-3.5') ?>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="mt-5">
            <label class="label" for="images">Agregar imágenes</label>
            <input id="images" name="images[]" type="file" accept="image/*" multiple class="field py-2.5">
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" data-loading-submit class="btn-primary"><?= icon('check', 'h-4 w-4') ?> Guardar</button>
        <a href="<?= url('/admin/products') ?>" class="btn-outline">Cancelar</a>
    </div>
</form>

<?php if (!empty($images)): ?>
    <?php foreach ($images as $img): ?>
        <form id="delete-product-image-<?= (int) $img['id'] ?>" method="post" action="<?= url('/admin/products/' . (int) $product['id'] . '/images/' . (int) $img['id'] . '/delete') ?>" class="hidden">
            <?= csrf_field() ?>
        </form>
    <?php endforeach; ?>
<?php endif; ?>
