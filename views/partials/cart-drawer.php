<?php
$waDigits = preg_replace('/\D+/', '', setting('whatsapp_number', '51958580806')) ?? '';
$qrPath = trim((string) setting('qr_image', ''));
$qrUrl = $qrPath !== '' ? upload_path($qrPath) : '';
$appName = config('app.name');
?>
<div
    id="cart-drawer"
    role="dialog"
    aria-modal="true"
    aria-labelledby="cart-drawer-title"
    data-cart-config
    data-whatsapp="<?= e($waDigits) ?>"
    data-app-name="<?= e($appName) ?>"
    data-qr-url="<?= e($qrUrl) ?>"
    class="fixed inset-0 z-50 hidden"
>
    <div data-cart-backdrop class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity"></div>

    <aside class="fixed inset-y-0 right-0 flex w-full max-w-md flex-col border-l border-black/10 bg-white text-black shadow-2xl dark:border-crimson/45 dark:bg-black dark:text-white">
        <!-- Header -->
        <div class="flex items-start justify-between gap-4 border-b border-black/10 px-6 py-5 dark:border-white/10">
            <div>
                <h2 id="cart-drawer-title" class="flex items-center gap-2.5 font-display text-xl font-semibold text-crimson dark:text-white">
                    <span class="text-crimson"><?= icon('bag', 'h-5 w-5') ?></span>
                    <span>Mi carrito</span>
                </h2>
                <p class="mt-1 text-xs text-black/60 dark:text-white/60">Revisa tu pedido y envíalo por WhatsApp.</p>
            </div>
            <button type="button" data-cart-close aria-label="Cerrar carrito" class="flex h-9 w-9 items-center justify-center rounded-full text-black/60 transition hover:bg-crimson/10 hover:text-crimson dark:text-white/70 dark:hover:bg-crimson/45 dark:hover:text-white">
                <?= icon('close', 'h-4 w-4') ?>
            </button>
        </div>

        <!-- Body -->
        <div class="relative flex-1 overflow-y-auto px-6 py-5">
            <!-- Estado vacío -->
            <div data-cart-empty class="flex h-full flex-col items-center justify-center py-12 text-center">
                <span class="flex h-20 w-20 items-center justify-center rounded-full bg-crimson/10 text-crimson dark:bg-crimson/45 dark:text-white">
                    <?= icon('bag', 'h-9 w-9') ?>
                </span>
                <p class="mt-5 font-display text-lg font-semibold">Tu carrito está vacío.</p>
                <p class="mt-1 text-sm text-black/60 dark:text-white/60">Agrega productos de la tienda para armar tu pedido.</p>
                <a href="<?= url('/tienda') ?>" data-cart-close class="btn-primary mt-6">
                    Ver productos <?= icon('arrow-right', 'h-4 w-4') ?>
                </a>
            </div>

            <!-- Lista de productos -->
            <div data-cart-items class="hidden space-y-4"></div>

            <!-- Overlay de confirmación -->
            <div data-cart-success role="status" class="hidden absolute inset-0 z-10 flex flex-col items-center justify-center bg-white/95 p-8 text-center backdrop-blur-sm dark:bg-black/95">
                <span class="flex h-20 w-20 items-center justify-center rounded-full bg-crimson text-white shadow-soft">
                    <?= icon('check', 'h-10 w-10') ?>
                </span>
                <h3 class="mt-6 font-display text-2xl font-semibold">¡Pedido listo!</h3>
                <p class="mt-2 max-w-xs text-sm leading-relaxed text-black/70 dark:text-white/75">
                    Te abrimos WhatsApp con tu pedido. Solo falta tocar <strong>Enviar</strong>.
                </p>
                <div class="mt-8 flex w-full flex-col gap-3">
                    <button type="button" data-cart-continue class="btn-outline w-full">Seguir comprando</button>
                    <button type="button" data-cart-sent-clear class="btn-primary w-full">Ya lo envié, vaciar carrito</button>
                </div>
            </div>
        </div>

        <!-- Footer / Checkout -->
        <div data-cart-footer class="hidden border-t border-black/10 bg-white px-6 py-5 dark:border-white/10 dark:bg-black">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-black/65 dark:text-white/70">Total</span>
                <span data-cart-total class="font-display text-2xl font-bold text-crimson">S/ 0.00</span>
            </div>

            <div class="mt-4">
                <input
                    type="text"
                    id="cart-customer-name"
                    maxlength="80"
                    placeholder="Tu nombre (opcional)"
                    class="w-full rounded-full border border-crimson/25 bg-white px-5 py-3 text-sm text-black outline-none transition placeholder:text-black/45 focus:border-crimson focus:ring-2 focus:ring-crimson/45 dark:border-white/20 dark:bg-white/[0.04] dark:text-white dark:placeholder:text-white/45"
                >
            </div>

            <div class="mt-4 space-y-2.5">
                <button
                    type="button"
                    data-cart-checkout
                    class="btn w-full bg-[#25d366] text-white shadow-sm hover:bg-[#20bd5a]"
                >
                    <?= icon('whatsapp', 'h-5 w-5') ?>
                    <span>Realizar pedido</span>
                </button>

                <button
                    type="button"
                    data-cart-checkout-qr
                    class="btn w-full bg-crimson text-white shadow-soft hover:bg-crimson/85"
                >
                    <?= icon('qr', 'h-5 w-5') ?>
                    <span>Realizar pedido y descargar QR de pago</span>
                </button>

                <button
                    type="button"
                    data-cart-download-qr
                    class="btn w-full border-2 border-crimson bg-transparent text-crimson hover:bg-crimson hover:text-white dark:text-white"
                >
                    <?= icon('qr', 'h-5 w-5') ?>
                    <span>Descargar QR de pago</span>
                </button>

                <p data-cart-qr-notice class="hidden text-center text-xs font-medium text-crimson">
                    Sube tu código QR de pago en Panel Admin → Ajustes para habilitar la descarga.
                </p>

                <button type="button" data-cart-clear class="block w-full pt-1 text-center text-xs font-medium text-black/60 underline transition hover:text-crimson dark:text-white/60 dark:hover:text-crimson">
                    Vaciar carrito
                </button>
            </div>
        </div>
    </aside>
</div>
