<?php
/** @var array $banners */
?>
<div class="mb-6 flex items-center justify-between">
    <p class="text-sm text-ink/50">Administra el banner principal (hero) y el banner “Te invito un café”.</p>
    <a href="<?= url('/admin/banners/create') ?>" class="btn-primary"><?= icon('plus', 'h-4 w-4') ?> Nuevo banner</a>
</div>

<?php if (empty($banners)): ?>
    <div class="card p-10 text-center text-ink/50">No hay banners todavía.</div>
<?php else: ?>
    <div class="grid gap-6 lg:grid-cols-2">
        <?php foreach ($banners as $b): ?>
            <?php $preview = $b['bg_image'] ? upload_path($b['bg_image']) : null; ?>
            <article class="card overflow-hidden">
                <div class="relative h-40 w-full bg-gradient-to-br from-brand-700 to-brand-950">
                    <?php if ($preview): ?>
                        <img src="<?= e($preview) ?>" alt="" class="h-full w-full object-cover opacity-80">
                    <?php endif; ?>
                    <span class="absolute left-4 top-4 badge bg-white/90 text-brand-800">
                        <?= $b['kind'] === 'cafe' ? 'Café' : 'Hero' ?>
                    </span>
                    <span class="absolute right-4 top-4 rounded-full px-3 py-1 text-xs font-semibold <?= $b['active'] ? 'bg-emerald-500 text-white' : 'bg-gray-400 text-white' ?>">
                        <?= $b['active'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                </div>
                <div class="p-6">
                    <h2 class="font-serif text-lg font-semibold text-brand-900"><?= e($b['title'] ?: '(Sin título)') ?></h2>
                    <p class="mt-1 line-clamp-2 text-sm text-ink/55"><?= e($b['description']) ?></p>
                    <?php if ($b['video']): ?>
                        <p class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600"><?= icon('video', 'h-4 w-4') ?> Video cargado</p>
                    <?php endif; ?>
                    <div class="mt-5 flex items-center gap-2">
                        <a href="<?= url('/admin/banners/' . (int) $b['id'] . '/edit') ?>" class="btn-outline px-4 py-2 text-xs"><?= icon('edit', 'h-4 w-4') ?> Editar</a>
                        <form method="post" action="<?= url('/admin/banners/' . (int) $b['id'] . '/delete') ?>" data-confirm="¿Eliminar este banner?">
                            <?= csrf_field() ?>
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-red-200 px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                <?= icon('trash', 'h-4 w-4') ?> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
