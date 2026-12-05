<?php
// ============================================================================
// PORTFOLIO 3D - Admin: Agregar / Editar proyecto
// ============================================================================
require_once __DIR__ . '/../config.php';
reqAdmin();

$config = getConfig();
$mensaje = '';
$tipoMensaje = 'exito';
$editar = false;
$proyecto = [
    'id' => '', 'titulo' => '', 'slug' => '', 'descripcion' => '', 'descripcion_corta' => '',
    'categoria_id' => '', 'imagen_portada' => '', 'video_url' => '', 'tipo_video' => 'ninguno',
    'cliente' => '', 'fecha_proyecto' => '', 'destacado' => 0, 'estado' => 'publicado'
];

$categorias = query("SELECT * FROM categorias ORDER BY orden ASC, nombre ASC");

// ---------- Cargar proyecto si es edición ----------
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $proyecto = queryOne("SELECT * FROM proyectos WHERE id = ?", [$id]);
    if (!$proyecto) {
        header('Location: proyectos.php?msg=noencontrado');
        exit;
    }
    $editar = true;
}

// ---------- Guardar ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verificarCsrf($_POST['csrf_token'] ?? '')) {
    $titulo = trim($_POST['titulo'] ?? '');
    $slug = trim($_POST['slug'] ?? slugify($titulo));
    $descripcion = trim($_POST['descripcion'] ?? '');
    $descripcion_corta = trim($_POST['descripcion_corta'] ?? '');
    $categoria_id = $_POST['categoria_id'] ? (int)$_POST['categoria_id'] : null;
    $cliente = trim($_POST['cliente'] ?? '');
    $fecha_proyecto = $_POST['fecha_proyecto'] ?: null;
    $destacado = isset($_POST['destacado']) ? 1 : 0;
    $estado = $_POST['estado'] ?? 'publicado';
    $tipo_video = $_POST['tipo_video'] ?? 'ninguno';

    // Manejo de imagen de portada (solo si se sube una nueva)
    $imagen_portada = $proyecto['imagen_portada'] ?? '';
    if (!empty($_FILES['imagen_portada']['tmp_name'])) {
        $subida = subirArchivo($_FILES['imagen_portada'], 'imagen');
        if ($subida['ok']) {
            // Borrar anterior si existe
            if ($imagen_portada && file_exists($imagen_portada)) @unlink($imagen_portada);
            $imagen_portada = $subida['ruta'];
        } else {
            $mensaje = $subida['error'];
            $tipoMensaje = 'error';
        }
    }

    // Manejo de video (URL externa o archivo local)
    $video_url = $proyecto['video_url'] ?? '';
    if (!empty($_FILES['video_archivo']['tmp_name'])) {
        $subida = subirArchivo($_FILES['video_archivo'], 'video');
        if ($subida['ok']) {
            if ($video_url && strpos($video_url, BASE_URL . 'uploads/') === 0 && file_exists($video_url)) @unlink($video_url);
            $video_url = $subida['ruta'];
            $tipo_video = 'local';
        } else {
            if (empty($mensaje)) $mensaje = $subida['error'];
            $tipoMensaje = 'error';
        }
    } elseif (!empty($_POST['video_url_externo'])) {
        $video_url = trim($_POST['video_url_externo']);
        // Detectar tipo
        if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) {
            $tipo_video = 'youtube';
            // Extraer ID de YouTube
            if (preg_match('/(?:v=|be\/)([a-zA-Z0-9_-]{11})/', $video_url, $m)) {
                $video_url = $m[1];
            }
        } elseif (strpos($video_url, 'vimeo.com') !== false) {
            $tipo_video = 'vimeo';
            preg_match('/\/(\d+)/', $video_url, $m);
            if (isset($m[1])) $video_url = $m[1];
        } else {
            $tipo_video = 'local';
        }
    } elseif (empty($_POST['video_url_externo']) && empty($_FILES['video_archivo']['tmp_name']) && !$editar) {
        $video_url = '';
        $tipo_video = 'ninguno';
    }

    if (empty($mensaje)) {
        if (!$titulo) {
            $mensaje = 'El título es obligatorio.';
            $tipoMensaje = 'error';
        } elseif (!$slug) {
            $mensaje = 'El slug es obligatorio.';
            $tipoMensaje = 'error';
        } else {
            try {
                if ($editar) {
                    // Verificar que el slug no esté duplicado en otro proyecto
                    $duplicado = queryOne("SELECT id FROM proyectos WHERE slug = ? AND id != ?", [$slug, $proyecto['id']]);
                    if ($duplicado) {
                        $mensaje = 'El slug ya está en uso por otro proyecto.';
                        $tipoMensaje = 'error';
                    } else {
                        db()->prepare("
                            UPDATE proyectos 
                            SET titulo=?, slug=?, descripcion=?, descripcion_corta=?, categoria_id=?,
                                imagen_portada=?, video_url=?, tipo_video=?, cliente=?,
                                fecha_proyecto=?, destacado=?, estado=?
                            WHERE id=?
                        ")->execute([
                            $titulo, $slug, $descripcion, $descripcion_corta, $categoria_id,
                            $imagen_portada, $video_url, $tipo_video, $cliente,
                            $fecha_proyecto, $destacado, $estado, $proyecto['id']
                        ]);
                        $mensaje = 'Proyecto actualizado correctamente.';
                    }
                } else {
                    $duplicado = queryOne("SELECT id FROM proyectos WHERE slug = ?", [$slug]);
                    if ($duplicado) {
                        $mensaje = 'El slug ya está en uso.';
                        $tipoMensaje = 'error';
                    } else {
                        db()->prepare("
                            INSERT INTO proyectos 
                            (titulo, slug, descripcion, descripcion_corta, categoria_id,
                             imagen_portada, video_url, tipo_video, cliente, fecha_proyecto, destacado, estado)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ")->execute([
                            $titulo, $slug, $descripcion, $descripcion_corta, $categoria_id,
                            $imagen_portada, $video_url, $tipo_video, $cliente,
                            $fecha_proyecto, $destacado, $estado
                        ]);
                        $mensaje = 'Proyecto creado correctamente.';
                    }
                }
                if ($tipoMensaje !== 'error') {
                    $tipoMensaje = 'exito';
                    // Recargar para mostrar datos actualizados
                    header('Location: editar-proyecto.php?id=' . ($editar ? $proyecto['id'] : db()->lastInsertId()) . '&saved=1');
                    exit;
                }
            } catch (PDOException $e) {
                $mensaje = 'Error de base de datos: ' . $e->getMessage();
                $tipoMensaje = 'error';
            }
        }
    }
}

// Recargar datos después de guardar si hubo redirect
if (isset($_GET['saved']) && !$editar) {
    $nuevoId = (int)($_GET['id'] ?? 0);
    if ($nuevoId) {
        $proyecto = queryOne("SELECT * FROM proyectos WHERE id = ?", [$nuevoId]);
        $editar = false;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editar ? 'Editar' : 'Agregar' ?> Proyecto - Admin - <?= h($config['nombre_sitio']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>admin/css/admin.css?v=1.0">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand"><span>●</span> Portfolio 3D</div>
    <nav class="sidebar-nav">
        <a href="index.php">📊 Dashboard</a>
        <a href="proyectos.php" class="activo">🎬 Proyectos</a>
        <a href="configuracion.php">⚙️ Configuración</a>
        <a href="mensajes.php">📩 Mensajes</a>
        <a href="logout.php">🚪 Cerrar sesión</a>
    </nav>
    <div class="sidebar-footer"><?= h($_SESSION['admin_usuario'] ?? '') ?></div>
</div>

<div class="main">
    <div class="topbar">
        <h1><?= $editar ? 'Editar Proyecto' : 'Agregar Proyecto' ?></h1>
        <a href="proyectos.php" class="btn btn-outline">← Volver al listado</a>
    </div>

    <?php if ($mensaje): ?>
        <div class="alerta alerta-<?= $tipoMensaje ?>"><?= h($mensaje) ?></div>
    <?php endif; ?>

    <div class="seccion">
        <div class="seccion-body">
            <form method="POST" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Título del proyecto <span style="color:#dc2626;">*</span></label>
                        <input type="text" name="titulo" value="<?= h($proyecto['titulo'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Slug (URL amigable)</label>
                        <input type="text" name="slug" value="<?= h($proyecto['slug'] ?? '') ?>" placeholder="ejemplo-proyecto">
                        <div class="form-note">Se usa en la URL: portfolio.com/proyecto/mi-proyecto</div>
                    </div>
                    <div class="form-group">
                        <label>Categoría</label>
                        <select name="categoria_id">
                            <option value="">Sin categoría</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= (!empty($proyecto['categoria_id']) && $proyecto['categoria_id'] == $cat['id']) ? 'selected' : '' ?>>
                                    <?= h($cat['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cliente</label>
                        <input type="text" name="cliente" value="<?= h($proyecto['cliente'] ?? '') ?>" placeholder="Nombre del cliente">
                    </div>
                    <div class="form-group">
                        <label>Fecha del proyecto</label>
                        <input type="date" name="fecha_proyecto" value="<?= h($proyecto['fecha_proyecto'] ?? '') ?>">
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Descripción corta <span style="color:#dc2626;">*</span></label>
                        <textarea name="descripcion_corta" rows="2" required placeholder="Resumen breve para la tarjeta del proyecto"><?= h($proyecto['descripcion_corta'] ?? '') ?></textarea>
                        <div class="form-note">Se muestra en la tarjeta del listado de proyectos.</div>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Descripción completa</label>
                        <textarea name="descripcion" rows="6" placeholder="Describe el proceso, herramientas usadas y detalles del render"><?= h($proyecto['descripcion'] ?? '') ?></textarea>
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid var(--admin-borde);margin:2rem 0;">

                <div class="form-grid">
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Imagen de portada</label>
                        <div class="upload-area" onclick="document.getElementById('input-portada').click();">
                            <input type="file" id="input-portada" name="imagen_portada" accept="image/*">
                            <div class="upload-label">📷 Seleccionar imagen de portada</div>
                            <div class="form-note">JPG, PNG, WEBP (máx. 12 MB)</div>
                        </div>
                        <?php if (!empty($proyecto['imagen_portada'])): ?>
                            <div style="margin-top:1rem;">
                                <img src="<?= h($proyecto['imagen_portada']) ?>" style="width:100%;max-width:300px;border-radius:6px;border:1px solid var(--admin-borde);">
                                <div style="margin-top:0.5rem;font-size:0.8rem;color:var(--admin-texto-suave);">Actual: <?= basename($proyecto['imagen_portada']) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Video del proyecto</label>
                        <div style="display:flex;flex-direction:column;gap:1rem;">
                            <div style="display:flex;gap:0.5rem;">
                                <label style="flex:1;font-size:0.9rem;font-weight:600;">URL externa (YouTube / Vimeo)</label>
                                <input type="text" name="video_url_externo" value="<?= h($proyecto['tipo_video'] === 'youtube' || $proyecto['tipo_video'] === 'vimeo' ? $proyecto['video_url'] : '') ?>" placeholder="https://youtu.be/... o https://vimeo.com/...">
                            </div>
                            <div style="display:flex;gap:0.5rem;">
                                <label style="flex:1;font-size:0.9rem;font-weight:600;">O subir archivo de video</label>
                                <input type="file" name="video_archivo" accept="video/*">
                            </div>
                            <div style="display:flex;gap:0.5rem;align-items:center;">
                                <label style="font-size:0.9rem;font-weight:600;">Tipo de video</label>
                                <select name="tipo_video" style="flex:1;">
                                    <option value="ninguno" <?= $proyecto['tipo_video'] === 'ninguno' ? 'selected' : '' ?>>Ninguno</option>
                                    <option value="youtube" <?= $proyecto['tipo_video'] === 'youtube' ? 'selected' : '' ?>>YouTube</option>
                                    <option value="vimeo" <?= $proyecto['tipo_video'] === 'vimeo' ? 'selected' : '' ?>>Vimeo</option>
                                    <option value="local" <?= $proyecto['tipo_video'] === 'local' ? 'selected' : '' ?>>Archivo local</option>
                                </select>
                            </div>
                            <?php if (!empty($proyecto['video_url']) && $proyecto['tipo_video'] === 'local'): ?>
                                <div style="margin-top:0.5rem;">
                                    <video class="video-preview" controls>
                                        <source src="<?= h($proyecto['video_url']) ?>" type="video/mp4">
                                    </video>
                                </div>
                            <?php endif; ?>
                            <div class="form-note">YouTube/Vimeo: pega solo el enlace. Archivo local: máx. 500 MB.</div>
                        </div>
                    </div>
                </div>

                <hr style="border:none;border-top:1px solid var(--admin-borde);margin:2rem 0;">

                <div class="form-grid">
                    <div class="form-group checkbox-group">
                        <input type="checkbox" name="destacado" value="1" id="destacado" <?= $proyecto['destacado'] == 1 ? 'checked' : '' ?>>
                        <label for="destacado" style="margin:0;font-weight:600;">Marcar como proyecto destacado (se muestra primero en el portfolio)</label>
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado">
                            <option value="publicado" <?= $proyecto['estado'] === 'publicado' ? 'selected' : '' ?>>Publicado</option>
                            <option value="borrador" <?= $proyecto['estado'] === 'borrador' ? 'selected' : '' ?>>Borrador</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top:2rem;display:flex;gap:1rem;">
                    <button type="submit" class="btn btn-primary"><?= $editar ? 'Guardar cambios' : 'Crear proyecto' ?></button>
                    <a href="proyectos.php" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>