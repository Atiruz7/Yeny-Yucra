<?php
/** @var array $settings */
/** @var array $benefits */
$qr = $settings['qr_image'] ?? '';
$iconOptions = ['sparkles' => 'Destello', 'academic' => 'Académico', 'home' => 'Casa', 'bag' => 'Bolsa', 'star' => 'Estrella', 'video' => 'Video', 'check' => 'Check', 'calendar' => 'Calendario', 'book' => 'Libro'];
?>
<form method="post" action="<?= url('/admin/settings') ?>" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field() ?>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Identidad y textos</h2>
        <div class="mt-5 space-y-5">
            <div>
                <label class="label" for="site_tagline">Frase / eslogan</label>
                <input id="site_tagline" name="site_tagline" type="text" value="<?= e($settings['site_tagline'] ?? '') ?>" class="field">
            </div>
            <div>
                <label class="label" for="purpose_text">“Mi misión, mi propósito”</label>
                <textarea id="purpose_text" name="purpose_text" rows="4" class="field"><?= e($settings['purpose_text'] ?? '') ?></textarea>
                <p class="mt-1 text-xs text-ink/40">Separa párrafos con dos espacios o saltos.</p>
            </div>
            <div>
                <label class="label" for="footer_about">Texto del footer</label>
                <textarea id="footer_about" name="footer_about" rows="3" class="field"><?= e($settings['footer_about'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="label" for="cafe_whatsapp_message">Mensaje del botón “Agendar cita”</label>
                <input id="cafe_whatsapp_message" name="cafe_whatsapp_message" type="text" value="<?= e($settings['cafe_whatsapp_message'] ?? '') ?>" class="field">
            </div>
        </div>
    </div>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Contacto</h2>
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
        </div>
    </div>

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Redes sociales</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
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

    <div class="card p-6">
        <h2 class="font-serif text-lg font-semibold text-brand-900">Código QR de pago</h2>
        <p class="mt-1 text-sm text-ink/50">Se usa en el carrito de compras para que tus clientes descarguen o escaneen el QR al pagar.</p>
        <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center">
            <?php if ($qr): ?>
                <img src="<?= e(upload_path($qr)) ?>" alt="QR actual" class="h-28 w-28 rounded-xl border border-sand bg-white object-contain p-2">
            <?php endif; ?>
            <div class="flex-1">
                <label class="label" for="qr_image"><?= $qr ? 'Reemplazar QR' : 'Subir QR' ?></label>
                <input id="qr_image" name="qr_image" type="file" accept="image/*" class="field py-2.5">
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary"><?= icon('check', 'h-4 w-4') ?> Guardar ajustes</button>
    </div>
</form>

<!-- Beneficios -->
<div class="mt-10">
    <h2 class="font-serif text-2xl font-semibold text-brand-900">Cuadros de beneficios</h2>
    <p class="mt-1 text-sm text-ink/50">Se muestran en la página de inicio.</p>

    <div class="mt-6 space-y-3">
        <?php foreach ($benefits as $b): ?>
            <form method="post" action="<?= url('/admin/benefits/' . (int) $b['id']) ?>" class="card grid gap-3 p-4 sm:grid-cols-[120px_1fr_1.5fr_80px_auto] sm:items-end">
                <?= csrf_field() ?>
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
                    <label class="label">Texto</label>
                    <input name="text" type="text" value="<?= e($b['text']) ?>" class="field py-2.5">
                </div>
                <div>
                    <label class="label">Orden</label>
                    <input name="sort" type="number" value="<?= e((string) $b['sort']) ?>" class="field py-2.5">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-brand-100 px-3 py-2.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-200">
                        <?= icon('check', 'h-4 w-4') ?>
                    </button>
                    <button type="submit" formaction="<?= url('/admin/benefits/' . (int) $b['id'] . '/delete') ?>" data-confirm="¿Eliminar este beneficio?" class="inline-flex items-center gap-1.5 rounded-full border border-red-200 px-3 py-2.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                        <?= icon('trash', 'h-4 w-4') ?>
                    </button>
                </div>
            </form>
        <?php endforeach; ?>
    </div>

    <form method="post" action="<?= url('/admin/benefits') ?>" class="card mt-4 grid gap-3 border-2 border-dashed border-brand-200 p-4 sm:grid-cols-[120px_1fr_1.5fr_80px_auto] sm:items-end">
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
            <input name="title" type="text" placeholder="Nuevo beneficio" class="field py-2.5">
        </div>
        <div>
            <label class="label">Texto</label>
            <input name="text" type="text" placeholder="Descripción breve" class="field py-2.5">
        </div>
        <div>
            <label class="label">Orden</label>
            <input name="sort" type="number" value="99" class="field py-2.5">
        </div>
        <div>
            <button type="submit" class="btn-primary px-4 py-2.5 text-xs"><?= icon('plus', 'h-4 w-4') ?> Añadir</button>
        </div>
    </form>
</div>
