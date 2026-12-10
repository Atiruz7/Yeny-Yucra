<?php
/** @var array|null $banner */
/** @var string $action */
$isEdit = $banner !== null;
$bgPreview = $isEdit && $banner['bg_image'] ? upload_path($banner['bg_image']) : null;
?>
<form method="post" action="<?= url($action) ?>" enctype="multipart/form-data" class="max-w-3xl space-y-6">
    <?= csrf_field() ?>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Contenido</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="kind">Tipo de banner</label>
                <select id="kind" name="kind" class="field">
                    <option value="hero" <?= ($banner['kind'] ?? 'hero') === 'hero' ? 'selected' : '' ?>>Hero (inicio)</option>
                    <option value="cafe" <?= ($banner['kind'] ?? '') === 'cafe' ? 'selected' : '' ?>>Te invito un café</option>
                </select>
            </div>
            <div>
                <label class="label" for="sort">Orden</label>
                <input id="sort" name="sort" type="number" value="<?= e((string) ($banner['sort'] ?? 0)) ?>" class="field">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="title">Título</label>
                <input id="title" name="title" type="text" value="<?= e((string) ($banner['title'] ?? '')) ?>" class="field">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="description">Descripción</label>
                <textarea id="description" name="description" rows="4" class="field"><?= e((string) ($banner['description'] ?? '')) ?></textarea>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Multimedia</h2>
        <p class="mt-1 text-sm text-ink/50">Imagen de fondo para el hero; video vertical para el banner del café.</p>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="bg_image">Imagen de fondo</label>
                <?php if ($bgPreview): ?>
                    <img src="<?= e($bgPreview) ?>" alt="" class="mb-3 h-28 w-full rounded-2xl object-cover">
                <?php endif; ?>
                <input id="bg_image" name="bg_image" type="file" accept="image/*" data-preview-input="#bg-preview" class="field py-2.5">
                <img id="bg-preview" alt="" class="mt-3 hidden h-28 w-full rounded-2xl object-cover">
            </div>
            <div>
                <label class="label" for="video">Video vertical</label>
                <?php if ($isEdit && $banner['video']): ?>
                    <p class="mb-3 inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-medium text-emerald-700"><?= icon('video', 'h-4 w-4') ?> Video actual: <?= e(basename($banner['video'])) ?></p>
                <?php endif; ?>
                <input id="video" name="video" type="file" accept="video/*" class="field py-2.5">
                <p class="mt-2 text-xs text-ink/40">Formatos: mp4, webm, mov.</p>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Botones</h2>
        <p class="mt-1 text-sm text-ink/50">Un botón solo se muestra si tiene título y URL.</p>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2 text-xs font-semibold uppercase tracking-wider text-ink/40">Botón 1</div>
            <div>
                <label class="label" for="button1_title">Título</label>
                <input id="button1_title" name="button1_title" type="text" value="<?= e((string) ($banner['button1_title'] ?? '')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="button1_url">URL</label>
                <input id="button1_url" name="button1_url" type="text" value="<?= e((string) ($banner['button1_url'] ?? '')) ?>" placeholder="/cursos" class="field">
            </div>
            <div class="sm:col-span-2 text-xs font-semibold uppercase tracking-wider text-ink/40">Botón 2</div>
            <div>
                <label class="label" for="button2_title">Título</label>
                <input id="button2_title" name="button2_title" type="text" value="<?= e((string) ($banner['button2_title'] ?? '')) ?>" class="field">
            </div>
            <div>
                <label class="label" for="button2_url">URL</label>
                <input id="button2_url" name="button2_url" type="text" value="<?= e((string) ($banner['button2_url'] ?? '')) ?>" placeholder="/tienda" class="field">
            </div>
        </div>
        <label class="mt-6 flex items-center gap-3 text-sm font-medium text-ink/70">
            <input type="checkbox" name="active" value="1" <?= !$isEdit || $banner['active'] ? 'checked' : '' ?> class="h-4 w-4 rounded border-sand text-brand-600 focus:ring-brand-400">
            Banner activo
        </label>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary"><?= icon('check', 'h-4 w-4') ?> Guardar</button>
        <a href="<?= url('/admin/banners') ?>" class="btn-outline">Cancelar</a>
    </div>
</form>
