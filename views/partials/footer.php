<?php
$appName = setting('brand_name', config('app.name'));
$brandLogo = trim((string) setting('brand_logo', ''));
$whatsapp = setting('whatsapp_number');
$phone = setting('contact_phone');
$email = setting('contact_email');
$address = setting('contact_address');
$tiktok = setting('tiktok_url');
$facebook = setting('facebook_url');
$instagram = setting('instagram_url');
$footerExtra = trim((string) setting('footer_extra', ''));
$qrPath = trim((string) setting('qr_image', ''));
$year = date('Y');
?>
<footer class="mt-24 border-t border-crimson/35 bg-black text-neutral-300">
    <div class="container-x grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-[1.35fr_1fr_1fr]">
        <div>
            <a href="<?= url('/') ?>" class="inline-flex items-center gap-3">
                <?php if ($brandLogo !== ''): ?>
                    <img src="<?= e(upload_path($brandLogo)) ?>" alt="<?= e($appName) ?>" class="h-12 w-12 rounded-full border border-crimson/50 object-cover shadow-soft">
                <?php else: ?>
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-crimson font-display text-xl font-bold text-white shadow-soft">Y</span>
                <?php endif; ?>
                <div>
                    <span class="block font-display text-2xl font-bold tracking-tight text-white"><?= e($appName) ?></span>
                    <span class="block text-[10px] font-bold uppercase tracking-[0.18em] text-crimson"><?= e(setting('site_tagline', '')) ?></span>
                </div>
            </a>

            <p class="mt-5 max-w-sm text-sm leading-relaxed text-neutral-400"><?= e(setting('footer_about')) ?></p>

            <?php if ($footerExtra !== ''): ?>
                <p class="mt-3 max-w-sm text-xs font-medium text-neutral-500"><?= e($footerExtra) ?></p>
            <?php endif; ?>

            <div class="mt-6 flex flex-wrap gap-3">
                <?php if ($tiktok): ?>
                    <a href="<?= e($tiktok) ?>" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition-all duration-300 hover:-translate-y-0.5 hover:border-crimson hover:bg-crimson hover:shadow-soft" aria-label="TikTok"><?= icon('tiktok', 'h-5 w-5') ?></a>
                <?php endif; ?>
                <?php if ($facebook): ?>
                    <a href="<?= e($facebook) ?>" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition-all duration-300 hover:-translate-y-0.5 hover:border-crimson hover:bg-crimson hover:shadow-soft" aria-label="Facebook"><?= icon('facebook', 'h-5 w-5') ?></a>
                <?php endif; ?>
                <?php if ($instagram): ?>
                    <a href="<?= e($instagram) ?>" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition-all duration-300 hover:-translate-y-0.5 hover:border-crimson hover:bg-crimson hover:shadow-soft" aria-label="Instagram"><?= icon('instagram', 'h-5 w-5') ?></a>
                <?php endif; ?>
                <?php if ($whatsapp): ?>
                    <a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition-all duration-300 hover:-translate-y-0.5 hover:border-crimson hover:bg-crimson hover:shadow-soft" aria-label="WhatsApp"><?= icon('whatsapp', 'h-5 w-5') ?></a>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <h4 class="font-display text-base font-bold uppercase tracking-wider text-white">Navegación</h4>
            <ul class="mt-5 space-y-3 text-sm text-neutral-400">
                <li><a href="<?= url('/') ?>" class="inline-flex items-center gap-2 transition hover:text-crimson">Inicio</a></li>
                <li><a href="<?= url('/cursos') ?>" class="inline-flex items-center gap-2 transition hover:text-crimson">Cursos y mentorías</a></li>
                <li><a href="<?= url('/tienda') ?>" class="inline-flex items-center gap-2 transition hover:text-crimson">Tienda virtual</a></li>
                <li><a href="<?= e(whatsapp_link(setting('cafe_whatsapp_message'))) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 transition hover:text-crimson">Agendar una cita</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-display text-base font-bold uppercase tracking-wider text-white">Contacto directo</h4>
            <ul class="mt-5 space-y-3.5 text-sm text-neutral-400">
                <?php if ($phone): ?>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 text-crimson"><?= icon('phone', 'h-4 w-4') ?></span>
                        <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>" class="transition hover:text-white"><?= e($phone) ?></a>
                    </li>
                <?php endif; ?>
                <?php if ($email): ?>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 text-crimson"><?= icon('mail', 'h-4 w-4') ?></span>
                        <a href="mailto:<?= e($email) ?>" class="transition hover:text-white"><?= e($email) ?></a>
                    </li>
                <?php endif; ?>
                <?php if ($address): ?>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 text-crimson"><?= icon('pin', 'h-4 w-4') ?></span>
                        <span><?= e($address) ?></span>
                    </li>
                <?php endif; ?>
            </ul>

            <?php if ($qrPath !== ''): ?>
                <div class="mt-6 inline-flex items-center gap-3 rounded-2xl border border-crimson/35 bg-white/5 p-3">
                    <img src="<?= e(upload_path($qrPath)) ?>" alt="Código QR de la tienda" loading="lazy" class="h-14 w-14 rounded-xl bg-white object-contain p-1">
                    <div class="text-xs">
                        <p class="font-semibold text-white">QR de pago</p>
                        <p class="text-neutral-400">Disponible en tu carrito</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-x flex flex-col items-center justify-between gap-2 py-6 text-xs text-neutral-500 sm:flex-row">
            <p>&copy; <?= e($year) ?> <?= e($appName) ?>. Todos los derechos reservados.</p>
            <p><?= e(setting('site_tagline', 'Desarrollo personal · Mentorías · Bienes raíces')) ?></p>
        </div>
    </div>
</footer>
