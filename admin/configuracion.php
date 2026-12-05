<?php
// ============================================================================
// PORTFOLIO 3D - Admin: Configuración del sitio
// ============================================================================
require_once __DIR__ . '/../config.php';
reqAdmin();

$config = getConfig();
$mensaje = '';
$tipoMensaje = 'exito';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verificarCsrf($_POST['csrf_token'] ?? '')) {
    $datos = [
        'nombre_sitio'     => trim($_POST['nombre_sitio'] ?? ''),
        'titular_hero'     => trim($_POST['titular_hero'] ?? ''),
        'subtitulo_hero'   => trim($_POST['subtitulo_hero'] ?? ''),
        'texto_sobre'      => trim($_POST['texto_sobre'] ?? ''),
        'email_contacto'   => trim($_POST['email_contacto'] ?? ''),
        'facebook_url'     => trim($_POST['facebook_url'] ?? '') ?: null,
        'instagram_url'    => trim($_POST['instagram_url'] ?? '') ?: null,
        'behance_url'      => trim($_POST['behance_url'] ?? '') ?: null,
        'linkedin_url'     => trim($_POST['linkedin_url'] ?? '') ?: null,
        'youtube_url'      => trim($_POST['youtube_url'] ?? '') ?: null,
        'color_primario'   => $_POST['color_primario'] ?? '#6366f1',
        'color_secundario' => $_POST['color_secundario'] ?? '#ec4899',
        'meta_titulo'      => trim($_POST['meta_titulo'] ?? ''),
        'meta_descripcion' => trim($_POST['meta_descripcion'] ?? ''),
    ];

    try {
        $campos = [];
        $valores = [];
        foreach ($datos as $k => $v) {
            $campos[] = "$k = ?";
            $valores[] = $v;
        }
        $valores[] = 1; // id
        $sql = "UPDATE configuracion SET " . implode(', ', $campos) . " WHERE id = ?";
        db()->prepare($sql)->execute($valores);
        $mensaje = 'Configuración guardada correctamente.';
        $tipoMensaje = 'exito';
        $config = getConfig(); // recargar
    } catch (PDOException $e) {
        $mensaje = 'Error al guardar: ' . $e->getMessage();
        $tipoMensaje = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - Admin - <?= h($config['nombre_sitio']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>admin/css/admin.css?v=1.0">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand"><span>●</span> Portfolio 3D</div>
    <nav class="sidebar-nav">
        <a href="index.php">📊 Dashboard</a>
        <a href="proyectos.php">🎬 Proyectos</a>
        <a href="configuracion.php" class="activo">⚙️ Configuración</a>
        <a href="mensajes.php">📩 Mensajes</a>
        <a href="logout.php">🚪 Cerrar sesión</a>
    </nav>
    <div class="sidebar-footer"><?= h($_SESSION['admin_usuario'] ?? '') ?></div>
</div>

<div class="main">
    <div class="topbar">
        <h1>Configuración del Sitio</h1>
    </div>

    <?php if ($mensaje): ?>
        <div class="alerta alerta-<?= $tipoMensaje ?>"><?= h($mensaje) ?></div>
    <?php endif; ?>

    <div class="seccion">
        <div class="seccion-body">
            <form method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre del sitio</label>
                        <input type="text" name="nombre_sitio" value="<?= h($config['nombre_sitio']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Título principal (Hero)</label>
                        <input type="text" name="titular_hero" value="<?= h($config['titular_hero']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Subtítulo (Hero)</label>
                        <input type="text" name="subtitulo_hero" value="<?= h($config['subtitulo_hero']) ?>">
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Texto "Sobre mí"</label>
                        <textarea name="texto_sobre" rows="4"><?= h($config['texto_sobre']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Email de contacto</label>
                        <input type="email" name="email_contacto" value="<?= h($config['email_contacto']) ?>">
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid var(--admin-borde);margin:2rem 0;">

                <h3 style="margin-bottom:1rem;font-size:1.1rem;">Redes Sociales</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Facebook</label>
                        <input type="url" name="facebook_url" value="<?= h($config['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/">
                    </div>
                    <div class="form-group">
                        <label>Instagram</label>
                        <input type="url" name="instagram_url" value="<?= h($config['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/">
                    </div>
                    <div class="form-group">
                        <label>Behance</label>
                        <input type="url" name="behance_url" value="<?= h($config['behance_url'] ?? '') ?>" placeholder="https://behance.net/">
                    </div>
                    <div class="form-group">
                        <label>LinkedIn</label>
                        <input type="url" name="linkedin_url" value="<?= h($config['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/">
                    </div>
                    <div class="form-group">
                        <label>YouTube</label>
                        <input type="url" name="youtube_url" value="<?= h($config['youtube_url'] ?? '') ?>" placeholder="https://youtube.com/">
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid var(--admin-borde);margin:2rem 0;">

                <h3 style="margin-bottom:1rem;font-size:1.1rem;">Colores del sitio</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Color primario</label>
                        <input type="color" name="color_primario" value="<?= h($config['color_primario']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Color secundario</label>
                        <input type="color" name="color_secundario" value="<?= h($config['color_secundario']) ?>">
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid var(--admin-borde);margin:2rem 0;">

                <h3 style="margin-bottom:1rem;font-size:1.1rem;">SEO (Metaetiquetas)</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Meta título</label>
                        <input type="text" name="meta_titulo" value="<?= h($config['meta_titulo']) ?>">
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Meta descripción</label>
                        <textarea name="meta_descripcion" rows="3"><?= h($config['meta_descripcion']) ?></textarea>
                    </div>
                </div>

                <div style="margin-top:2rem;">
                    <button type="submit" class="btn btn-primary">Guardar configuración</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>