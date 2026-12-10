<?php
/** @var array $courses */
?>
<div class="mb-6 flex items-center justify-between">
    <p class="text-sm text-ink/50">Gestiona los cursos y mentorías.</p>
    <a href="<?= url('/admin/courses/create') ?>" class="btn-primary"><?= icon('plus', 'h-4 w-4') ?> Nuevo curso</a>
</div>

<?php if (empty($courses)): ?>
    <div class="card p-10 text-center text-ink/50">No hay cursos todavía.</div>
<?php else: ?>
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($courses as $c): ?>
            <article class="card flex flex-col overflow-hidden">
                <div class="aspect-[16/10] w-full overflow-hidden bg-brand-100">
                    <?php if (!empty($c['image'])): ?>
                        <img src="<?= e(upload_path($c['image'])) ?>" alt="" class="h-full w-full object-cover">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center text-brand-300"><?= icon('academic', 'h-12 w-12') ?></div>
                    <?php endif; ?>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="font-serif text-lg font-semibold leading-snug text-brand-900"><?= e($c['title']) ?></h2>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold <?= $c['active'] ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' ?>">
                            <?= $c['active'] ? 'Activo' : 'Oculto' ?>
                        </span>
                    </div>
                    <p class="mt-1 text-sm font-semibold text-brand-700"><?= e(money((float) $c['price']) ?: 'Sin precio') ?></p>
                    <p class="mt-2 line-clamp-2 flex-1 text-sm text-ink/50"><?= e($c['description']) ?></p>
                    <div class="mt-4 flex items-center gap-2">
                        <a href="<?= url('/admin/courses/' . (int) $c['id'] . '/edit') ?>" class="inline-flex items-center gap-1.5 rounded-full bg-brand-100 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-200">
                            <?= icon('edit', 'h-3.5 w-3.5') ?> Editar
                        </a>
                        <form method="post" action="<?= url('/admin/courses/' . (int) $c['id'] . '/delete') ?>" data-confirm="¿Eliminar este curso?">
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
