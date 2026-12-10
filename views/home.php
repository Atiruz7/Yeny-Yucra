<?php
/** @var array|null $hero */
/** @var array|null $cafe */
/** @var array $benefits */
/** @var array $courses */
/** @var array $products */
/** @var string $cafeWhatsapp */
/** @var string $purposeText */

$heroImage = $hero['bg_image'] ?? null;
$heroStyle = $heroImage ? "background-image:url('" . e(upload_path($heroImage)) . "')" : '';
$cafeVideo = $cafe['video'] ?? null;
$cafeVideoSrc = $cafeVideo
    ? (preg_match('#^https?://#', $cafeVideo) ? $cafeVideo : upload_path($cafeVideo))
    : null;
?>

<!-- ============================== HERO ============================== -->
<section class="relative overflow-hidden <?= $heroImage ? 'bg-black' : 'bg-white dark:bg-black' ?>">
    <?php if ($heroImage): ?>
        <div class="absolute inset-0 bg-cover bg-center" style="<?= $heroStyle ?>"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/75 to-crimson/45"></div>
    <?php else: ?>
        <div class="pointer-events-none absolute inset-0 bg-grain opacity-60"></div>
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-crimson/15 blur-3xl dark:bg-crimson/45"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-80 w-80 rounded-full bg-crimson/20 blur-3xl dark:bg-crimson/65"></div>
    <?php endif; ?>

    <div class="container-x relative py-24 sm:py-28 lg:py-36">
        <div class="max-w-3xl <?= $heroImage ? 'text-white' : 'text-black dark:text-white' ?>">
            <span class="badge <?= $heroImage ? 'border-crimson/65 bg-crimson/45 text-white' : '' ?>"><?= icon('sparkles', 'h-4 w-4') ?> <?= e(setting('site_tagline', 'Impulsa tu propósito')) ?></span>
            <h1 class="mt-6 text-balance font-display text-4xl font-semibold leading-[1.08] sm:text-5xl lg:text-6xl">
                <?= e($hero['title'] ?? 'Despierta tu potencial y construye el futuro que mereces') ?>
            </h1>
            <?php if (!empty($hero['description'])): ?>
                <p class="mt-6 max-w-xl text-lg leading-relaxed <?= $heroImage ? 'text-white/75' : 'text-black/70 dark:text-white/75' ?>">
                    <?= e($hero['description']) ?>
                </p>
            <?php endif; ?>

            <?php
            $buttons = [];
            if (!empty($hero['button1_title']) && !empty($hero['button1_url'])) {
                $buttons[] = ['title' => $hero['button1_title'], 'url' => $hero['button1_url'], 'style' => 'btn-primary'];
            }
            if (!empty($hero['button2_title']) && !empty($hero['button2_url'])) {
                $buttons[] = ['title' => $hero['button2_title'], 'url' => $hero['button2_url'], 'style' => $heroImage ? 'btn-light' : 'btn-outline'];
            }
            ?>
            <?php if ($buttons): ?>
                <div class="mt-10 flex flex-wrap gap-4">
                    <?php foreach ($buttons as $btn): ?>
                        <a href="<?= e($btn['url']) ?>" class="<?= $btn['style'] ?>">
                            <span><?= e($btn['title']) ?></span>
                            <?= icon('arrow-right', 'h-4 w-4') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ======================= MI MISIÓN, MI PROPÓSITO ======================= -->
<section class="container-x py-20 sm:py-24">
    <div class="grid items-center gap-12 lg:grid-cols-[1.1fr_0.9fr]">
        <div>
            <span class="badge"><?= icon('quotes', 'h-4 w-4') ?> Mi misión, mi propósito</span>
            <h2 class="mt-5 font-display text-3xl font-semibold leading-tight text-black dark:text-white sm:text-4xl">Tu futuro empieza con creer en ti</h2>
            <div class="mt-6 space-y-4 text-lg leading-relaxed text-black/75 dark:text-white/75">
                <?php $paragraphs = preg_split('/\n+/', trim($purposeText ?: 'Mi propósito no es enseñarte a tener riqueza. Es ayudarte a creer en ti y en lo que puedes construir. Sueño con ver más personas sabias, dueñas de su futuro. Empieza a creer que mereces lo mejor. Y empieza hoy.')); ?>
                <?php foreach ($paragraphs as $paragraph): ?>
                    <?php if (trim($paragraph) !== ''): ?><p><?= e(trim($paragraph)) ?></p><?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="mt-8 flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-crimson font-display text-2xl font-semibold text-white">Y</span>
                <div>
                    <p class="font-display text-lg font-semibold text-black dark:text-white">Yeny Yucra</p>
                    <p class="text-sm text-black/60 dark:text-white/60">Desarrollo personal · Mentorías</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -inset-4 rotate-3 rounded-4xl bg-crimson dark:bg-crimson/65"></div>
            <div class="relative rounded-4xl border border-crimson/65 bg-black p-10 text-white shadow-card backdrop-blur-sm dark:bg-crimson/45">
                <span class="text-crimson"><?= icon('quotes', 'h-10 w-10') ?></span>
                <p class="mt-6 font-display text-2xl leading-snug">
                    “Sueño con ver más personas sabias, dueñas de su futuro.”
                </p>
                <div class="mt-8 h-px w-16 bg-crimson"></div>
                <p class="mt-6 text-sm leading-relaxed text-white/80">
                    Un acompañamiento cercano para que transformes la forma en que te ves, decides y construyes.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ========================= TE INVITO UN CAFÉ ========================= -->
<?php if ($cafe): ?>
<section class="border-y border-black/10 bg-black/[0.03] py-20 text-black transition-colors duration-200 dark:border-crimson/45 dark:bg-black dark:text-white sm:py-24">
    <div class="container-x grid items-center gap-12 lg:grid-cols-2">
        <div class="mx-auto w-full max-w-sm">
            <div class="relative overflow-hidden rounded-4xl border border-black/15 bg-black shadow-card dark:border-crimson/65">
                <div class="aspect-[9/16] w-full">
                    <?php if ($cafeVideoSrc): ?>
                        <video class="h-full w-full object-cover" src="<?= e($cafeVideoSrc) ?>" autoplay muted loop playsinline preload="auto"></video>
                    <?php else: ?>
                        <div class="flex h-full w-full flex-col items-center justify-center gap-4 bg-gradient-to-br from-crimson/45 to-black text-center">
                            <span class="flex h-20 w-20 items-center justify-center rounded-full bg-crimson text-white"><?= icon('video', 'h-9 w-9') ?></span>
                            <p class="px-8 text-sm text-white/75">Aquí aparecerá el video vertical que subas desde el panel administrativo.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div>
            <span class="badge"><?= icon('whatsapp', 'h-4 w-4') ?> Conversemos</span>
            <h2 class="mt-5 font-display text-3xl font-semibold sm:text-4xl"><?= e($cafe['title'] ?? 'Te invito un café') ?></h2>
            <p class="mt-5 max-w-lg text-lg leading-relaxed text-black/75 dark:text-white/75">
                <?= e($cafe['description'] ?? 'Si deseas conversar conmigo y recibir asesoría personalizada escríbeme al WhatsApp.') ?>
            </p>
            <a href="<?= e($cafeWhatsapp) ?>" target="_blank" rel="noopener" class="btn-primary mt-8">
                <?= icon('calendar', 'h-5 w-5') ?>
                <span><?= e($cafe['button1_title'] ?: 'Agendar Cita') ?></span>
            </a>
            <p class="mt-4 text-sm text-black/55 dark:text-white/55">Respondo personalmente cada mensaje.</p>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================ BENEFICIOS ============================ -->
<section class="container-x py-20 sm:py-24">
    <div class="mx-auto max-w-2xl text-center">
        <span class="badge"><?= icon('star', 'h-4 w-4') ?> Lo que encontrarás</span>
        <h2 class="mt-5 font-display text-3xl font-semibold text-black dark:text-white sm:text-4xl">Un acompañamiento integral para tu crecimiento</h2>
        <p class="mt-4 text-black/65 dark:text-white/65">Herramientas, conocimiento y productos pensados para que avances con claridad y propósito.</p>
    </div>

    <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($benefits as $b): ?>
            <article class="group card p-8 transition hover:-translate-y-1 hover:border-crimson hover:shadow-soft">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-crimson/15 text-crimson transition group-hover:bg-crimson group-hover:text-white">
                    <?= icon($b['icon'] ?: 'sparkles', 'h-7 w-7') ?>
                </span>
                <h3 class="mt-6 font-display text-xl font-semibold text-black"><?= e($b['title']) ?></h3>
                <p class="mt-3 text-sm leading-relaxed text-black/70"><?= e($b['text']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- ====================== CURSOS DESTACADOS ====================== -->
<?php if (!empty($courses)): ?>
<section class="border-y border-black/10 bg-black/[0.03] py-20 transition-colors duration-200 dark:border-crimson/45 dark:bg-crimson/10 sm:py-24">
    <div class="container-x">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="badge"><?= icon('academic', 'h-4 w-4') ?> Cursos y mentorías</span>
                <h2 class="mt-5 font-display text-3xl font-semibold text-black dark:text-white sm:text-4xl">Aprende y transforma</h2>
            </div>
            <a href="<?= url('/cursos') ?>" class="btn-outline">Ver todos <?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <?php foreach ($courses as $c): ?>
                <a href="<?= url('/cursos/' . (int) $c['id']) ?>" class="group card flex flex-col overflow-hidden transition hover:-translate-y-1 hover:border-crimson hover:shadow-soft">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-black/5">
                        <?php if (!empty($c['image'])): ?>
                            <img src="<?= e(upload_path($c['image'])) ?>" alt="<?= e($c['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <?php else: ?>
                            <div class="flex h-full w-full items-center justify-center text-crimson/65"><?= icon('academic', 'h-14 w-14') ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="font-display text-xl font-semibold text-black"><?= e($c['title']) ?></h3>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-black/70"><?= e($c['description']) ?></p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="font-semibold text-crimson"><?= e(money(isset($c['price']) ? (float) $c['price'] : null) ?: 'Consultar') ?></span>
                            <span class="text-crimson transition group-hover:translate-x-1"><?= icon('arrow-right', 'h-5 w-5') ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================== TIENDA DESTACADA ========================== -->
<?php if (!empty($products)): ?>
<section class="container-x py-20 sm:py-24">
    <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="badge"><?= icon('bag', 'h-4 w-4') ?> Tienda virtual</span>
            <h2 class="mt-5 font-display text-3xl font-semibold text-black dark:text-white sm:text-4xl">Productos para tu bienestar</h2>
        </div>
        <a href="<?= url('/tienda') ?>" class="btn-outline">Ir a la tienda <?= icon('arrow-right', 'h-4 w-4') ?></a>
    </div>

    <div class="mt-12 grid grid-cols-2 gap-6 lg:grid-cols-4">
        <?php foreach ($products as $p): ?>
            <a href="<?= url('/tienda/' . (int) $p['id']) ?>" class="group card flex flex-col overflow-hidden transition hover:-translate-y-1 hover:border-crimson hover:shadow-soft">
                <div class="aspect-square w-full overflow-hidden bg-black/5">
                    <?php if (!empty($p['image'])): ?>
                        <img src="<?= e(upload_path($p['image'])) ?>" alt="<?= e($p['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center text-crimson/65"><?= icon('bag', 'h-12 w-12') ?></div>
                    <?php endif; ?>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <h3 class="font-display text-lg font-semibold leading-snug text-black"><?= e($p['title']) ?></h3>
                    <span class="mt-auto pt-3 text-sm font-semibold text-crimson"><?= e(money(isset($p['price']) ? (float) $p['price'] : null) ?: '') ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================== CTA FINAL ============================== -->
<section class="container-x pb-8">
    <div class="relative overflow-hidden rounded-4xl border border-crimson bg-crimson px-8 py-14 text-center text-white dark:border-crimson/65 dark:bg-gradient-to-br dark:from-crimson/65 dark:via-crimson/45 dark:to-black sm:px-16 sm:py-16">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/15 blur-2xl dark:bg-crimson/45"></div>
        <h2 class="mx-auto max-w-2xl font-display text-3xl font-semibold sm:text-4xl">Empieza a creer que mereces lo mejor. Y empieza hoy.</h2>
        <p class="mx-auto mt-4 max-w-xl text-white/85">Conversemos sobre tu siguiente paso. Estoy aquí para acompañarte.</p>
        <a href="<?= e($cafeWhatsapp) ?>" target="_blank" rel="noopener" class="btn-light mt-8">
            <?= icon('whatsapp', 'h-5 w-5') ?><span>Agendar cita por WhatsApp</span>
        </a>
    </div>
</section>
