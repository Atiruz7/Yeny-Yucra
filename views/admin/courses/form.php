<?php
/** @var array|null $course */
/** @var string $action */
$isEdit = $course !== null;
$image = $isEdit && $course['image'] ? upload_path($course['image']) : null;
?>
<form method="post" action="<?= url($action) ?>" enctype="multipart/form-data" class="max-w-3xl space-y-6">
    <?= csrf_field() ?>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Datos del curso</h2>
        <div class="mt-5 space-y-5">
            <div>
                <label class="label" for="title">Título <span class="text-red-500">*</span></label>
                <input id="title" name="title" type="text" value="<?= e((string) ($course['title'] ?? '')) ?>" required class="field">
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="price">Precio (opcional)</label>
                    <input id="price" name="price" type="text" inputmode="decimal" value="<?= e($course['price'] !== null && $course['price'] !== '' ? (string) $course['price'] : '') ?>" placeholder="199.00" class="field">
                </div>
                <div class="flex items-end">
                    <label class="flex items-center gap-3 pb-3 text-sm font-medium text-ink/70">
                        <input type="checkbox" name="active" value="1" <?= !$isEdit || $course['active'] ? 'checked' : '' ?> class="h-4 w-4 rounded border-sand text-brand-600 focus:ring-brand-400">
                        Curso visible
                    </label>
                </div>
            </div>
            <div>
                <label class="label" for="description">Descripción</label>
                <textarea id="description" name="description" rows="6" class="field"><?= e((string) ($course['description'] ?? '')) ?></textarea>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Imagen del curso</h2>
        <?php if ($image): ?>
            <img src="<?= e($image) ?>" alt="" class="mt-4 h-40 w-full max-w-sm rounded-2xl object-cover">
        <?php endif; ?>
        <div class="mt-4">
            <label class="label" for="image"><?= $image ? 'Reemplazar imagen' : 'Subir imagen' ?></label>
            <input id="image" name="image" type="file" accept="image/*" class="field py-2.5">
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" data-loading-submit class="btn-primary"><?= icon('check', 'h-4 w-4') ?> Guardar</button>
        <a href="<?= url('/admin/courses') ?>" class="btn-outline">Cancelar</a>
    </div>
</form>
