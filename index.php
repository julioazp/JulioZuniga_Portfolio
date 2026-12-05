<?php
// ============================================================================
// PORTFOLIO 3D - Página principal
// ============================================================================
require_once __DIR__ . '/config.php';

$config = getConfig();
$categorias = query("SELECT * FROM categorias ORDER BY orden ASC, nombre ASC");
$proyectos = query("
    SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug, c.color AS categoria_color
    FROM proyectos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.estado = 'publicado'
    ORDER BY p.destacado DESC, p.creada_en DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($config['meta_titulo']) ?> | <?= h($config['nombre_sitio']) ?></title>
    <meta name="description" content="<?= h($config['meta_descripcion']) ?>">
    <meta property="og:title" content="<?= h($config['titular_hero']) ?>">
    <meta property="og:description" content="<?= h($config['subtitulo_hero']) ?>">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=1.0">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%236366f1'/%3E%3Ctext x='50' y='60' font-family='Arial' font-size='50' text-anchor='middle' fill='white'%3E3D%3C/text%3E%3C/svg%3E">
</head>
<body>

<header>
    <nav class="container">
        <a href="#" class="logo"><?= h($config['nombre_sitio']) ?> <span>3D</span></a>

        <button class="nav-toggle" aria-label="Abrir menú">☰</button>

        <ul class="nav-links">
            <li><a href="#inicio" class="activo">Inicio</a></li>
            <li><a href="#proyectos">Proyectos</a></li>
            <li><a href="#sobre">Sobre mí</a></li>
            <li><a href="#contacto">Contacto</a></li>
            <?php if (esAdmin()): ?>
                <li><a href="<?= BASE_URL ?>admin/" style="color:var(--color-primario);font-weight:600;">Admin</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<section class="hero" id="inicio">
    <div class="hero-contenido container">
        <h1><?= h($config['titular_hero']) ?> <span class="gradiente"><?= h($config['subtitulo_hero']) ?></span></h1>
        <p><?= h($config['subtitulo_hero']) ?></p>
        <div class="hero-ctas">
            <a href="#proyectos" class="btn btn-primary">Ver Proyectos</a>
            <a href="#contacto" class="btn btn-outline">Contactar</a>
        </div>
    </div>
</section>

<!-- Categorías -->
<section class="section" id="categorias">
    <div class="container">
        <h2 class="section-title">Categorías</h2>
        <div class="filtros">
            <button class="filtro-btn activo" data-categoria="todos">Todos</button>
            <?php foreach ($categorias as $cat): ?>
                <button class="filtro-btn" data-categoria="<?= h($cat['slug']) ?>" style="--cat-color: <?= h($cat['color']) ?>;">
                    <?= h($cat['nombre']) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Grid de proyectos -->
<section class="section" id="proyectos">
    <div class="container">
        <div class="proyectos-grid">
            <?php if (empty($proyectos)): ?>
                <p style="text-align:center;color:var(--color-texto-suave);grid-column:1/-1;">
                    No hay proyectos publicados aún. Agrega algunos desde el panel de administración.
                </p>
            <?php else: ?>
                <?php foreach ($proyectos as $p): ?>
                    <a href="<?= BASE_URL ?>proyecto.php?slug=<?= h($p['slug']) ?>" class="tarjeta-proyecto" data-categoria="<?= h($p['categoria_slug'] ?? 'todos') ?>">
                        <?php if ($p['imagen_portada']): ?>
                            <div class="tarjeta-imagen">
                                <img src="<?= h($p['imagen_portada']) ?>" alt="<?= h($p['titulo']) ?>" loading="lazy">
                            </div>
                        <?php else: ?>
                            <div class="tarjeta-imagen" style="display:flex;align-items:center;justify-content:center;color:var(--color-texto-suave);font-size:0.9rem;">
                                Sin imagen
                            </div>
                        <?php endif; ?>
                        <?php if ($p['categoria_color']): ?>
                            <span class="tarjeta-categoria" style="background:<?= h($p['categoria_color']) ?>;"><?= h($p['categoria_nombre'] ?? 'Sin categoría') ?></span>
                        <?php endif; ?>
                        <div class="tarjeta-info">
                            <h3><?= h($p['titulo']) ?></h3>
                            <p><?= h($p['descripcion_corta'] ?? $p['descripcion']) ?></p>
                            <div class="tarjeta-meta">
                                <span><?= h($p['cliente'] ?? 'Cliente') ?></span>
                                <?php if (!empty($p['video_url']) && $p['tipo_video'] !== 'ninguno'): ?>
                                    <span class="video-badge">▶ Video</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Sobre mí -->
<section class="section" id="sobre">
    <div class="container">
        <div class="sobre">
            <div>
                <h2 class="section-title" style="text-align:left;">Sobre mí</h2>
                <p><?= nl2br(h($config['texto_sobre'])) ?></p>
                <p>Me especializo en crear visualizaciones 3D que conectan con la audiencia, desde renders de productos hasta animaciones completas y escenas arquitectónicas.</p>
                <a href="#contacto" class="btn btn-primary">Hablemos de tu proyecto</a>
            </div>
            <div class="sobre-imagen">
                <img src="<?= BASE_URL ?>assets/images/placeholder-sobre.jpg" alt="Sobre mí" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#6366f1,#ec4899)';this.parentElement.innerHTML='<div style=color:white;text-align:center;padding-top:40%>Imagen de perfil</div>';">
            </div>
        </div>
    </div>
</section>

<!-- Contacto -->
<section class="section" id="contacto">
    <div class="container">
        <h2 class="section-title">Contacto</h2>
        <p class="section-subtitle">¿Tienes un proyecto en mente? Cuéntame más sobre él.</p>
        <div class="contacto">
            <form id="form-contacto" action="contacto.php" method="POST" novalidate>
                <input type="text" name="nombre" placeholder="Tu nombre" required>
                <input type="email" name="email" placeholder="Tu correo electrónico" required>
                <input type="text" name="asunto" placeholder="Asunto" required>
                <textarea name="mensaje" rows="5" placeholder="Cuéntame sobre tu proyecto..." required></textarea>
                <button type="submit" class="btn btn-primary">Enviar Mensaje</button>
            </form>
        </div>
    </div>
</section>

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

<!-- Lightbox -->
<div id="lightbox" class="lightbox">
    <span id="cerrar-lightbox" class="lightbox-cerrar" aria-label="Cerrar">✕</span>
    <img id="img-lightbox" class="lightbox-imagen" alt="Vista ampliada">
</div>

<script src="<?= BASE_URL ?>assets/js/app.js?v=1.0"></script>
</body>
</html>