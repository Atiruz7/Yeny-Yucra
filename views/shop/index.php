<?php
/** @var array $products */
/** @var array $categories */
/** @var int $totalAll */
/** @var string $search */
/** @var string $category */
/** @var int $page */
/** @var int $totalPages */
/** @var int $total */
/** @var int $perPage */

$pageTitle = 'Tienda virtual — ' . config('app.name');
$pageDescription = 'Elige lo que te guste, arma tu carrito y envíanos tu pedido por WhatsApp.';

$buildQuery = static function (array $overrides = []) use ($search, $category): string {
    $params = array_filter([
        'categoria' => array_key_exists('categoria', $overrides) ? $overrides['categoria'] : $category,
        'search'    => array_key_exists('search', $overrides) ? $overrides['search'] : $search,
        'page'      => $overrides['page'] ?? null,
    ], static fn ($v) => $v !== null && $v !== '' && $v !== 1);
    return url('/tienda') . ($params ? '?' . http_build_query($params) : '');
};

$fromItem = $total > 0 ? (($page - 1) * $perPage) + 1 : 0;
$toItem = min($total, $page * $perPage);
?>

<section class="relative overflow-hidden border-b border-black/10 bg-gradient-to-br from-crimson/10 via-white to-white text-black dark:border-crimson/45 dark:from-crimson/45 dark:via-black dark:to-black dark:text-white">
    <div class="pointer-events-none absolute inset-0 bg-grain opacity-40"></div>
    <div class="container-x relative py-12 sm:py-16">
        <span class="badge"><?= icon('bag', 'h-4 w-4') ?> Tienda virtual</span>
        <h1 class="mt-4 font-display text-3xl font-semibold sm:text-5xl">Nuestra tienda</h1>
        <p class="mt-3 max-w-2xl text-base text-black/70 dark:text-white/75 sm:text-lg">
            Elige lo que te guste, arma tu carrito y envíanos tu pedido por WhatsApp.
        </p>

        <!-- Buscador -->
        <form method="get" action="<?= url('/tienda') ?>" data-shop-search-form class="mt-7 max-w-xl">
            <?php if ($category !== ''): ?>
                <input type="hidden" name="categoria" value="<?= e($category) ?>">
            <?php endif; ?>
            <div class="relative flex items-center">
                <span class="pointer-events-none absolute left-4 text-black/45 dark:text-white/50">
                    <?= icon('search', 'h-5 w-5') ?>
                </span>
                <input
                    type="search"
                    name="search"
                    value="<?= e($search) ?>"
                    placeholder="¿Qué estás buscando?"
                    data-shop-search-input
                    aria-label="Buscar productos"
                    class="w-full rounded-full border border-black/15 bg-white py-3.5 pl-12 pr-12 text-sm text-black shadow-sm outline-none transition placeholder:text-black/45 focus:border-crimson focus:ring-2 focus:ring-crimson/45 dark:border-white/20 dark:bg-black/80 dark:text-white dark:placeholder:text-white/45"
                >
                <?php if ($search !== ''): ?>
                    <a
                        href="<?= e($buildQuery(['search' => '', 'page' => 1])) ?>"
                        aria-label="Limpiar búsqueda"
                        title="Limpiar búsqueda"
                        class="absolute right-3 flex h-8 w-8 items-center justify-center rounded-full text-black/50 transition hover:bg-crimson/10 hover:text-crimson dark:text-white/60 dark:hover:bg-crimson/45 dark:hover:text-white"
                    >
                        <?= icon('close', 'h-4 w-4') ?>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>

<section class="container-x py-10 sm:py-12">
    <!-- Barra de categorías -->
    <?php if (!empty($categories)): ?>
        <div class="mb-8 flex items-center gap-2 overflow-x-auto pb-2">
            <a
                href="<?= e($buildQuery(['categoria' => '', 'page' => 1])) ?>"
                class="inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold transition <?= $category === '' ? 'border-crimson bg-crimson text-white shadow-soft' : 'border-black/15 bg-white text-black hover:border-crimson hover:text-crimson dark:border-white/20 dark:bg-black dark:text-white dark:hover:border-crimson' ?>"
            >
                <span>Todo</span>
                <span class="rounded-full px-1.5 py-0.5 text-[10px] <?= $category === '' ? 'bg-white/20 text-white' : 'bg-black/5 text-black/60 dark:bg-white/10 dark:text-white/70' ?>"><?= $totalAll ?></span>
            </a>

            <?php foreach ($categories as $cat): ?>
                <?php
                $catName = (string) $cat['name'];
                $isActive = $category === $catName;
                ?>
                <a
                    href="<?= e($buildQuery(['categoria' => $catName, 'page' => 1])) ?>"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold transition <?= $isActive ? 'border-crimson bg-crimson text-white shadow-soft' : 'border-black/15 bg-white text-black hover:border-crimson hover:text-crimson dark:border-white/20 dark:bg-black dark:text-white dark:hover:border-crimson' ?>"
                >
                    <span><?= e($catName) ?></span>
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] <?= $isActive ? 'bg-white/20 text-white' : 'bg-black/5 text-black/60 dark:bg-white/10 dark:text-white/70' ?>"><?= (int) $cat['total'] ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Conteo -->
    <?php if ($total > 0): ?>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-2 text-xs text-black/60 dark:text-white/60">
            <p>Mostrando <?= $fromItem ?>–<?= $toItem ?> de <?= $total ?> producto(s)</p>
            <?php if ($search !== '' || $category !== ''): ?>
                <a href="<?= url('/tienda') ?>" class="font-semibold text-crimson hover:underline">Ver todos los productos</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Grilla -->
    <?php if (empty($products)): ?>
        <div class="card mx-auto max-w-md p-10 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-crimson/15 text-crimson">
                <?= icon('bag', 'h-8 w-8') ?>
            </span>
            <h2 class="mt-5 font-display text-xl font-semibold text-black">No hay productos para mostrar</h2>
            <p class="mt-2 text-sm text-black/65">
                <?= ($search !== '' || $category !== '') ? 'Prueba con otro término de búsqueda o categoría.' : 'Muy pronto agregaremos productos a la tienda.' ?>
            </p>
            <?php if ($search !== '' || $category !== ''): ?>
                <a href="<?= url('/tienda') ?>" class="btn-primary mt-6">Ver todo</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
            <?php foreach ($products as $p): ?>
                <?php render_partial('partials/product-card', ['product' => $p]); ?>
            <?php endforeach; ?>
        </div>

        <!-- Paginación -->
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Paginación" class="mt-12 flex flex-wrap items-center justify-center gap-2">
                <?php if ($page > 1): ?>
                    <a href="<?= e($buildQuery(['page' => $page - 1])) ?>" class="rounded-full border border-black/15 px-4 py-2 text-xs font-semibold text-black transition hover:border-crimson hover:text-crimson dark:border-white/20 dark:text-white">Anterior</a>
                <?php endif; ?>

                <?php for ($pNum = 1; $pNum <= $totalPages; $pNum++): ?>
                    <a
                        href="<?= e($buildQuery(['page' => $pNum])) ?>"
                        class="flex h-9 w-9 items-center justify-center rounded-full border text-xs font-semibold transition <?= $pNum === $page ? 'border-crimson bg-crimson text-white' : 'border-black/15 text-black hover:border-crimson hover:text-crimson dark:border-white/20 dark:text-white' ?>"
                    >
                        <?= $pNum ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= e($buildQuery(['page' => $page + 1])) ?>" class="rounded-full border border-black/15 px-4 py-2 text-xs font-semibold text-black transition hover:border-crimson hover:text-crimson dark:border-white/20 dark:text-white">Siguiente</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>
