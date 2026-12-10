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
<section class="relative overflow-hidden <?= $heroImage ? 'bg-brand-950' : 'bg-gradient-to-br from-brand-100 via-cream to-sand' ?>">
    <?php if ($heroImage): ?>
        <div class="absolute inset-0 bg-cover bg-center" style="<?= $heroStyle ?>"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950/85 via-brand-950/60 to-brand-950/20"></div>
    <?php else: ?>
        <div class="pointer-events-none absolute inset-0 bg-grain opacity-60"></div>
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-brand-200/60 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-80 w-80 rounded-full bg-gold/20 blur-3xl"></div>
    <?php endif; ?>

    <div class="container-x relative py-24 sm:py-28 lg:py-36">
        <div class="max-w-3xl <?= $heroImage ? 'text-white' : 'text-ink' ?>">
            <span class="badge <?= $heroImage ? 'bg-white/15 text-white' : '' ?>"><?= icon('sparkles', 'h-4 w-4') ?> <?= e(setting('site_tagline', 'Impulsa tu propósito')) ?></span>
            <h1 class="mt-6 text-balance font-serif text-4xl font-semibold leading-[1.08] sm:text-5xl lg:text-6xl">
                <?= e($hero['title'] ?? 'Despierta tu potencial y construye el futuro que mereces') ?>
            </h1>
            <?php if (!empty($hero['description'])): ?>
                <p class="mt-6 max-w-xl text-lg leading-relaxed <?= $heroImage ? 'text-white/80' : 'text-ink/70' ?>">
                    <?= e($hero['description']) ?>
                </p>
            <?php endif; ?>

            <?php
            $buttons = [];
            if (!empty($hero['button1_title']) && !empty($hero['button1_url'])) {
                $buttons[] = ['title' => $hero['button1_title'], 'url' => $hero['button1_url'], 'style' => 'btn-gold'];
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
            <h2 class="mt-5 font-serif text-3xl font-semibold leading-tight text-brand-900 sm:text-4xl">Tu futuro empieza con creer en ti</h2>
            <div class="mt-6 space-y-4 text-lg leading-relaxed text-ink/70">
                <?php $paragraphs = preg_split('/\n+/', trim($purposeText ?: 'Mi propósito no es enseñarte a tener riqueza. Es ayudarte a creer en ti y en lo que puedes construir. Sueño con ver más personas sabias, dueñas de su futuro. Empieza a creer que mereces lo mejor. Y empieza hoy.')); ?>
                <?php foreach ($paragraphs as $paragraph): ?>
                    <?php if (trim($paragraph) !== ''): ?><p><?= e(trim($paragraph)) ?></p><?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="mt-8 flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-700 font-serif text-2xl font-semibold text-white">Y</span>
                <div>
                    <p class="font-serif text-lg font-semibold text-brand-900">Yeny Yucra</p>
                    <p class="text-sm text-ink/60">Desarrollo personal · Mentorías</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -inset-4 rotate-3 rounded-4xl bg-gold/20"></div>
            <div class="relative rounded-4xl bg-brand-900 p-10 text-white shadow-card">
                <span class="text-gold"><?= icon('quotes', 'h-10 w-10') ?></span>
                <p class="mt-6 font-serif text-2xl italic leading-snug">
                    “Sueño con ver más personas sabias, dueñas de su futuro.”
                </p>
                <div class="mt-8 h-px w-16 bg-gold/60"></div>
                <p class="mt-6 text-sm leading-relaxed text-white/70">
                    Un acompañamiento cercano para que transformes la forma en que te ves, decides y construyes.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ========================= TE INVITO UN CAFÉ ========================= -->
<?php if ($cafe): ?>
<section class="bg-brand-950 py-20 text-white sm:py-24">
    <div class="container-x grid items-center gap-12 lg:grid-cols-2">
        <div class="mx-auto w-full max-w-sm">
            <div class="relative overflow-hidden rounded-4xl border border-white/10 bg-black/40 shadow-card">
                <div class="aspect-[9/16] w-full">
                    <?php if ($cafeVideoSrc): ?>
                        <video class="h-full w-full object-cover" src="<?= e($cafeVideoSrc) ?>" controls playsinline preload="metadata"></video>
                    <?php else: ?>
                        <div class="flex h-full w-full flex-col items-center justify-center gap-4 bg-gradient-to-br from-brand-800 to-brand-950 text-center">
                            <span class="flex h-20 w-20 items-center justify-center rounded-full bg-gold text-brand-950"><?= icon('video', 'h-9 w-9') ?></span>
                            <p class="px-8 text-sm text-white/70">Aquí aparecerá el video vertical que subas desde el panel administrativo.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div>
            <span class="badge bg-white/15 text-white"><?= icon('whatsapp', 'h-4 w-4') ?> Conversemos</span>
            <h2 class="mt-5 font-serif text-3xl font-semibold sm:text-4xl"><?= e($cafe['title'] ?? 'Te invito un café') ?></h2>
            <p class="mt-5 max-w-lg text-lg leading-relaxed text-white/70">
                <?= e($cafe['description'] ?? 'Si deseas conversar conmigo y recibir asesoría personalizada escríbeme al WhatsApp.') ?>
            </p>
            <a href="<?= e($cafeWhatsapp) ?>" target="_blank" rel="noopener" class="btn-gold mt-8">
                <?= icon('calendar', 'h-5 w-5') ?>
                <span><?= e($cafe['button1_title'] ?: 'Agendar Cita') ?></span>
            </a>
            <p class="mt-4 text-sm text-white/50">Respondo personalmente cada mensaje.</p>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================ BENEFICIOS ============================ -->
<section class="container-x py-20 sm:py-24">
    <div class="mx-auto max-w-2xl text-center">
        <span class="badge"><?= icon('star', 'h-4 w-4') ?> Lo que encontrarás</span>
        <h2 class="mt-5 font-serif text-3xl font-semibold text-brand-900 sm:text-4xl">Un acompañamiento integral para tu crecimiento</h2>
        <p class="mt-4 text-ink/60">Herramientas, conocimiento y productos pensados para que avances con claridad y propósito.</p>
    </div>

    <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($benefits as $b): ?>
            <article class="group card p-8 transition hover:-translate-y-1 hover:shadow-soft">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-100 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                    <?= icon($b['icon'] ?: 'sparkles', 'h-7 w-7') ?>
                </span>
                <h3 class="mt-6 font-serif text-xl font-semibold text-brand-900"><?= e($b['title']) ?></h3>
                <p class="mt-3 text-sm leading-relaxed text-ink/60"><?= e($b['text']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- ====================== CURSOS DESTACADOS ====================== -->
<?php if (!empty($courses)): ?>
<section class="bg-sand/40 py-20 sm:py-24">
    <div class="container-x">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="badge"><?= icon('academic', 'h-4 w-4') ?> Cursos y mentorías</span>
                <h2 class="mt-5 font-serif text-3xl font-semibold text-brand-900 sm:text-4xl">Aprende y transforma</h2>
            </div>
            <a href="<?= url('/cursos') ?>" class="btn-outline">Ver todos <?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <?php foreach ($courses as $c): ?>
                <a href="<?= url('/cursos/' . (int) $c['id']) ?>" class="group card flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-brand-100">
                        <?php if (!empty($c['image'])): ?>
                            <img src="<?= e(upload_path($c['image'])) ?>" alt="<?= e($c['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <?php else: ?>
                            <div class="flex h-full w-full items-center justify-center text-brand-400"><?= icon('academic', 'h-14 w-14') ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="font-serif text-xl font-semibold text-brand-900"><?= e($c['title']) ?></h3>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-ink/60"><?= e($c['description']) ?></p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="font-semibold text-brand-700"><?= e(money(isset($c['price']) ? (float) $c['price'] : null) ?: 'Consultar') ?></span>
                            <span class="text-brand-700 transition group-hover:translate-x-1"><?= icon('arrow-right', 'h-5 w-5') ?></span>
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
            <h2 class="mt-5 font-serif text-3xl font-semibold text-brand-900 sm:text-4xl">Productos para tu bienestar</h2>
        </div>
        <a href="<?= url('/tienda') ?>" class="btn-outline">Ir a la tienda <?= icon('arrow-right', 'h-4 w-4') ?></a>
    </div>

    <div class="mt-12 grid grid-cols-2 gap-6 lg:grid-cols-4">
        <?php foreach ($products as $p): ?>
            <a href="<?= url('/tienda/' . (int) $p['id']) ?>" class="group card flex flex-col overflow-hidden transition hover:-translate-y-1 hover:shadow-soft">
                <div class="aspect-square w-full overflow-hidden bg-brand-50">
                    <?php if (!empty($p['image'])): ?>
                        <img src="<?= e(upload_path($p['image'])) ?>" alt="<?= e($p['title']) ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center text-brand-300"><?= icon('bag', 'h-12 w-12') ?></div>
                    <?php endif; ?>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <h3 class="font-serif text-lg font-semibold leading-snug text-brand-900"><?= e($p['title']) ?></h3>
                    <span class="mt-auto pt-3 text-sm font-semibold text-brand-700"><?= e(money(isset($p['price']) ? (float) $p['price'] : null) ?: '') ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================== CTA FINAL ============================== -->
<section class="container-x pb-8">
    <div class="relative overflow-hidden rounded-4xl bg-gradient-to-br from-brand-700 to-brand-950 px-8 py-14 text-center text-white sm:px-16 sm:py-16">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-gold/20 blur-2xl"></div>
        <h2 class="mx-auto max-w-2xl font-serif text-3xl font-semibold sm:text-4xl">Empieza a creer que mereces lo mejor. Y empieza hoy.</h2>
        <p class="mx-auto mt-4 max-w-xl text-white/70">Conversemos sobre tu siguiente paso. Estoy aquí para acompañarte.</p>
        <a href="<?= e($cafeWhatsapp) ?>" target="_blank" rel="noopener" class="btn-gold mt-8">
            <?= icon('whatsapp', 'h-5 w-5') ?><span>Agendar cita por WhatsApp</span>
        </a>
    </div>
</section>
