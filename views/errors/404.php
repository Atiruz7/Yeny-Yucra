<?php
$pageTitle = 'Página no encontrada — ' . config('app.name');
?>
<section class="container-x flex min-h-[60vh] flex-col items-center justify-center py-24 text-center">
    <span class="font-serif text-7xl font-semibold text-brand-300">404</span>
    <h1 class="mt-4 font-serif text-3xl font-semibold text-brand-900">No encontramos esta página</h1>
    <p class="mt-3 max-w-md text-ink/60">El contenido que buscas pudo haberse movido o ya no está disponible.</p>
    <div class="mt-8 flex gap-3">
        <a href="<?= url('/') ?>" class="btn-primary">Volver al inicio <?= icon('arrow-right', 'h-4 w-4') ?></a>
        <a href="<?= url('/tienda') ?>" class="btn-outline">Ir a la tienda</a>
    </div>
</section>
