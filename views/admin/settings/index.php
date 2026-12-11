<?php
/** @var array $settings */
/** @var array $benefits */
$qr = $settings['qr_image'] ?? '';
$brandLogo = $settings['brand_logo'] ?? '';
$purposeImg = $settings['purpose_image'] ?? '';
$iconOptions = ['sparkles' => 'Destello', 'academic' => 'Académico', 'home' => 'Casa', 'bag' => 'Bolsa', 'star' => 'Estrella', 'video' => 'Video', 'check' => 'Check', 'calendar' => 'Calendario', 'book' => 'Libro'];
$sectionRows = [
    ['key' => 'hero', 'label' => '1. Home / Hero principal', 'defaultOrder' => 1],
    ['key' => 'purpose', 'label' => '2. Mi misión, mi propósito (Sticky Scroll)', 'defaultOrder' => 2],
    ['key' => 'cafe', 'label' => '3. Te invito un café (DXN + WhatsApp)', 'defaultOrder' => 3],
    ['key' => 'benefits', 'label' => '4. Áreas de oportunidad', 'defaultOrder' => 4],
    ['key' => 'courses', 'label' => '5. Cursos y mentorías', 'defaultOrder' => 5],
    ['key' => 'products', 'label' => '6. Tienda virtual destacada', 'defaultOrder' => 6],
    ['key' => 'cta', 'label' => '7. Llamada a la acción final', 'defaultOrder' => 7],
];
?>
<form method="post" action="<?= url('/admin/settings') ?>" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field() ?>

    <!-- Configuración general y marca -->
    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Configuración general y marca</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="brand_name">Nombre de marca</label>
                <input id="brand_name" name="brand_name" type="text" value="<?= e($settings['brand_name'] ?? 'Yeny Yucra') ?>" class="field">
            </div>
            <div>
                <label class="label" for="site_tagline">Frase / eslogan</label>
                <input id="site_tagline" name="site_tagline" type="text" value="<?= e($settings['site_tagline'] ?? '') ?>" class="field">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="brand_logo">Logotipo (opcional)</label>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <?php if ($brandLogo): ?>
                        <div class="flex items-center gap-3">
                            <img src="<?= e(upload_path($brandLogo)) ?>" alt="Logo actual" class="h-16 w-16 rounded-full border border-sand object-cover">
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-red-600">
                                <input type="checkbox" name="remove_brand_logo" value="1" class="h-4 w-4 rounded border-sand text-crimson">
                                Quitar logo
                            </label>
                        </div>
                    <?php endif; ?>
                    <input id="brand_logo" name="brand_logo" type="file" accept="image/*" class="field flex-1 py-2.5">
                </div>
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="footer_about">Descripción principal (Propósito / Footer)</label>
                <textarea id="footer_about" name="footer_about" rows="2" class="field"><?= e($settings['footer_about'] ?? '') ?></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="footer_extra">Información adicional del footer</label>
                <input id="footer_extra" name="footer_extra" type="text" value="<?= e($settings['footer_extra'] ?? '') ?>" placeholder="Ej: Atención personalizada · Asesoría DXN" class="field">
            </div>
        </div>
    </div>

    <!-- Sección: Mi misión, mi propósito -->
    <?php
    $rawPurposeCards = json_decode((string) ($settings['purpose_cards'] ?? ''), true);
    if (!is_array($rawPurposeCards) || empty($rawPurposeCards)) {
        $fallbackLines = preg_split('/\R+/', trim((string) ($settings['purpose_text'] ?? ''))) ?: [];
        $rawPurposeCards = [];
        foreach (array_values(array_filter(array_map('trim', $fallbackLines))) as $i => $line) {
            $rawPurposeCards[] = ['text' => $line, 'sort' => $i + 1, 'active' => 1];
        }
        if (empty($rawPurposeCards)) {
            $rawPurposeCards = [
                ['text' => 'Mi propósito no es enseñarte a tener riqueza.', 'sort' => 1, 'active' => 1],
                ['text' => 'Es ayudarte a creer en ti y en lo que puedes construir.', 'sort' => 2, 'active' => 1],
                ['text' => 'Sueño con ver más personas sabias, dueñas de su futuro.', 'sort' => 3, 'active' => 1],
                ['text' => 'Empieza a creer que mereces lo mejor.', 'sort' => 4, 'active' => 1],
                ['text' => 'Y empieza hoy.', 'sort' => 5, 'active' => 1],
            ];
        }
    }
    ?>
    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Sección “Mi misión, mi propósito” (Storytelling Sticky)</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="purpose_badge">Etiqueta superior</label>
                <input id="purpose_badge" name="purpose_badge" type="text" value="<?= e($settings['purpose_badge'] ?? 'MI MISIÓN, MI PROPÓSITO') ?>" class="field">
            </div>
            <div>
                <label class="label" for="purpose_title">Título principal</label>
                <input id="purpose_title" name="purpose_title" type="text" value="<?= e($settings['purpose_title'] ?? 'Creo en el potencial que cada persona lleva dentro.') ?>" class="field">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="purpose_subtitle">Descripción breve</label>
                <textarea id="purpose_subtitle" name="purpose_subtitle" rows="2" class="field"><?= e($settings['purpose_subtitle'] ?? 'Mi propósito es acompañarte a descubrir lo que puedes construir y ayudarte a dar el siguiente paso.') ?></textarea>
            </div>
            <div class="sm:col-span-2">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <label class="label mb-0">Tarjetas narrativas (frases, orden y visibilidad)</label>
                        <p class="mt-0.5 text-xs text-ink/40">La segunda tarjeta destaca como propósito central y la última funciona como cierre visual.</p>
                    </div>
                    <button type="button" id="add-purpose-card" class="inline-flex items-center gap-1.5 rounded-full border border-crimson/40 px-3.5 py-1.5 text-xs font-semibold text-crimson transition hover:bg-crimson hover:text-white">
                        <?= icon('plus', 'h-3.5 w-3.5') ?> Añadir tarjeta
                    </button>
                </div>
                <div id="purpose-cards-list" class="mt-3 space-y-2.5">
                    <?php foreach ($rawPurposeCards as $cIdx => $card): ?>
                        <div class="grid gap-3 rounded-2xl border border-black/10 bg-black/[0.02] p-3 sm:grid-cols-[74px_1fr_auto] sm:items-center" data-purpose-card-row>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-black/50">Orden</label>
                                <input type="number" name="purpose_cards[<?= $cIdx ?>][sort]" value="<?= e((string) ($card['sort'] ?? ($cIdx + 1))) ?>" class="field py-2 text-center text-xs">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-black/50">Frase narrativa</label>
                                <input type="text" name="purpose_cards[<?= $cIdx ?>][text]" value="<?= e((string) ($card['text'] ?? '')) ?>" class="field py-2 text-sm">
                            </div>
                            <div class="flex items-center gap-3 sm:pt-5">
                                <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-black/75">
                                    <input type="checkbox" name="purpose_cards[<?= $cIdx ?>][active]" value="1" <?= !isset($card['active']) || (int) $card['active'] === 1 ? 'checked' : '' ?> class="h-4 w-4 rounded border-sand text-crimson">
                                    Visible
                                </label>
                                <button type="button" data-remove-purpose-card aria-label="Quitar tarjeta" class="flex h-8 w-8 items-center justify-center rounded-full border border-red-200 text-red-600 transition hover:bg-red-50">
                                    <?= icon('trash', 'h-3.5 w-3.5') ?>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="purpose_image">Fotografía fija (Sticky Scroll)</label>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <?php if ($purposeImg): ?>
                        <div class="flex items-center gap-3">
                            <img src="<?= e(upload_path($purposeImg)) ?>" alt="Fotografía propósito" class="h-28 w-24 rounded-2xl border border-sand object-cover object-top">
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-red-600">
                                <input type="checkbox" name="remove_purpose_image" value="1" class="h-4 w-4 rounded border-sand text-crimson">
                                Quitar foto
                            </label>
                        </div>
                    <?php endif; ?>
                    <input id="purpose_image" name="purpose_image" type="file" accept="image/*" class="field flex-1 py-2.5">
                </div>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const list = document.getElementById('purpose-cards-list');
            const addBtn = document.getElementById('add-purpose-card');
            if (!list || !addBtn) return;

            let nextIndex = list.querySelectorAll('[data-purpose-card-row]').length + 10;

            list.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-remove-purpose-card]');
                if (!btn) return;
                const row = btn.closest('[data-purpose-card-row]');
                if (row && list.querySelectorAll('[data-purpose-card-row]').length > 1) {
                    row.remove();
                }
            });

            addBtn.addEventListener('click', () => {
                const idx = nextIndex++;
                const order = list.querySelectorAll('[data-purpose-card-row]').length + 1;
                const row = document.createElement('div');
                row.className = 'grid gap-3 rounded-2xl border border-black/10 bg-black/[0.02] p-3 sm:grid-cols-[74px_1fr_auto] sm:items-center';
                row.setAttribute('data-purpose-card-row', '');
                row.innerHTML = `
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-black/50">Orden</label>
                        <input type="number" name="purpose_cards[${idx}][sort]" value="${order}" class="field py-2 text-center text-xs">
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-black/50">Frase narrativa</label>
                        <input type="text" name="purpose_cards[${idx}][text]" value="" placeholder="Nueva frase narrativa..." class="field py-2 text-sm">
                    </div>
                    <div class="flex items-center gap-3 sm:pt-5">
                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-black/75">
                            <input type="checkbox" name="purpose_cards[${idx}][active]" value="1" checked class="h-4 w-4 rounded border-sand text-crimson">
                            Visible
                        </label>
                        <button type="button" data-remove-purpose-card aria-label="Quitar tarjeta" class="flex h-8 w-8 items-center justify-center rounded-full border border-red-200 text-red-600 transition hover:bg-red-50">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5"><path d="M4 7h16"/><path d="M9 7V5h6v2"/><path d="M6 7l1 13h10l1-13"/><path d="M10 11v5M14 11v5"/></svg>
                        </button>
                    </div>
                `;
                list.appendChild(row);
            });
        })();
    </script>

    <!-- Títulos de secciones y orden de presentación -->
    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Títulos de secciones</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="benefits_badge">Áreas de oportunidad — Etiqueta</label>
                <input id="benefits_badge" name="benefits_badge" type="text" value="<?= e($settings['benefits_badge'] ?? 'Áreas de oportunidad') ?>" class="field">
            </div>
            <div>
                <label class="label" for="benefits_title">Áreas de oportunidad — Título</label>
                <input id="benefits_title" name="benefits_title" type="text" value="<?= e($settings['benefits_title'] ?? 'Un acompañamiento integral para tu crecimiento') ?>" class="field">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="benefits_subtitle">Áreas de oportunidad — Subtítulo</label>
                <input id="benefits_subtitle" name="benefits_subtitle" type="text" value="<?= e($settings['benefits_subtitle'] ?? '') ?>" class="field">
            </div>

            <div>
                <label class="label" for="courses_badge">Cursos — Etiqueta</label>
                <input id="courses_badge" name="courses_badge" type="text" value="<?= e($settings['courses_badge'] ?? 'Cursos y mentorías') ?>" class="field">
            </div>
            <div>
                <label class="label" for="courses_title">Cursos — Título</label>
                <input id="courses_title" name="courses_title" type="text" value="<?= e($settings['courses_title'] ?? 'Aprende y transforma tu vida') ?>" class="field">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="courses_subtitle">Cursos — Subtítulo</label>
                <input id="courses_subtitle" name="courses_subtitle" type="text" value="<?= e($settings['courses_subtitle'] ?? '') ?>" class="field">
            </div>

            <div>
                <label class="label" for="products_badge">Tienda — Etiqueta</label>
                <input id="products_badge" name="products_badge" type="text" value="<?= e($settings['products_badge'] ?? 'Tienda virtual') ?>" class="field">
            </div>
            <div>
                <label class="label" for="products_title">Tienda — Título</label>
                <input id="products_title" name="products_title" type="text" value="<?= e($settings['products_title'] ?? 'Productos para tu bienestar') ?>" class="field">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="products_subtitle">Tienda — Subtítulo</label>
                <input id="products_subtitle" name="products_subtitle" type="text" value="<?= e($settings['products_subtitle'] ?? '') ?>" class="field">
            </div>

            <div>
                <label class="label" for="cta_title">CTA Final — Título</label>
                <input id="cta_title" name="cta_title" type="text" value="<?= e($settings['cta_title'] ?? 'Empieza a creer que mereces lo mejor. Y empieza hoy.') ?>" class="field">
            </div>
            <div>
                <label class="label" for="cta_button_text">CTA Final — Texto del botón</label>
                <input id="cta_button_text" name="cta_button_text" type="text" value="<?= e($settings['cta_button_text'] ?? 'Agendar cita por WhatsApp') ?>" class="field">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="cta_subtitle">CTA Final — Subtítulo</label>
                <input id="cta_subtitle" name="cta_subtitle" type="text" value="<?= e($settings['cta_subtitle'] ?? '') ?>" class="field">
            </div>
        </div>
    </div>

    <!-- Orden y visibilidad de secciones -->
    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Orden y visibilidad de secciones en Inicio</h2>
        <p class="mt-1 text-sm text-ink/50">Activa, desactiva o cambia el orden de aparición de cada bloque.</p>
        <div class="mt-5 divide-y divide-black/10">
            <?php foreach ($sectionRows as $sec): ?>
                <?php
                $activeKey = 'sec_' . $sec['key'] . '_active';
                $orderKey = 'sec_' . $sec['key'] . '_order';
                $isSecActive = ($settings[$activeKey] ?? '1') === '1';
                $secOrder = $settings[$orderKey] ?? (string) $sec['defaultOrder'];
                ?>
                <div class="flex flex-wrap items-center justify-between gap-4 py-3">
                    <label class="flex items-center gap-3 text-sm font-medium text-black">
                        <input type="checkbox" name="<?= e($activeKey) ?>" value="1" <?= $isSecActive ? 'checked' : '' ?> class="h-4 w-4 rounded border-sand text-crimson focus:ring-crimson">
                        <span><?= e($sec['label']) ?></span>
                    </label>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-black/50">Orden</span>
                        <input type="number" name="<?= e($orderKey) ?>" value="<?= e((string) $secOrder) ?>" class="field w-20 py-1.5 text-center">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Contacto y WhatsApp -->
    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Contacto y WhatsApp</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="contact_phone">Teléfono</label>
                <input id="contact_phone" name="contact_phone" type="text" value="<?= e($settings['contact_phone'] ?? '') ?>" class="field">
            </div>
            <div>
                <label class="label" for="whatsapp_number">WhatsApp (con código de país, solo dígitos)</label>
                <input id="whatsapp_number" name="whatsapp_number" type="text" value="<?= e($settings['whatsapp_number'] ?? '') ?>" placeholder="51958580806" class="field">
            </div>
            <div>
                <label class="label" for="contact_email">Correo</label>
                <input id="contact_email" name="contact_email" type="email" value="<?= e($settings['contact_email'] ?? '') ?>" class="field">
            </div>
            <div>
                <label class="label" for="contact_address">Ubicación</label>
                <input id="contact_address" name="contact_address" type="text" value="<?= e($settings['contact_address'] ?? '') ?>" class="field">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="cafe_whatsapp_message">Mensaje predefinido de WhatsApp (“Te invito un café” / Agendar cita)</label>
                <input id="cafe_whatsapp_message" name="cafe_whatsapp_message" type="text" value="<?= e($settings['cafe_whatsapp_message'] ?? '') ?>" class="field">
            </div>
        </div>
    </div>

    <!-- Redes sociales -->
    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Redes sociales</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-3">
            <div>
                <label class="label" for="tiktok_url">TikTok</label>
                <input id="tiktok_url" name="tiktok_url" type="url" value="<?= e($settings['tiktok_url'] ?? '') ?>" placeholder="https://www.tiktok.com/@usuario" class="field">
            </div>
            <div>
                <label class="label" for="facebook_url">Facebook</label>
                <input id="facebook_url" name="facebook_url" type="url" value="<?= e($settings['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/..." class="field">
            </div>
            <div>
                <label class="label" for="instagram_url">Instagram</label>
                <input id="instagram_url" name="instagram_url" type="url" value="<?= e($settings['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/..." class="field">
            </div>
        </div>
    </div>

    <!-- Código QR -->
    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Código QR de la tienda</h2>
        <p class="mt-1 text-sm text-ink/50">Se usa en el carrito de compras para que tus clientes descarguen o escaneen el QR al pagar.</p>
        <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center">
            <?php if ($qr): ?>
                <div class="flex items-center gap-3">
                    <img src="<?= e(upload_path($qr)) ?>" alt="QR actual" class="h-28 w-28 rounded-xl border border-sand bg-white object-contain p-2">
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-red-600">
                        <input type="checkbox" name="remove_qr_image" value="1" class="h-4 w-4 rounded border-sand text-crimson">
                        Quitar QR
                    </label>
                </div>
            <?php endif; ?>
            <div class="flex-1">
                <label class="label" for="qr_image"><?= $qr ? 'Reemplazar QR' : 'Subir QR' ?></label>
                <input id="qr_image" name="qr_image" type="file" accept="image/*" class="field py-2.5">
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" data-loading-submit class="btn-primary"><?= icon('check', 'h-4 w-4') ?> Guardar todos los ajustes</button>
    </div>
</form>

<!-- Áreas de oportunidad -->
<div class="mt-12">
    <h2 class="font-serif text-2xl font-semibold text-brand-900">Áreas de oportunidad (4 tarjetas visuales)</h2>
    <p class="mt-1 text-sm text-ink/50">Configura fotografía, título, descripción, enlace, orden y visibilidad de cada tarjeta.</p>

    <div class="mt-6 space-y-4">
        <?php foreach ($benefits as $b): ?>
            <form method="post" action="<?= url('/admin/benefits/' . (int) $b['id']) ?>" enctype="multipart/form-data" class="card grid gap-4 p-5 lg:grid-cols-[90px_130px_1fr_1.4fr_1fr_70px_auto] lg:items-end">
                <?= csrf_field() ?>
                <div class="flex items-center gap-3 lg:block">
                    <?php if (!empty($b['image'])): ?>
                        <img src="<?= e(upload_path($b['image'])) ?>" alt="" class="h-20 w-20 rounded-2xl border border-black/10 object-cover object-top">
                    <?php else: ?>
                        <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-black/5 text-crimson">
                            <?= icon($b['icon'] ?: 'image', 'h-7 w-7') ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div>
                    <label class="label">Ícono</label>
                    <select name="icon" class="field py-2.5">
                        <?php foreach ($iconOptions as $value => $label): ?>
                            <option value="<?= e($value) ?>" <?= $b['icon'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="label">Título</label>
                    <input name="title" type="text" value="<?= e($b['title']) ?>" class="field py-2.5">
                </div>
                <div>
                    <label class="label">Descripción</label>
                    <input name="text" type="text" value="<?= e($b['text']) ?>" class="field py-2.5">
                </div>
                <div>
                    <label class="label">Enlace y Fotografía</label>
                    <div class="space-y-2">
                        <input name="link" type="text" value="<?= e((string) ($b['link'] ?? '')) ?>" placeholder="/cursos o #cafe" class="field py-2 text-xs">
                        <input name="image" type="file" accept="image/*" class="field py-1.5 text-xs">
                    </div>
                </div>
                <div>
                    <label class="label">Orden</label>
                    <input name="sort" type="number" value="<?= e((string) $b['sort']) ?>" class="field py-2.5">
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <label class="mr-2 inline-flex items-center gap-1.5 text-xs font-semibold text-black/75">
                        <input type="checkbox" name="active" value="1" <?= !isset($b['active']) || (int) $b['active'] === 1 ? 'checked' : '' ?> class="h-4 w-4 rounded border-sand text-crimson">
                        Visible
                    </label>
                    <button type="submit" title="Guardar cambios" class="inline-flex items-center gap-1.5 rounded-full bg-brand-100 px-3.5 py-2.5 text-xs font-semibold text-brand-700 transition hover:bg-crimson hover:text-white">
                        <?= icon('check', 'h-4 w-4') ?>
                    </button>
                    <button type="submit" formaction="<?= url('/admin/benefits/' . (int) $b['id'] . '/delete') ?>" data-confirm="¿Eliminar esta área?" title="Eliminar" class="inline-flex items-center gap-1.5 rounded-full border border-red-200 px-3 py-2.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                        <?= icon('trash', 'h-4 w-4') ?>
                    </button>
                </div>
            </form>
        <?php endforeach; ?>
    </div>

    <form method="post" action="<?= url('/admin/benefits') ?>" enctype="multipart/form-data" class="card mt-5 grid gap-4 border-2 border-dashed border-brand-200 p-5 lg:grid-cols-[130px_1fr_1.3fr_1fr_70px_auto] lg:items-end">
        <?= csrf_field() ?>
        <div>
            <label class="label">Ícono</label>
            <select name="icon" class="field py-2.5">
                <?php foreach ($iconOptions as $value => $label): ?>
                    <option value="<?= e($value) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="label">Título</label>
            <input name="title" type="text" placeholder="Nueva área" class="field py-2.5">
        </div>
        <div>
            <label class="label">Descripción</label>
            <input name="text" type="text" placeholder="Descripción breve" class="field py-2.5">
        </div>
        <div>
            <label class="label">Enlace y Fotografía</label>
            <div class="space-y-2">
                <input name="link" type="text" placeholder="/cursos o /tienda" class="field py-2 text-xs">
                <input name="image" type="file" accept="image/*" class="field py-1.5 text-xs">
            </div>
        </div>
        <div>
            <label class="label">Orden</label>
            <input name="sort" type="number" value="99" class="field py-2.5">
        </div>
        <div class="flex items-center gap-3">
            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-black/75">
                <input type="checkbox" name="active" value="1" checked class="h-4 w-4 rounded border-sand text-crimson">
                Visible
            </label>
            <button type="submit" data-loading-submit class="btn-primary px-4 py-2.5 text-xs"><?= icon('plus', 'h-4 w-4') ?> Añadir</button>
        </div>
    </form>
</div>
