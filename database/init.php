<?php

declare(strict_types=1);

/**
 * Inicializa la base de datos SQLite: crea el esquema y siembra contenido por defecto.
 * Uso: php database/init.php [--fresh]
 */

require dirname(__DIR__) . '/src/bootstrap.php';

use App\Database;

$fresh = in_array('--fresh', $argv ?? [], true);

$dbPath = (string) config('database.path');
if ($fresh && is_file($dbPath)) {
    @unlink($dbPath);
    echo "Base de datos eliminada (--fresh).\n";
}

$pdo = Database::connection();

// Esquema.
$schema = file_get_contents(__DIR__ . '/schema.sql');
if ($schema === false) {
    fwrite(STDERR, "No se pudo leer schema.sql\n");
    exit(1);
}
$pdo->exec($schema);
echo "Esquema aplicado.\n";

// ¿Ya hay datos? No volver a sembrar salvo --fresh.
$bannerCount = (int) $pdo->query('SELECT COUNT(*) FROM banners')->fetchColumn();
if ($bannerCount > 0 && !$fresh) {
    echo "La base de datos ya contiene datos. Nada que sembrar.\n";
    exit(0);
}

/* ------------------------------- Banners -------------------------------- */
$insertBanner = $pdo->prepare(
    'INSERT INTO banners (kind, title, description, bg_image, video, button1_title, button1_url, button2_title, button2_url, active, sort)
     VALUES (:kind, :title, :description, :bg_image, :video, :b1t, :b1u, :b2t, :b2u, :active, :sort)'
);

$banners = [
    [
        'kind' => 'hero',
        'title' => 'Despierta tu potencial y construye el futuro que mereces',
        'description' => 'Acompañamiento en desarrollo personal, mentorías, bienes raíces y productos seleccionados para que des lo mejor de ti.',
        'bg_image' => null,
        'video' => null,
        'b1t' => 'Explorar cursos',
        'b1u' => '/cursos',
        'b2t' => 'Visitar tienda',
        'b2u' => '/tienda',
        'active' => 1,
        'sort' => 0,
    ],
    [
        'kind' => 'cafe',
        'title' => 'Te invito un café',
        'description' => 'Si deseas conversar conmigo y recibir asesoría personalizada escríbeme al WhatsApp.',
        'bg_image' => null,
        'video' => null,
        'b1t' => 'Agendar Cita',
        'b1u' => '',
        'b2t' => '',
        'b2u' => '',
        'active' => 1,
        'sort' => 0,
    ],
];
foreach ($banners as $b) {
    $insertBanner->execute($b);
}
echo "Banners sembrados: " . count($banners) . "\n";

/* ------------------------------ Beneficios ------------------------------- */
$insertBenefit = $pdo->prepare('INSERT INTO benefits (icon, title, "text", sort) VALUES (:icon, :title, :text, :sort)');
$benefits = [
    ['icon' => 'sparkles', 'title' => 'Desarrollo personal', 'text' => 'Herramientas y acompañamiento para conocerte, sanar y crecer con propósito.', 'sort' => 0],
    ['icon' => 'academic', 'title' => 'Cursos y mentorías', 'text' => 'Programas prácticos para desbloquear tu potencial y avanzar con claridad.', 'sort' => 1],
    ['icon' => 'home', 'title' => 'Bienes raíces', 'text' => 'Asesoría para invertir y construir patrimonio de forma segura y consciente.', 'sort' => 2],
    ['icon' => 'bag', 'title' => 'Productos seleccionados', 'text' => 'Una tienda virtual con productos pensados para tu bienestar y crecimiento.', 'sort' => 3],
];
foreach ($benefits as $b) {
    $insertBenefit->execute($b);
}
echo "Beneficios sembrados: " . count($benefits) . "\n";

/* ------------------------------- Productos ------------------------------- */
$insertProduct = $pdo->prepare('INSERT INTO products (title, category, price, description, in_stock, active) VALUES (:title, :category, :price, :description, 1, 1)');
$products = [
    ['title' => 'Agenda de crecimiento personal', 'category' => 'Papelería', 'price' => 59.0, 'description' => 'Una agenda diseñada para organizar tus metas, hábitos y reflexiones diarias.'],
    ['title' => 'Cuaderno de gratitud', 'category' => 'Papelería', 'price' => 39.0, 'description' => 'Ejercicios guiados para cultivar la gratitud y la claridad mental cada día.'],
    ['title' => 'Set de aromaterapia', 'category' => 'Bienestar', 'price' => 89.0, 'description' => 'Aceites esenciales y difusor para crear espacios de calma y bienestar.'],
    ['title' => 'Kit de bienestar', 'category' => 'Bienestar', 'price' => 120.0, 'description' => 'Una selección de productos para tu rutina de autocuidado y equilibrio.'],
];
foreach ($products as $p) {
    $insertProduct->execute($p);
}
echo "Productos sembrados: " . count($products) . "\n";

/* -------------------------------- Cursos --------------------------------- */
$insertCourse = $pdo->prepare('INSERT INTO courses (title, price, description, active) VALUES (:title, :price, :description, 1)');
$courses = [
    ['title' => 'Sé tu mejor versión', 'price' => 199.0, 'description' => 'Un programa para fortalecer tu autoestima, definir tus metas y avanzar con confianza.'],
    ['title' => 'Finanzas personales con propósito', 'price' => 149.0, 'description' => 'Aprende a gestionar tu dinero, invertir con criterio y construir patrimonio.'],
    ['title' => 'Mentoría 1 a 1', 'price' => 350.0, 'description' => 'Acompañamiento personalizado para desbloquear tu siguiente etapa de crecimiento.'],
];
foreach ($courses as $c) {
    $insertCourse->execute($c);
}
echo "Cursos sembrados: " . count($courses) . "\n";

/* ------------------------------- Ajustes --------------------------------- */
$insertSetting = $pdo->prepare('INSERT INTO settings (key, value) VALUES (:key, :value)');
$settings = [
    'site_tagline' => 'Desarrollo personal, mentorías y bienes raíces',
    'purpose_text' => 'Mi propósito no es enseñarte a tener riqueza. Es ayudarte a creer en ti y en lo que puedes construir. Sueño con ver más personas sabias, dueñas de su futuro. Empieza a creer que mereces lo mejor. Y empieza hoy.',
    'footer_about' => 'Yeny Yucra acompaña a personas que quieren crecer, sanar y construir un futuro con propósito.',
    'contact_email' => 'hola@yenyyucra.com',
    'contact_phone' => '+51 958 580 806',
    'contact_address' => 'Perú',
    'whatsapp_number' => '51958580806',
    'tiktok_url' => 'https://www.tiktok.com/@yennyoficial7',
    'facebook_url' => '',
    'instagram_url' => '',
    'qr_image' => '',
    'cafe_whatsapp_message' => 'Deseo conversar mientras nos tomamos un café, mi nombre es: ',
];
foreach ($settings as $key => $value) {
    $insertSetting->execute(['key' => $key, 'value' => $value]);
}
echo "Ajustes sembrados: " . count($settings) . "\n";

echo "\nListo. Base de datos en: $dbPath\n";
