<?php
// ============================================================================
// PORTFOLIO 3D - Detalle de un proyecto
// ============================================================================
require_once __DIR__ . '/config.php';

$slug = $_GET['slug'] ?? '';

if (!$slug) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

$proyecto = queryOne("
    SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug, c.color AS categoria_color
    FROM proyectos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.slug = ? AND p.estado = 'publicado'
    LIMIT 1
", [$slug]);

if (!$proyecto) {
    http_response_code(404);
    require_once __DIR__ . '/404.php';
    exit;
}

// Incrementar visitas
db()->prepare("UPDATE proyectos SET visitas = visitas + 1 WHERE id = ?")->execute([$proyecto['id']]);

$imagenes = query("SELECT * FROM imagenes_proyecto WHERE proyecto_id = ? ORDER BY orden ASC, id ASC", [$proyecto['id']]);
$config = getConfig();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($proyecto['titulo']) ?> | <?= h($config['nombre_sitio']) ?></title>
    <meta name="description" content="<?= h($proyecto['descripcion_corta'] ?? $proyecto['descripcion']) ?>">
    <meta property="og:title" content="<?= h($proyecto['titulo']) ?>">
    <meta property="og:description" content="<?= h($proyecto['descripcion_corta'] ?? $proyecto['descripcion']) ?>">
    <?php if ($proyecto['imagen_portada']): ?>
        <meta property="og:image" content="<?= h($proyecto['imagen_portada']) ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=1.0">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%236366f1'/%3E%3Ctext x='50' y='60' font-family='Arial' font-size='50' text-anchor='middle' fill='white'%3E3D%3C/text%3E%3C/svg%3E">
</head>
<body>

<header>
    <nav class="container">
        <a href="<?= BASE_URL ?>" class="logo"><?= h($config['nombre_sitio']) ?> <span>3D</span></a>
        <button class="nav-toggle" aria-label="Abrir menú">☰</button>
        <ul class="nav-links">
            <li><a href="<?= BASE_URL ?>">Inicio</a></li>
            <li><a href="<?= BASE_URL ?>#proyectos">Proyectos</a></li>
            <li><a href="<?= BASE_URL ?>#contacto">Contacto</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <a href="<?= BASE_URL ?>#proyectos" class="btn btn-outline" style="margin-bottom:2rem;display:inline-flex;align-items:center;gap:0.5rem;">← Volver a proyectos</a>

    <div class="proyecto-detalle">
        <!-- Imagen o video principal -->
        <?php if (!empty($proyecto['video_url']) && $proyecto['tipo_video'] !== 'ninguno'): ?>
            <?php if ($proyecto['tipo_video'] === 'youtube'): ?>
                <div class="proyecto-video" style="aspect-ratio: 16 / 9;">
                    <iframe src="https://www.youtube.com/embed/<?= h($proyecto['video_url']) ?>?rel=0" 
                            title="<?= h($proyecto['titulo']) ?>" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen
                            style="width:100%;height:100%;border-radius:var(--radius);"></iframe>
                </div>
            <?php elseif ($proyecto['tipo_video'] === 'vimeo'): ?>
                <div class="proyecto-video" style="aspect-ratio: 16 / 9;">
                    <iframe src="https://player.vimeo.com/video/<?= h($proyecto['video_url']) ?>" 
                            title="<?= h($proyecto['titulo']) ?>" 
                            frameborder="0" 
                            allowfullscreen
                            style="width:100%;height:100%;border-radius:var(--radius);"></iframe>
                </div>
            <?php else: ?>
                <video class="proyecto-video" controls preload="metadata" poster="<?= h($proyecto['imagen_portada'] ?? '') ?>">
                    <source src="<?= h($proyecto['video_url']) ?>" type="video/mp4">
                    Tu navegador no soporta el video.
                </video>
            <?php endif; ?>
        <?php elseif ($proyecto['imagen_portada']): ?>
            <div class="proyecto-imagen-principal">
                <img src="<?= h($proyecto['imagen_portada']) ?>" alt="<?= h($proyecto['titulo']) ?>">
            </div>
        <?php endif; ?>

        <div style="max-width:700px;">
            <?php if ($proyecto['categoria_color']): ?>
                <span class="proyecto-categoria" style="background:<?= h($proyecto['categoria_color']) ?>20;color:<?= h($proyecto['categoria_color']) ?>;">
                    <?= h($proyecto['categoria_nombre'] ?? 'Sin categoría') ?>
                </span>
            <?php endif; ?>
            <h1 class="proyecto-titulo"><?= h($proyecto['titulo']) ?></h1>

            <?php if (!empty($proyecto['cliente']) || !empty($proyecto['fecha_proyecto'])): ?>
                <div class="proyecto-meta">
                    <?php if (!empty($proyecto['cliente'])): ?><span><strong>Cliente:</strong> <?= h($proyecto['cliente']) ?></span><?php endif; ?>
                    <?php if (!empty($proyecto['fecha_proyecto'])): ?><span><strong>Fecha:</strong> <?= date('d/m/Y', strtotime($proyecto['fecha_proyecto'])) ?></span><?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="proyecto-descripcion" style="margin-top:1.5rem;">
                <?= nl2br(h($proyecto['descripcion'])) ?>
            </div>
        </div>

        <!-- Galería de imágenes -->
        <?php if (!empty($imagenes)): ?>
            <div class="galeria-proyecto">
                <h3>Galería de imágenes</h3>
                <div class="galeria-grid">
                    <?php foreach ($imagenes as $img): ?>
                        <div class="galeria-item">
                            <img src="<?= h($img['ruta_imagen']) ?>" alt="<?= h($img['titulo'] ?? $proyecto['titulo']) ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer>
    <div class="container">
        <div class="footer-contenido">
            <div>
                <p style="font-weight:700;"><?= h($config['nombre_sitio']) ?></p>
                <p style="font-size:0.9rem;color:var(--color-texto-suave);">Renders 3D · Animación · Productos</p>
            </div>
            <div class="redes-sociales">
                <?php if (!empty($config['facebook_url'])): ?><a href="<?= h($config['facebook_url']) ?>" target="_blank" title="Facebook">F</a><?php endif; ?>
                <?php if (!empty($config['instagram_url'])): ?><a href="<?= h($config['instagram_url']) ?>" target="_blank" title="Instagram">📷</a><?php endif; ?>
                <?php if (!empty($config['behance_url'])): ?><a href="<?= h($config['behance_url']) ?>" target="_blank" title="Behance">B</a><?php endif; ?>
                <?php if (!empty($config['linkedin_url'])): ?><a href="<?= h($config['linkedin_url']) ?>" target="_blank" title="LinkedIn">in</a><?php endif; ?>
                <?php if (!empty($config['youtube_url'])): ?><a href="<?= h($config['youtube_url']) ?>" target="_blank" title="YouTube">▶</a><?php endif; ?>
            </div>
            <div style="font-size:0.85rem;color:var(--color-texto-suave);">
                <?= h($config['email_contacto']) ?>
            </div>
        </div>
    </div>
</footer>

<script src="<?= BASE_URL ?>assets/js/app.js?v=1.0"></script>
</body>
</html>