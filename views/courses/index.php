<?php
/** @var array $courses */
$pageTitle = 'Cursos y mentorías — ' . setting('brand_name', config('app.name'));
$pageDescription = 'Programas y mentorías para tu desarrollo personal y financiero.';
?>
<section class="relative overflow-hidden border-b border-crimson/35 bg-black text-white">
    <div class="pointer-events-none absolute inset-0 bg-grain opacity-30"></div>
    <div class="pointer-events-none absolute -right-20 -top-20 h-80 w-80 rounded-full bg-crimson/30 blur-[120px]"></div>
    <div class="container-x relative py-16 sm:py-20">
        <span data-reveal class="badge-dark"><?= icon('academic', 'h-3.5 w-3.5 text-crimson') ?> Cursos y mentorías</span>
        <h1 data-reveal data-reveal-delay="80" class="mt-5 font-display text-4xl font-extrabold tracking-tight sm:text-5xl">Aprende, crece y transforma</h1>
        <p data-reveal data-reveal-delay="140" class="mt-4 max-w-xl text-base leading-relaxed text-neutral-300 sm:text-lg">
            <?= e(setting('courses_subtitle', 'Programas prácticos y mentorías personalizadas para avanzar con claridad hacia la vida que quieres construir.')) ?>
        </p>
    </div>
</section>

<section class="container-x py-16">
    <?php if (empty($courses)): ?>
        <div class="card mx-auto max-w-md p-10 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-crimson/15 text-crimson"><?= icon('academic', 'h-8 w-8') ?></span>
            <h2 class="mt-5 font-display text-xl font-bold text-neutral-900 dark:text-white">Aún no hay cursos</h2>
            <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Muy pronto publicaremos nuevos cursos y mentorías.</p>
        </div>
    <?php else: ?>
        <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($courses as $idx => $c): ?>
                <a href="<?= url('/cursos/' . (int) $c['id']) ?>" data-reveal data-reveal-delay="<?= min(280, $idx * 70) ?>" class="card-course group">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-neutral-900">
                        <?php if (!empty($c['image'])): ?>
                            <img src="<?= e(upload_path($c['image'])) ?>" alt="<?= e($c['title']) ?>" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                        <?php else: ?>
                            <div class="flex h-full w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-brand-900 to-black p-6 text-center text-white">
                                <span class="text-crimson"><?= icon('academic', 'h-12 w-12') ?></span>
                                <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-neutral-300">Curso / Mentoría</span>
                            </div>
                        <?php endif; ?>
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h2 class="font-display text-xl font-bold leading-snug text-neutral-900 transition-colors group-hover:text-crimson dark:text-white"><?= e($c['title']) ?></h2>
                        <p class="mt-2.5 line-clamp-3 flex-1 text-sm leading-relaxed text-neutral-600 dark:text-neutral-400"><?= e($c['description']) ?></p>
                        <div class="mt-6 flex items-center justify-between border-t border-neutral-200/80 pt-4 dark:border-white/10">
                            <span class="font-display text-base font-extrabold text-crimson"><?= e(money(isset($c['price']) ? (float) $c['price'] : null) ?: 'Consultar') ?></span>
                            <span class="card-course-cta inline-flex items-center gap-1.5 rounded-full border border-neutral-300 px-3.5 py-1.5 text-xs font-semibold text-neutral-800 transition-all duration-300 dark:border-white/20 dark:text-white">
                                <span>Ver curso</span>
                                <?= icon('arrow-right', 'h-3.5 w-3.5') ?>
                            </span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
