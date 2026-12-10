<?php
/** @var string|null $error */
$pageTitle = 'Ingresar — Panel administrativo';
?>
<div class="flex min-h-screen items-center justify-center px-5 py-12">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-crimson font-display text-2xl font-semibold text-white shadow-soft">Y</span>
            <h1 class="mt-5 font-display text-3xl font-semibold text-white">Panel administrativo</h1>
            <p class="mt-2 text-sm text-white/60"><?= e(config('app.name')) ?></p>
        </div>

        <div class="rounded-4xl border border-crimson/45 bg-white p-8 text-black shadow-card">
            <?php if ($error): ?>
                <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= url('/admin/login') ?>" class="space-y-5">
                <?= csrf_field() ?>
                <div>
                    <label for="user" class="label">Usuario</label>
                    <input id="user" name="user" type="text" value="<?= e(old('user')) ?>" autocomplete="username" required autofocus class="field">
                </div>
                <div>
                    <label for="password" class="label">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="field">
                </div>
                <button type="submit" class="btn-primary w-full">Ingresar</button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-white/40">Acceso restringido. Solo administradores.</p>
        <p class="mt-2 text-center text-xs"><a href="<?= url('/') ?>" class="text-gold-light hover:underline">Volver al sitio</a></p>
    </div>
</div>
