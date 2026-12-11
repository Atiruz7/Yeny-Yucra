<?php
/** @var array $course */
/** @var array $others */
$pageTitle = $course['title'] . ' — ' . config('app.name');
$pageDescription = (string) ($course['description'] ?? '');
$price = money(isset($course['price']) ? (float) $course['price'] : null);
$waMessage = 'Hola, me interesa el curso "' . $course['title'] . '". ¿Podrías darme más información?';
?>
<section class="container-x py-10">
    <nav class="flex items-center gap-2 text-sm text-black/50 dark:text-white/50">
        <a href="<?= url('/') ?>" class="hover:text-crimson">Inicio</a>
        <span>/</span>
        <a href="<?= url('/cursos') ?>" class="hover:text-crimson">Cursos</a>
        <span>/</span>
        <span class="truncate text-black/80 dark:text-white/80"><?= e($course['title']) ?></span>
    </nav>

    <div class="mt-8 grid gap-10 lg:grid-cols-[1.1fr_0.9fr]">
        <div>
            <div class="overflow-hidden rounded-4xl border border-black/10 bg-white shadow-card dark:border-crimson/45">
                <div class="aspect-[16/10] w-full">
                    <?php if (!empty($course['image'])): ?>
                        <img src="<?= e(upload_path($course['image'])) ?>" alt="<?= e($course['title']) ?>" class="h-full w-full object-cover">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center bg-black/5 text-crimson/65"><?= icon('academic', 'h-24 w-24') ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-center lg:py-4">
            <span class="badge w-fit"><?= icon('academic', 'h-3.5 w-3.5') ?> Curso / Mentoría</span>
            <h1 class="mt-5 font-display text-3xl font-extrabold leading-tight text-neutral-900 dark:text-white sm:text-4xl lg:text-5xl"><?= e($course['title']) ?></h1>
            <?php if ($price): ?>
                <p class="mt-4 font-display text-3xl font-extrabold text-crimson"><?= e($price) ?></p>
            <?php endif; ?>

            <div class="mt-6 whitespace-pre-line text-base leading-relaxed text-neutral-700 dark:text-neutral-300 sm:text-lg"><?= e($course['description']) ?></div>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="<?= e(whatsapp_link($waMessage)) ?>" target="_blank" rel="noopener" class="btn-primary">
                    <?= icon('whatsapp', 'h-5 w-5') ?><span>Quiero inscribirme</span><span data-btn-arrow><?= icon('arrow-right', 'h-4 w-4') ?></span>
                </a>
                <a href="<?= url('/cursos') ?>" class="btn-outline">Ver más cursos</a>
            </div>

            <div class="mt-8 grid gap-3 rounded-3xl border border-crimson/35 bg-crimson/5 p-6 text-sm text-neutral-800 dark:border-crimson/50 dark:bg-crimson/15 dark:text-neutral-200">
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-crimson') ?> Contenido práctico y aplicable</p>
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-crimson') ?> Acompañamiento cercano</p>
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-crimson') ?> Inscripción asistida por WhatsApp</p>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($others)): ?>
<section class="container-x pb-8 pt-10">
    <h2 class="font-display text-2xl font-semibold text-black dark:text-white">Otros programas</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        <?php foreach ($others as $c): ?>
            <a href="<?= url('/cursos/' . (int) $c['id']) ?>" class="card-course group">
                <div class="aspect-[16/10] w-full overflow-hidden bg-neutral-900">
                    <?php if (!empty($c['image'])): ?>
                        <img src="<?= e(upload_path($c['image'])) ?>" alt="<?= e($c['title']) ?>" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-900 to-black text-crimson"><?= icon('academic', 'h-12 w-12') ?></div>
                    <?php endif; ?>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <h3 class="font-display text-lg font-bold text-neutral-900 transition-colors group-hover:text-crimson dark:text-white"><?= e($c['title']) ?></h3>
                    <span class="mt-auto pt-3 block text-sm font-extrabold text-crimson"><?= e(money(isset($c['price']) ? (float) $c['price'] : null) ?: 'Consultar') ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
