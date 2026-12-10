<?php
$appName = config('app.name');
$whatsapp = setting('whatsapp_number');
$phone = setting('contact_phone');
$email = setting('contact_email');
$address = setting('contact_address');
$tiktok = setting('tiktok_url');
$facebook = setting('facebook_url');
$instagram = setting('instagram_url');
$year = date('Y');
?>
<footer class="mt-24 border-t border-black/10 bg-white text-black/75 transition-colors duration-200 dark:border-crimson/45 dark:bg-black dark:text-white/80">
    <div class="container-x grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr]">
        <div>
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-crimson font-display text-xl font-semibold text-white">Y</span>
                <span class="font-display text-2xl font-semibold text-black dark:text-white"><?= e($appName) ?></span>
            </div>
            <p class="mt-5 max-w-xs text-sm leading-relaxed text-black/60 dark:text-white/60"><?= e(setting('footer_about')) ?></p>
            <div class="mt-6 flex gap-3">
                <?php if ($tiktok): ?>
                    <a href="<?= e($tiktok) ?>" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full bg-black/5 text-black transition hover:bg-crimson hover:text-white dark:bg-crimson/45 dark:text-white dark:hover:bg-crimson" aria-label="TikTok"><?= icon('tiktok', 'h-5 w-5') ?></a>
                <?php endif; ?>
                <?php if ($facebook): ?>
                    <a href="<?= e($facebook) ?>" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full bg-black/5 text-black transition hover:bg-crimson hover:text-white dark:bg-crimson/45 dark:text-white dark:hover:bg-crimson" aria-label="Facebook"><?= icon('facebook', 'h-5 w-5') ?></a>
                <?php endif; ?>
                <?php if ($instagram): ?>
                    <a href="<?= e($instagram) ?>" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full bg-black/5 text-black transition hover:bg-crimson hover:text-white dark:bg-crimson/45 dark:text-white dark:hover:bg-crimson" aria-label="Instagram"><?= icon('instagram', 'h-5 w-5') ?></a>
                <?php endif; ?>
                <?php if ($whatsapp): ?>
                    <a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full bg-black/5 text-black transition hover:bg-crimson hover:text-white dark:bg-crimson/45 dark:text-white dark:hover:bg-crimson" aria-label="WhatsApp"><?= icon('whatsapp', 'h-5 w-5') ?></a>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <h4 class="font-display text-lg font-semibold text-black dark:text-white">Navegación</h4>
            <ul class="mt-5 space-y-3 text-sm">
                <li><a href="<?= url('/') ?>" class="transition hover:text-crimson">Inicio</a></li>
                <li><a href="<?= url('/cursos') ?>" class="transition hover:text-crimson">Cursos y mentorías</a></li>
                <li><a href="<?= url('/tienda') ?>" class="transition hover:text-crimson">Tienda virtual</a></li>
                <li><a href="<?= e(whatsapp_link(setting('cafe_whatsapp_message'))) ?>" target="_blank" rel="noopener" class="transition hover:text-crimson">Agendar una cita</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-display text-lg font-semibold text-black dark:text-white">Contacto</h4>
            <ul class="mt-5 space-y-3 text-sm">
                <?php if ($phone): ?>
                    <li class="flex items-start gap-3"><span class="mt-0.5 text-crimson"><?= icon('phone', 'h-4 w-4') ?></span><span><?= e($phone) ?></span></li>
                <?php endif; ?>
                <?php if ($email): ?>
                    <li class="flex items-start gap-3"><span class="mt-0.5 text-crimson"><?= icon('mail', 'h-4 w-4') ?></span><a href="mailto:<?= e($email) ?>" class="transition hover:text-crimson"><?= e($email) ?></a></li>
                <?php endif; ?>
                <?php if ($address): ?>
                    <li class="flex items-start gap-3"><span class="mt-0.5 text-crimson"><?= icon('pin', 'h-4 w-4') ?></span><span><?= e($address) ?></span></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="border-t border-black/10 dark:border-white/10">
        <div class="container-x flex flex-col items-center justify-between gap-2 py-6 text-xs text-black/50 dark:text-white/50 sm:flex-row">
            <p>&copy; <?= e($year) ?> <?= e($appName) ?>. Todos los derechos reservados.</p>
            <p>Desarrollo personal · Mentorías · Bienes raíces</p>
        </div>
    </div>
</footer>
