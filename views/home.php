<?php
/** @var array|null $hero */
/** @var array|null $cafe */
/** @var array $benefits */
/** @var array $courses */
/** @var array $products */
/** @var array $sections */
/** @var string $cafeWhatsapp */
/** @var string $purposeText */

$heroImage = !empty($hero['bg_image']) ? upload_path($hero['bg_image']) : null;
$cafeVideo = $cafe['video'] ?? null;
$cafeVideoSrc = $cafeVideo
    ? (preg_match('#^https?://#', $cafeVideo) ? $cafeVideo : upload_path($cafeVideo))
    : null;
$cafeImageSrc = !empty($cafe['bg_image']) ? upload_path($cafe['bg_image']) : null;

$purposeBadge = setting('purpose_badge', 'MI MISIÓN, MI PROPÓSITO');
$purposeTitle = setting('purpose_title', 'Creo en el potencial que cada persona lleva dentro.');
$purposeSubtitle = setting('purpose_subtitle', 'Mi propósito es acompañarte a descubrir lo que puedes construir y ayudarte a dar el siguiente paso.');
$purposeImagePath = trim((string) setting('purpose_image', ''));
$purposeImageSrc = $purposeImagePath !== '' ? upload_path($purposeImagePath) : null;

$sections = !empty($sections) ? $sections : ['hero', 'purpose', 'cafe', 'benefits', 'courses', 'products', 'cta'];
?>

<?php foreach ($sections as $sectionKey): ?>
    <?php if ($sectionKey === 'hero' && $hero): ?>
        <!-- ============================== SECCIÓN 1: HERO ============================== -->
        <section class="relative overflow-hidden bg-black text-white">
            <div class="pointer-events-none absolute inset-0 bg-grain opacity-35"></div>
            <div class="pointer-events-none absolute -left-32 top-1/4 h-[28rem] w-[28rem] rounded-full bg-brand-800/45 blur-[130px]"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-[32rem] w-[32rem] rounded-full bg-crimson/30 blur-[140px]"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-crimson/60 to-transparent"></div>

            <div class="container-x relative py-14 sm:py-20 lg:py-24">
                <div class="grid items-center gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14">
                    <div class="max-w-2xl">
                        <span data-reveal class="badge-dark">
                            <?= icon('sparkles', 'h-3.5 w-3.5 text-crimson') ?>
                            <span><?= e(setting('site_tagline', 'Desarrollo personal, mentorías y bienes raíces')) ?></span>
                        </span>

                        <h1 data-reveal data-reveal-delay="80" class="mt-6 text-balance font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white sm:text-5xl lg:text-[3.6rem]">
                            <?= e($hero['title'] ?? 'Despierta tu potencial y construye el futuro que mereces') ?>
                        </h1>

                        <?php if (!empty($hero['description'])): ?>
                            <p data-reveal data-reveal-delay="160" class="mt-6 max-w-xl text-base leading-relaxed text-neutral-300 sm:text-lg">
                                <?= e($hero['description']) ?>
                            </p>
                        <?php endif; ?>

                        <?php
                        $buttons = [];
                        if (!empty($hero['button1_title']) && !empty($hero['button1_url'])) {
                            $buttons[] = ['title' => $hero['button1_title'], 'url' => $hero['button1_url'], 'style' => 'btn-primary'];
                        }
                        if (!empty($hero['button2_title']) && !empty($hero['button2_url'])) {
                            $buttons[] = ['title' => $hero['button2_title'], 'url' => $hero['button2_url'], 'style' => 'btn-ghost-dark'];
                        }
                        ?>
                        <?php if ($buttons): ?>
                            <div data-reveal data-reveal-delay="240" class="mt-9 flex flex-wrap items-center gap-4">
                                <?php foreach ($buttons as $btn): ?>
                                    <a href="<?= e($btn['url']) ?>" class="<?= $btn['style'] ?>">
                                        <span><?= e($btn['title']) ?></span>
                                        <span data-btn-arrow><?= icon('arrow-right', 'h-4 w-4') ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($heroImage): ?>
                        <div data-reveal="scale" data-reveal-delay="140" data-parallax-wrap class="relative mx-auto w-full max-w-md lg:max-w-none">
                            <div class="pointer-events-none absolute -inset-4 rounded-[2.5rem] bg-gradient-to-tr from-crimson/35 via-brand-800/20 to-transparent blur-2xl"></div>
                            <div class="relative overflow-hidden rounded-[2rem] border border-crimson/40 bg-neutral-950 shadow-glow">
                                <div class="aspect-[4/5] w-full overflow-hidden">
                                    <img
                                        src="<?= e($heroImage) ?>"
                                        alt="<?= e(setting('brand_name', config('app.name'))) ?>"
                                        data-parallax="0.07"
                                        fetchpriority="high"
                                        decoding="async"
                                        class="h-full w-full object-cover object-top"
                                    >
                                </div>
                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

    <?php elseif ($sectionKey === 'purpose'): ?>
        <!-- ==================== SECCIÓN 2: MI MISIÓN, MI PROPÓSITO (STORYTELLING INTERACTIVO) ==================== -->
        <?php
        $storyCards = json_decode((string) setting('purpose_cards', ''), true);
        if (!is_array($storyCards) || empty($storyCards)) {
            $rawPurpose = trim($purposeText ?: "Mi propósito no es enseñarte a tener riqueza.\nEs ayudarte a creer en ti y en lo que puedes construir.\nSueño con ver más personas sabias, dueñas de su futuro.\nEmpieza a creer que mereces lo mejor.\nY empieza hoy.");
            $lines = preg_split('/\R+/', $rawPurpose) ?: [$rawPurpose];
            if (count($lines) === 1) {
                $lines = preg_split('/(?<=[.!?])\s+/', $rawPurpose) ?: [$rawPurpose];
            }
            $storyCards = [];
            foreach (array_values(array_filter(array_map('trim', $lines))) as $i => $line) {
                $storyCards[] = ['text' => $line, 'sort' => $i + 1, 'active' => 1];
            }
        }
        $storyCards = array_values(array_filter($storyCards, static fn ($c) => is_array($c) && trim((string) ($c['text'] ?? '')) !== '' && (!isset($c['active']) || (int) $c['active'] === 1)));
        usort($storyCards, static fn (array $a, array $b): int => ((int) ($a['sort'] ?? 0)) <=> ((int) ($b['sort'] ?? 0)));
        $totalCards = count($storyCards);

        // Resalta palabras clave en rojo suave dentro del título sin requerir HTML en el panel.
        $highlightedTitle = e($purposeTitle);
        if (stripos($purposeTitle, 'el potencial') !== false) {
            $highlightedTitle = preg_replace('/(el potencial)/iu', '<span class="text-crimson dark:text-brand-400">$1</span>', $highlightedTitle, 1) ?? $highlightedTitle;
        } elseif (preg_match('/^(.+\s+)(\S+\s+\S+\.?)$/u', trim($purposeTitle), $tm)) {
            $highlightedTitle = e($tm[1]) . '<span class="text-crimson dark:text-brand-400">' . e($tm[2]) . '</span>';
        }
        ?>
        <section id="proposito" data-story-section class="relative bg-white py-20 transition-colors duration-300 dark:bg-black sm:py-28">
            <div class="container-x">
                <div class="grid items-start gap-12 lg:grid-cols-[0.88fr_1.12fr] lg:gap-16">
                    <!-- Columna izquierda: fotografía con Sticky Scroll en escritorio -->
                    <div class="lg:sticky lg:top-28 lg:self-start">
                        <div data-reveal="left" data-parallax-wrap class="relative mx-auto max-w-md lg:max-w-none">
                            <div class="pointer-events-none absolute -inset-4 rounded-[2.5rem] bg-gradient-to-br from-crimson/25 via-brand-900/15 to-transparent blur-2xl"></div>

                            <div class="relative overflow-hidden rounded-[2rem] border border-neutral-200/90 bg-neutral-950 shadow-card dark:border-crimson/40">
                                <?php if ($purposeImageSrc): ?>
                                    <div class="aspect-[4/5] w-full overflow-hidden">
                                        <img
                                            src="<?= e($purposeImageSrc) ?>"
                                            alt="<?= e($purposeTitle) ?>"
                                            loading="lazy"
                                            decoding="async"
                                            data-parallax="0.05"
                                            class="h-full w-full object-cover object-top"
                                        >
                                    </div>
                                <?php else: ?>
                                    <div class="flex aspect-[4/5] w-full items-center justify-center bg-gradient-to-br from-brand-900 to-black p-10 text-center text-white">
                                        <span class="font-display text-5xl font-bold text-crimson">Y</span>
                                    </div>
                                <?php endif; ?>
                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-black/80 via-black/25 to-transparent"></div>
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-4 px-1">
                                <div class="flex items-center gap-3.5">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-crimson font-display text-base font-bold text-white shadow-soft">Y</span>
                                    <div>
                                        <p class="font-display text-sm font-bold text-neutral-900 dark:text-white sm:text-base"><?= e(setting('brand_name', 'Yeny Yucra')) ?></p>
                                        <p class="text-[11px] font-medium uppercase tracking-wider text-neutral-500 dark:text-neutral-400"><?= e(setting('site_tagline', 'Desarrollo personal · Mentorías')) ?></p>
                                    </div>
                                </div>
                                <?php if ($totalCards > 0): ?>
                                    <div class="hidden items-center gap-1.5 rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 font-display text-xs font-bold tracking-wider text-neutral-700 dark:border-white/15 dark:bg-neutral-900 dark:text-neutral-300 lg:inline-flex" aria-hidden="true">
                                        <span data-story-counter class="text-crimson">01</span>
                                        <span class="text-neutral-400">/</span>
                                        <span><?= sprintf('%02d', $totalCards) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Columna derecha: encabezado editorial + tarjetas narrativas interactivas -->
                    <div class="lg:py-2">
                        <header data-reveal class="max-w-2xl">
                            <span class="badge"><?= icon('quotes', 'h-3.5 w-3.5') ?> <?= e($purposeBadge) ?></span>
                            <h2 class="mt-5 text-balance font-display text-3xl font-extrabold leading-[1.1] tracking-tight text-neutral-900 dark:text-white sm:text-4xl lg:text-[2.95rem]">
                                <?= $highlightedTitle ?>
                            </h2>
                            <?php if (trim($purposeSubtitle) !== ''): ?>
                                <p class="mt-4 max-w-xl text-base leading-relaxed text-neutral-600 dark:text-neutral-400 sm:text-lg">
                                    <?= e($purposeSubtitle) ?>
                                </p>
                            <?php endif; ?>
                        </header>

                        <?php if ($totalCards > 0): ?>
                            <div data-story-track class="relative mt-12 sm:pl-9">
                                <!-- Línea de progreso vertical -->
                                <div class="pointer-events-none absolute bottom-8 left-2.5 top-8 hidden w-[2px] rounded-full bg-neutral-200 dark:bg-white/10 sm:block" aria-hidden="true">
                                    <div data-story-fill class="h-full w-full origin-top scale-y-0 rounded-full bg-gradient-to-b from-crimson via-brand-500 to-brand-700 transition-transform duration-300 ease-out"></div>
                                </div>

                                <div class="space-y-6 sm:space-y-8">
                                    <?php foreach ($storyCards as $idx => $card): ?>
                                        <?php
                                        $stepNum = sprintf('%02d', $idx + 1);
                                        $isFirst = $idx === 0;
                                        $isProtagonist = $idx === 1 && $totalCards >= 3;
                                        $isLast = $idx === $totalCards - 1 && $totalCards >= 2;
                                        $isVision = $idx === 2 && $totalCards >= 4 && !$isLast;

                                        if ($isLast) {
                                            $cardBoxClass = 'story-card--closing border-crimson/50 bg-gradient-to-br from-brand-800 via-[#2b080d] to-[#08080a] p-8 sm:p-12 text-white';
                                            $textClass = 'font-display text-3xl font-extrabold leading-[1.15] tracking-tight text-white sm:text-4xl lg:text-[2.6rem]';
                                        } elseif ($isProtagonist) {
                                            $cardBoxClass = 'story-card--protagonist border-crimson/35 bg-gradient-to-br from-[#1a090c] via-[#121216] to-[#0a0a0d] p-8 sm:p-11 text-white';
                                            $textClass = 'font-display text-2xl font-extrabold leading-[1.24] tracking-tight text-white sm:text-[1.85rem] lg:text-[2rem]';
                                        } elseif ($isVision) {
                                            $cardBoxClass = 'story-card--vision border-white/10 bg-[#111115] p-7 sm:p-9 lg:ml-8 text-white';
                                            $textClass = 'font-display text-xl font-bold leading-snug text-neutral-100 sm:text-2xl';
                                        } elseif ($isFirst) {
                                            $cardBoxClass = 'story-card--opening border-white/10 bg-[#0d0d10] p-7 sm:p-8 text-white';
                                            $textClass = 'font-display text-xl font-semibold leading-snug text-neutral-100 sm:text-2xl';
                                        } else {
                                            $cardBoxClass = 'story-card--inspiring border-white/10 bg-[#0e0e12] p-7 sm:p-9 lg:mr-6 text-white';
                                            $textClass = 'font-display text-xl font-bold leading-snug text-neutral-100 sm:text-2xl';
                                        }
                                        ?>
                                        <div class="relative" data-story-item>
                                            <!-- Punto indicador sobre la línea de progreso -->
                                            <span class="story-card-dot pointer-events-none absolute -left-[2.15rem] top-9 z-10 hidden h-3 w-3 rounded-full border-2 border-white bg-neutral-400 transition-all duration-300 dark:border-black sm:block" aria-hidden="true"></span>

                                            <article
                                                data-story-card
                                                data-story-index="<?= $idx ?>"
                                                data-reveal
                                                data-reveal-delay="<?= min(240, $idx * 60) ?>"
                                                class="story-card relative overflow-hidden rounded-[1.85rem] border shadow-card <?= $cardBoxClass ?> <?= $idx === 0 ? 'is-story-active' : '' ?>"
                                            >

                                            <?php if ($isProtagonist): ?>
                                                <div class="pointer-events-none absolute -right-12 -top-12 h-44 w-44 rounded-full bg-crimson/20 blur-3xl"></div>
                                                <div class="pointer-events-none absolute inset-y-6 left-0 w-1 rounded-r-full bg-gradient-to-b from-crimson via-brand-500 to-transparent"></div>
                                            <?php elseif ($isLast): ?>
                                                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-crimson/30 blur-3xl"></div>
                                                <div class="pointer-events-none absolute -bottom-16 -left-12 h-44 w-44 rounded-full bg-black/60 blur-3xl"></div>
                                            <?php endif; ?>

                                            <div class="relative z-10">
                                                <div class="flex items-center gap-3">
                                                    <span class="story-card-num inline-flex items-center rounded-full border border-white/15 bg-white/[0.06] px-2.5 py-1 font-display text-[11px] font-bold tracking-[0.18em] text-neutral-300 transition-colors duration-300">
                                                        <?= $stepNum ?>
                                                    </span>
                                                    <span class="h-px flex-1 bg-gradient-to-r from-white/15 to-transparent"></span>
                                                    <?php if ($isProtagonist): ?>
                                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand-400">Propósito central</span>
                                                    <?php elseif ($isLast): ?>
                                                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand-300">Tu momento</span>
                                                    <?php endif; ?>
                                                </div>

                                                <p class="mt-5 <?= $textClass ?>">
                                                    <?= e((string) $card['text']) ?>
                                                </p>

                                                <?php if ($isLast): ?>
                                                    <div class="mt-8 flex flex-wrap items-center gap-3.5 border-t border-white/15 pt-6">
                                                        <a href="<?= url('/cursos') ?>" class="btn-light py-3 text-xs sm:text-sm font-bold">
                                                            <span>Conocer los cursos</span>
                                                            <span data-btn-arrow><?= icon('arrow-right', 'h-4 w-4') ?></span>
                                                        </a>
                                                        <a href="<?= e($cafeWhatsapp) ?>" target="_blank" rel="noopener" class="btn-ghost-dark py-3 text-xs sm:text-sm">
                                                            <?= icon('whatsapp', 'h-4 w-4 text-crimson') ?>
                                                            <span>Conversar por WhatsApp</span>
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </article>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

    <?php elseif ($sectionKey === 'cafe' && $cafe): ?>
        <!-- ========================= SECCIÓN 3: TE INVITO UN CAFÉ ========================= -->
        <section id="cafe" class="relative overflow-hidden border-y border-crimson/30 bg-black py-20 text-white sm:py-28">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-brand-900/45 via-black to-black"></div>
            <div class="pointer-events-none absolute -left-24 bottom-0 h-80 w-80 rounded-full bg-crimson/25 blur-[120px]"></div>

            <div class="container-x relative grid items-center gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
                <div data-reveal="scale" data-parallax-wrap class="mx-auto w-full max-w-sm">
                    <div class="relative overflow-hidden rounded-[2rem] border border-crimson/50 bg-neutral-950 shadow-glow">
                        <div class="<?= $cafeVideoSrc ? 'aspect-[9/16]' : 'aspect-[4/5]' ?> w-full overflow-hidden">
                            <?php if ($cafeVideoSrc): ?>
                                <video
                                    class="h-full w-full object-cover"
                                    src="<?= e($cafeVideoSrc) ?>"
                                    <?= $cafeImageSrc ? 'poster="' . e($cafeImageSrc) . '"' : '' ?>
                                    autoplay
                                    muted
                                    loop
                                    playsinline
                                    preload="metadata"
                                ></video>
                            <?php elseif ($cafeImageSrc): ?>
                                <img
                                    src="<?= e($cafeImageSrc) ?>"
                                    alt="<?= e($cafe['title'] ?? 'Te invito un café') ?>"
                                    loading="lazy"
                                    decoding="async"
                                    data-parallax="0.06"
                                    class="h-full w-full object-cover object-top"
                                >
                            <?php else: ?>
                                <div class="flex h-full w-full flex-col items-center justify-center gap-4 bg-gradient-to-br from-brand-900 to-black p-8 text-center">
                                    <span class="flex h-20 w-20 items-center justify-center rounded-full bg-crimson text-white shadow-soft"><?= icon('video', 'h-9 w-9') ?></span>
                                    <p class="text-sm text-neutral-300">Sube tu video vertical o fotografía desde Panel Admin → Banners.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="max-w-xl">
                    <span data-reveal class="badge-dark">
                        <?= icon('whatsapp', 'h-3.5 w-3.5 text-crimson') ?>
                        <span>Conversación cercana · DXN</span>
                    </span>

                    <h2 data-reveal data-reveal-delay="80" class="mt-6 font-display text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-5xl">
                        <?= e($cafe['title'] ?? 'Te invito un café') ?>
                    </h2>

                    <p data-reveal data-reveal-delay="140" class="mt-5 text-lg leading-relaxed text-neutral-300">
                        <?= e($cafe['description'] ?? 'Si deseas conversar conmigo y recibir asesoría personalizada escríbeme al WhatsApp.') ?>
                    </p>

                    <div data-reveal data-reveal-delay="200" class="mt-6 rounded-2xl border border-white/10 bg-white/[0.04] p-5 text-sm leading-relaxed text-neutral-300">
                        Un espacio para escucharte, compartir ideas de crecimiento y orientarte personalmente mientras disfrutamos un buen café DXN.
                    </div>

                    <div data-reveal data-reveal-delay="260" class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="<?= e($cafeWhatsapp) ?>" target="_blank" rel="noopener" class="btn-primary px-7 py-4 text-base">
                            <?= icon('whatsapp', 'h-5 w-5') ?>
                            <span><?= e($cafe['button1_title'] ?: 'Agendar Cita') ?></span>
                            <span data-btn-arrow><?= icon('arrow-right', 'h-4 w-4') ?></span>
                        </a>
                    </div>

                    <p data-reveal data-reveal-delay="300" class="mt-4 text-xs font-medium uppercase tracking-wider text-neutral-400">
                        Respondo personalmente cada mensaje por WhatsApp
                    </p>
                </div>
            </div>
        </section>

    <?php elseif ($sectionKey === 'benefits' && !empty($benefits)): ?>
        <!-- ========================= SECCIÓN 4: ÁREAS DE OPORTUNIDAD ========================= -->
        <section id="oportunidades" class="bg-white py-20 transition-colors duration-300 dark:bg-black sm:py-28">
            <div class="container-x">
                <div data-reveal class="mx-auto max-w-2xl text-center">
                    <span class="badge"><?= icon('star', 'h-3.5 w-3.5') ?> <?= e(setting('benefits_badge', 'Áreas de oportunidad')) ?></span>
                    <h2 class="mt-5 text-balance font-display text-3xl font-extrabold text-neutral-900 dark:text-white sm:text-4xl lg:text-5xl">
                        <?= e(setting('benefits_title', 'Un acompañamiento integral para tu crecimiento')) ?>
                    </h2>
                    <?php if (setting('benefits_subtitle', '') !== ''): ?>
                        <p class="mt-4 text-base leading-relaxed text-neutral-600 dark:text-neutral-400 sm:text-lg">
                            <?= e(setting('benefits_subtitle')) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($benefits as $index => $b): ?>
                        <?php
                        $hasLink = !empty($b['link']);
                        $tag = $hasLink ? 'a' : 'article';
                        $linkAttr = $hasLink ? 'href="' . e((string) $b['link']) . '"' : '';
                        $bImg = !empty($b['image']) ? upload_path($b['image']) : null;
                        ?>
                        <<?= $tag ?>
                            <?= $linkAttr ?>
                            data-reveal
                            data-reveal-delay="<?= min(320, $index * 90) ?>"
                            class="group relative flex min-h-[380px] flex-col justify-end overflow-hidden rounded-[2rem] border border-neutral-200 bg-neutral-950 p-7 text-white shadow-card transition-all duration-500 ease-out hover:-translate-y-2 hover:border-crimson/70 hover:shadow-glow dark:border-white/15"
                        >
                            <?php if ($bImg): ?>
                                <img
                                    src="<?= e($bImg) ?>"
                                    alt="<?= e($b['title']) ?>"
                                    loading="lazy"
                                    decoding="async"
                                    class="absolute inset-0 h-full w-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-110"
                                >
                            <?php else: ?>
                                <div class="absolute inset-0 bg-gradient-to-br from-brand-900 via-neutral-950 to-black"></div>
                            <?php endif; ?>

                            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/70 to-black/15 transition-opacity duration-500 group-hover:from-black group-hover:via-brand-900/75 group-hover:to-black/25"></div>

                            <div class="relative z-10 flex h-full flex-col justify-between">
                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-crimson/50 bg-black/70 text-crimson backdrop-blur-md transition-all duration-300 group-hover:bg-crimson group-hover:text-white group-hover:shadow-soft">
                                    <?= icon($b['icon'] ?: 'sparkles', 'h-6 w-6') ?>
                                </span>

                                <div class="mt-auto pt-12">
                                    <h3 class="font-display text-xl font-bold leading-snug text-white">
                                        <?= e($b['title']) ?>
                                    </h3>
                                    <p class="mt-2.5 text-sm leading-relaxed text-neutral-300">
                                        <?= e($b['text']) ?>
                                    </p>
                                    <?php if ($hasLink): ?>
                                        <span class="mt-4 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-crimson transition-colors group-hover:text-white">
                                            <span>Explorar</span>
                                            <span class="transition-transform duration-300 group-hover:translate-x-1"><?= icon('arrow-right', 'h-3.5 w-3.5') ?></span>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </<?= $tag ?>>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php elseif ($sectionKey === 'courses' && !empty($courses)): ?>
        <!-- ========================= SECCIÓN 5: CURSOS Y MENTORÍAS ========================= -->
        <?php $featuredCourse = $courses[0]; ?>
        <section id="cursos" class="border-y border-neutral-200/80 bg-neutral-50 py-20 transition-colors duration-300 dark:border-crimson/35 dark:bg-neutral-950 sm:py-28">
            <div class="container-x">
                <div data-reveal class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
                    <div class="max-w-2xl">
                        <span class="badge"><?= icon('academic', 'h-3.5 w-3.5') ?> <?= e(setting('courses_badge', 'Cursos y mentorías')) ?></span>
                        <h2 class="mt-5 font-display text-3xl font-extrabold text-neutral-900 dark:text-white sm:text-4xl lg:text-5xl">
                            <?= e(setting('courses_title', 'Aprende y transforma tu vida')) ?>
                        </h2>
                        <?php if (setting('courses_subtitle', '') !== ''): ?>
                            <p class="mt-3 text-base text-neutral-600 dark:text-neutral-400 sm:text-lg">
                                <?= e(setting('courses_subtitle')) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <a href="<?= url('/cursos') ?>" class="btn-outline shrink-0">
                        <span>Ver todos los cursos</span>
                        <span data-btn-arrow><?= icon('arrow-right', 'h-4 w-4') ?></span>
                    </a>
                </div>

                <!-- Curso principal destacado -->
                <div data-reveal data-reveal-delay="80" class="mt-12">
                    <a href="<?= url('/cursos/' . (int) $featuredCourse['id']) ?>" class="group relative grid overflow-hidden rounded-[2rem] border border-neutral-200 bg-black text-white shadow-card transition-all duration-500 hover:-translate-y-1.5 hover:border-crimson/70 hover:shadow-glow dark:border-crimson/40 lg:grid-cols-[1.05fr_0.95fr]">
                        <div class="relative aspect-[16/10] w-full overflow-hidden lg:aspect-auto lg:min-h-[360px]">
                            <?php if (!empty($featuredCourse['image'])): ?>
                                <img
                                    src="<?= e(upload_path($featuredCourse['image'])) ?>"
                                    alt="<?= e($featuredCourse['title']) ?>"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                >
                            <?php else: ?>
                                <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-brand-800 via-brand-900 to-black p-10 text-center">
                                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-crimson text-white shadow-soft"><?= icon('academic', 'h-8 w-8') ?></span>
                                    <span class="mt-4 text-xs font-bold uppercase tracking-[0.2em] text-crimson">Programa principal</span>
                                </div>
                            <?php endif; ?>
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:to-black/80"></div>
                            <span class="absolute left-5 top-5 badge-dark"><?= icon('star', 'h-3.5 w-3.5 text-crimson') ?> Programa destacado</span>
                        </div>

                        <div class="flex flex-col justify-center p-8 sm:p-10 lg:p-12">
                            <h3 class="font-display text-2xl font-extrabold leading-tight text-white transition-colors group-hover:text-crimson sm:text-3xl">
                                <?= e($featuredCourse['title']) ?>
                            </h3>
                            <p class="mt-4 line-clamp-4 text-base leading-relaxed text-neutral-300">
                                <?= e($featuredCourse['description']) ?>
                            </p>
                            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6">
                                <div>
                                    <span class="block text-[11px] font-bold uppercase tracking-wider text-neutral-400">Inversión</span>
                                    <span class="font-display text-2xl font-extrabold text-crimson">
                                        <?= e(money(isset($featuredCourse['price']) ? (float) $featuredCourse['price'] : null) ?: 'Consultar') ?>
                                    </span>
                                </div>
                                <span class="btn-primary">
                                    <span>Ver programa</span>
                                    <span data-btn-arrow><?= icon('arrow-right', 'h-4 w-4') ?></span>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Carrusel horizontal continuo de cursos -->
                <div data-carousel data-carousel-speed="30" class="mt-12">
                    <div class="mb-5 flex items-center justify-between gap-4">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">
                            Explora todos los programas
                        </p>
                        <div class="flex items-center gap-2">
                            <button type="button" data-carousel-prev aria-label="Curso anterior" class="flex h-10 w-10 items-center justify-center rounded-full border border-neutral-300 bg-white text-neutral-900 transition hover:border-crimson hover:bg-crimson hover:text-white active:scale-95 dark:border-white/20 dark:bg-black dark:text-white dark:hover:border-crimson dark:hover:bg-crimson">
                                <span class="rotate-180 inline-flex"><?= icon('chevron', 'h-4 w-4') ?></span>
                            </button>
                            <button type="button" data-carousel-next aria-label="Siguiente curso" class="flex h-10 w-10 items-center justify-center rounded-full border border-neutral-300 bg-white text-neutral-900 transition hover:border-crimson hover:bg-crimson hover:text-white active:scale-95 dark:border-white/20 dark:bg-black dark:text-white dark:hover:border-crimson dark:hover:bg-crimson">
                                <?= icon('chevron', 'h-4 w-4') ?>
                            </button>
                        </div>
                    </div>

                    <div data-carousel-viewport class="marquee-viewport touch-pan-y select-none py-2">
                        <div data-carousel-track class="marquee-track">
                            <?php foreach ($courses as $c): ?>
                                <div class="w-[290px] shrink-0 sm:w-[340px]">
                                    <a href="<?= url('/cursos/' . (int) $c['id']) ?>" class="card-course group h-full">
                                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-neutral-900">
                                            <?php if (!empty($c['image'])): ?>
                                                <img src="<?= e(upload_path($c['image'])) ?>" alt="<?= e($c['title']) ?>" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                                            <?php else: ?>
                                                <div class="flex h-full w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-brand-900 to-black p-6 text-center text-white">
                                                    <span class="text-crimson"><?= icon('academic', 'h-10 w-10') ?></span>
                                                    <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-neutral-300">Curso / Mentoría</span>
                                                </div>
                                            <?php endif; ?>
                                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent opacity-60 transition-opacity duration-500 group-hover:opacity-90"></div>
                                        </div>
                                        <div class="flex flex-1 flex-col p-6">
                                            <h3 class="font-display text-lg font-bold leading-snug text-neutral-900 transition-colors group-hover:text-crimson dark:text-white">
                                                <?= e($c['title']) ?>
                                            </h3>
                                            <p class="mt-2.5 line-clamp-3 flex-1 text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">
                                                <?= e($c['description']) ?>
                                            </p>
                                            <div class="mt-6 flex items-center justify-between gap-3 border-t border-neutral-200/80 pt-4 dark:border-white/10">
                                                <span class="font-display text-base font-extrabold text-crimson">
                                                    <?= e(money(isset($c['price']) ? (float) $c['price'] : null) ?: 'Consultar') ?>
                                                </span>
                                                <span class="card-course-cta inline-flex items-center gap-1.5 rounded-full border border-neutral-300 px-3.5 py-1.5 text-xs font-semibold text-neutral-800 transition-all duration-300 dark:border-white/20 dark:text-white">
                                                    <span>Ver curso</span>
                                                    <?= icon('arrow-right', 'h-3.5 w-3.5') ?>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <?php elseif ($sectionKey === 'products' && !empty($products)): ?>
        <!-- ========================= SECCIÓN 6: TIENDA VIRTUAL ========================= -->
        <section id="tienda" class="bg-white py-20 transition-colors duration-300 dark:bg-black sm:py-28">
            <div class="container-x">
                <div data-reveal class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
                    <div class="max-w-2xl">
                        <span class="badge"><?= icon('bag', 'h-3.5 w-3.5') ?> <?= e(setting('products_badge', 'Tienda virtual')) ?></span>
                        <h2 class="mt-5 font-display text-3xl font-extrabold text-neutral-900 dark:text-white sm:text-4xl lg:text-5xl">
                            <?= e(setting('products_title', 'Productos para tu bienestar')) ?>
                        </h2>
                        <?php if (setting('products_subtitle', '') !== ''): ?>
                            <p class="mt-3 text-base text-neutral-600 dark:text-neutral-400 sm:text-lg">
                                <?= e(setting('products_subtitle')) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <a href="<?= url('/tienda') ?>" class="btn-outline shrink-0">
                        <span>Ir a la tienda</span>
                        <span data-btn-arrow><?= icon('arrow-right', 'h-4 w-4') ?></span>
                    </a>
                </div>

                <!-- Carrusel horizontal continuo de productos con botón directo de carrito -->
                <div data-carousel data-carousel-dir="right" data-carousel-speed="26" class="mt-12">
                    <div class="mb-5 flex items-center justify-between gap-4">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">
                            Selección destacada · Agrega directo a tu carrito
                        </p>
                        <div class="flex items-center gap-2">
                            <button type="button" data-carousel-prev aria-label="Producto anterior" class="flex h-10 w-10 items-center justify-center rounded-full border border-neutral-300 bg-white text-neutral-900 transition hover:border-crimson hover:bg-crimson hover:text-white active:scale-95 dark:border-white/20 dark:bg-black dark:text-white dark:hover:border-crimson dark:hover:bg-crimson">
                                <span class="rotate-180 inline-flex"><?= icon('chevron', 'h-4 w-4') ?></span>
                            </button>
                            <button type="button" data-carousel-next aria-label="Siguiente producto" class="flex h-10 w-10 items-center justify-center rounded-full border border-neutral-300 bg-white text-neutral-900 transition hover:border-crimson hover:bg-crimson hover:text-white active:scale-95 dark:border-white/20 dark:bg-black dark:text-white dark:hover:border-crimson dark:hover:bg-crimson">
                                <?= icon('chevron', 'h-4 w-4') ?>
                            </button>
                        </div>
                    </div>

                    <div data-carousel-viewport class="marquee-viewport touch-pan-y select-none py-2">
                        <div data-carousel-track class="marquee-track">
                            <?php foreach ($products as $p): ?>
                                <div class="w-[240px] shrink-0 sm:w-[275px]">
                                    <?php render_partial('partials/product-card', ['product' => $p]); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <?php elseif ($sectionKey === 'cta'): ?>
        <!-- ============================== SECCIÓN 7: CTA FINAL ============================== -->
        <section class="container-x pb-4 pt-6">
            <div data-reveal="scale" class="relative overflow-hidden rounded-[2.25rem] border border-crimson/55 bg-gradient-to-br from-crimson via-brand-700 to-black px-8 py-14 text-center text-white shadow-glow sm:px-16 sm:py-20">
                <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/15 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-12 h-64 w-64 rounded-full bg-black/50 blur-3xl"></div>
                <h2 class="relative mx-auto max-w-2xl text-balance font-display text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
                    <?= e(setting('cta_title', 'Empieza a creer que mereces lo mejor. Y empieza hoy.')) ?>
                </h2>
                <p class="relative mx-auto mt-4 max-w-xl text-base text-white/85 sm:text-lg">
                    <?= e(setting('cta_subtitle', 'Conversemos sobre tu siguiente paso. Estoy aquí para acompañarte.')) ?>
                </p>
                <div class="relative mt-9">
                    <a href="<?= e($cafeWhatsapp) ?>" target="_blank" rel="noopener" class="btn-light px-8 py-4 text-base font-bold">
                        <?= icon('whatsapp', 'h-5 w-5 text-crimson') ?>
                        <span><?= e(setting('cta_button_text', 'Agendar cita por WhatsApp')) ?></span>
                        <span data-btn-arrow><?= icon('arrow-right', 'h-4 w-4') ?></span>
                    </a>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php endforeach; ?>
