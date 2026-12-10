<?php
/** @var array $courses */
$pageTitle = 'Cursos y mentorías — ' . config('app.name');
$pageDescription = 'Programas y mentorías para tu desarrollo personal y financiero.';
?>
<section class="relative overflow-hidden border-b border-black/10 bg-gradient-to-br from-crimson/10 via-white to-white text-black dark:border-crimson/45 dark:from-crimson/45 dark:via-black dark:to-black dark:text-white">
    <div class="pointer-events-none absolute -right-20 -top-20 h-80 w-80 rounded-full bg-crimson/15 blur-3xl dark:bg-crimson/45"></div>
    <div class="container-x relative py-16 sm:py-20">
        <span class="badge"><?= icon('academic', 'h-4 w-4') ?> Cursos y mentorías</span>
        <h1 class="mt-5 font-display text-4xl font-semibold sm:text-5xl">Aprende, crece y transforma</h1>
        <p class="mt-4 max-w-xl text-lg text-black/70 dark:text-white/75">Programas prácticos y mentorías personalizadas para avanzar con claridad hacia la vida que quieres construir.</p>
    </div>
</section>

<section class="container-x py-16">
    <?php if (empty($courses)): ?>
        <div class="card mx-auto max-w-md p-10 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-crimson/15 text-crimson"><?= icon('academic', 'h-8 w-8') ?></span>
            <h2 class="mt-5 font-display text-xl font-semibold text-black">Aún no hay cursos</h2>
            <p class="mt-2 text-sm text-black/65">Muy pronto publicaremos nuevos cursos y mentorías.</p>
        </div>
    <?php else: ?>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($courses as $c): ?>
                <a href="<?= url('/cursos/' . (int) $c['id']) ?>" class="group card flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-black/5">
                        <?php if (!empty($c['image'])): ?>
                            <img src="<?= e(upload_path($c['image'])) ?>" alt="<?= e($c['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <?php else: ?>
                            <div class="flex h-full w-full items-center justify-center text-crimson/65"><?= icon('academic', 'h-16 w-16') ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h2 class="font-display text-xl font-semibold text-black"><?= e($c['title']) ?></h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-black/70"><?= e($c['description']) ?></p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="font-semibold text-crimson"><?= e(money(isset($c['price']) ? (float) $c['price'] : null) ?: 'Consultar') ?></span>
                            <span class="text-crimson transition group-hover:translate-x-1"><?= icon('arrow-right', 'h-5 w-5') ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
