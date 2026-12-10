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

        <div class="lg:py-4">
            <span class="badge"><?= icon('academic', 'h-4 w-4') ?> Curso / Mentoría</span>
            <h1 class="mt-5 font-display text-3xl font-semibold text-black dark:text-white sm:text-4xl"><?= e($course['title']) ?></h1>
            <?php if ($price): ?>
                <p class="mt-4 text-2xl font-semibold text-crimson"><?= e($price) ?></p>
            <?php endif; ?>

            <div class="mt-6 whitespace-pre-line text-lg leading-relaxed text-black/75 dark:text-white/75"><?= e($course['description']) ?></div>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="<?= e(whatsapp_link($waMessage)) ?>" target="_blank" rel="noopener" class="btn-primary">
                    <?= icon('whatsapp', 'h-5 w-5') ?><span>Quiero inscribirme</span>
                </a>
                <a href="<?= url('/cursos') ?>" class="btn-outline">Ver más cursos</a>
            </div>

            <div class="mt-8 grid gap-3 rounded-3xl border border-crimson/45 bg-crimson/10 p-6 text-sm text-black/85 dark:border-crimson/65 dark:bg-crimson/45 dark:text-white/90">
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-crimson dark:text-white') ?> Contenido práctico y aplicable</p>
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-crimson dark:text-white') ?> Acompañamiento cercano</p>
                <p class="flex items-center gap-3"><?= icon('check', 'h-5 w-5 text-crimson dark:text-white') ?> Inscripción asistida por WhatsApp</p>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($others)): ?>
<section class="container-x pb-8 pt-10">
    <h2 class="font-display text-2xl font-semibold text-black dark:text-white">Otros programas</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        <?php foreach ($others as $c): ?>
            <a href="<?= url('/cursos/' . (int) $c['id']) ?>" class="group card flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-soft">
                <div class="aspect-[16/10] w-full overflow-hidden bg-black/5">
                    <?php if (!empty($c['image'])): ?>
                        <img src="<?= e(upload_path($c['image'])) ?>" alt="<?= e($c['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center text-crimson/65"><?= icon('academic', 'h-12 w-12') ?></div>
                    <?php endif; ?>
                </div>
                <div class="p-5">
                    <h3 class="font-display text-lg font-semibold text-black"><?= e($c['title']) ?></h3>
                    <span class="mt-2 block text-sm font-semibold text-crimson"><?= e(money(isset($c['price']) ? (float) $c['price'] : null) ?: 'Consultar') ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
