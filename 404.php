<?php
require_once __DIR__ . '/config.php';
$config = getConfig();
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - No encontrado | <?= h($config['nombre_sitio']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=1.0">
    <style>
        .error404 { text-align:center; padding:6rem 1.5rem; }
        .error404 h1 { font-size: clamp(3rem, 10vw, 8rem); font-weight: 800; line-height: 1.1; margin-bottom:1rem; }
        .error404 p { color: var(--color-texto-suave); font-size: 1.25rem; margin-bottom:2rem; }
    </style>
</head>
<body>
<header><nav class="container"><a href="#" class="logo"><?= h($config['nombre_sitio']) ?> <span>3D</span></a></nav></header>
<section class="error404">
    <h1>404</h1>
    <p>La página que buscas no existe.</p>
    <a href="<?= BASE_URL ?>" class="btn btn-primary">Volver al inicio</a>
</section>
</body>
</html>