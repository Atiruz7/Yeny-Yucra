<?php
/** @var string $templatePath */
$appName = config('app.name');
$tagline = setting('site_tagline', 'Desarrollo personal, mentorías y bienes raíces');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? ($appName . ' — ' . $tagline)) ?></title>
    <meta name="description" content="<?= e($pageDescription ?? setting('footer_about', $tagline)) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body class="min-h-screen bg-cream">
    <?php render_partial('partials/header'); ?>

    <main>
        <?php require $templatePath; ?>
    </main>

    <?php render_partial('partials/footer'); ?>

    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</body>
</html>
