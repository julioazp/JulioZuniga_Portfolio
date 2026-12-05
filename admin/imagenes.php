<?php
// ============================================================================
// PORTFOLIO 3D - Admin: Galería de imágenes de un proyecto
// ============================================================================
require_once __DIR__ . '/../config.php';
reqAdmin();

$config = getConfig();
$mensaje = '';
$tipoMensaje = 'exito';

$proyectoId = isset($_GET['proyecto']) ? (int)$_GET['proyecto'] : 0;
if (!$proyectoId) {
    header('Location: proyectos.php');
    exit;
}

$proyecto = queryOne("SELECT * FROM proyectos WHERE id = ?", [$proyectoId]);
if (!$proyecto) {
    header('Location: proyectos.php');
    exit;
}

// ---------- Agregar imagen ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $accion = 'agregar_imagen' && verificarCsrf($_POST['csrf_token'] ?? '')) {
    if (!empty($_FILES['imagen']['tmp_name'])) {
        $subida = subirArchivo($_FILES['imagen'], 'imagen');
        if ($subida['ok']) {
            $orden = (int) queryOne("SELECT COALESCE(MAX(orden),0)+1 AS s FROM imagenes_proyecto WHERE proyecto_id = ?", [$proyectoId])['s'];
            db()->prepare("INSERT INTO imagenes_proyecto (proyecto_id, ruta_imagen, titulo, orden) VALUES (?, ?, ?, ?)")
                ->execute([$proyectoId, $subida['ruta'], trim($_POST['titulo_imagen'] ?? ''), $orden]);
            $mensaje = 'Imagen agregada a la galería.';
        } else {
            $mensaje = $subida['error'];
            $tipoMensaje = 'error';
        }
    } else {
        $mensaje = 'Selecciona una imagen.';
        $tipoMensaje = 'error';
    }
}

// ---------- Eliminar imagen de galería ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'eliminar_imagen' && verificarCsrf($_POST['csrf_token'] ?? '')) {
    $imgId = (int)($_POST['imagen_id'] ?? 0);
    $img = queryOne("SELECT ruta_imagen FROM imagenes_proyecto WHERE id = ? AND proyecto_id = ?", [$imgId, $proyectoId]);
    if ($img) {
        if ($img['ruta_imagen'] && file_exists($img['ruta_imagen'])) @unlink($img['ruta_imagen']);
        db()->prepare("DELETE FROM imagenes_proyecto WHERE id = ?")->execute([$imgId]);
        $mensaje = 'Imagen eliminada.';
        $tipoMensaje = 'exito';
    }
}

// ---------- Reordenar ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'reordenar' && verificarCsrf($_POST['csrf_token'] ?? '')) {
    $orden = $_POST['orden'] ?? [];
    foreach ($orden as $pos => $id) {
        db()->prepare("UPDATE imagenes_proyecto SET orden = ? WHERE id = ? AND proyecto_id = ?")->execute([$pos, $id, $proyectoId]);
    }
    $mensaje = 'Orden actualizado.';
    $tipoMensaje = 'exito';
}

$imagenes = query("SELECT * FROM imagenes_proyecto WHERE proyecto_id = ? ORDER BY orden ASC, id ASC", [$proyectoId]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería - Admin - <?= h($config['nombre_sitio']) ?></title>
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
        <a href="configuracion.php">⚙️ Configuración</a>
        <a href="mensajes.php">📩 Mensajes</a>
        <a href="logout.php">🚪 Cerrar sesión</a>
    </nav>
    <div class="sidebar-footer"><?= h($_SESSION['admin_usuario'] ?? '') ?></div>
</div>

<div class="main">
    <div class="topbar">
        <h1>Galería de Imágenes</h1>
        <a href="editar-proyecto.php?id=<?= $proyectoId ?>" class="btn btn-outline">← Volver al proyecto</a>
    </div>

    <div style="max-width:600px;margin-bottom:1rem;background:#eff6ff;border:1px solid #bfdbfe;padding:1rem;border-radius:6px;font-size:0.9rem;color:#1e40af;">
        Proyecto: <strong><?= h($proyecto['titulo']) ?></strong>
    </div>

    <?php if ($mensaje): ?>
        <div class="alerta alerta-<?= $tipoMensaje ?>"><?= h($mensaje) ?></div>
    <?php endif; ?>

    <div class="seccion">
        <div class="seccion-header">
            <h2>Imágenes de la galería</h2>
        </div>
        <div class="seccion-body">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                <input type="hidden" name="accion" value="agregar_imagen">
                <div class="form-group">
                    <label>Nueva imagen</label>
                    <div class="upload-area" onclick="document.getElementById('input-img').click();">
                        <input type="file" id="input-img" name="imagen" accept="image/*">
                        <div class="upload-label">📷 Subir imagen a la galería</div>
                    </div>
                    <div class="form-group" style="margin-top:0.5rem;">
                        <label>Título (opcional)</label>
                        <input type="text" name="titulo_imagen" placeholder="Título de la imagen">
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top:1rem;">Agregar a la galería</button>
                </div>
            </form>

            <?php if (empty($imagenes)): ?>
                <div class="vacio">No hay imágenes en la galería aún.</div>
            <?php else: ?>
                <form method="POST" id="form-reordenar">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <input type="hidden" name="accion" value="reordenar">
                    <div class="upload-preview" id="lista-ordenable" style="padding:1rem;background:#f8fafc;border:1px solid var(--admin-borde);border-radius:6px;">
                        <?php foreach ($imagenes as $img): ?>
                            <div class="preview-item" style="position:relative;width:140px;height:140px;margin-right:1rem;display:inline-block;">
                                <img src="<?= h($img['ruta_imagen']) ?>" alt="<?= h($img['titulo'] ?? '') ?>">
                                <input type="hidden" name="orden[<?= $img['id'] ?>]" value="<?= $img['orden'] ?>">
                                <div style="position:absolute;top:4px;left:4px;right:4px;bottom:4px;background:rgba(0,0,0,0.4);color:#fff;font-size:0.75rem;padding:4px;border-radius:4px;pointer-events:none;">
                                    Orden: <?= $img['orden'] + 1 ?>
                                </div>
                                <form method="POST" style="display:block;" onsubmit="return confirm('¿Eliminar esta imagen?');" style="position:absolute;top:4px;right:4px;">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                                    <input type="hidden" name="accion" value="eliminar_imagen">
                                    <input type="hidden" name="imagen_id" value="<?= $img['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding:0.35rem;font-size:0.75rem;">Eliminar</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-top:1rem;">
                        <button type="submit" class="btn btn-primary btn-sm">Guardar orden</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Arrastre sencillo para reordenar (visual) - el orden se guarda al hacer clic en "Guardar orden"
const lista = document.getElementById('lista-ordenable');
if (lista) {
    let arrastrando = null;
    lista.querySelectorAll('.preview-item').forEach(item => {
        item.draggable = true;
        item.addEventListener('dragstart', e => { arrastrando = item; e.dataTransfer.effectAllowed = 'move'; });
        item.addEventListener('dragover', e => { e.preventDefault(); });
        item.addEventListener('drop', e => {
            e.preventDefault();
            if (arrastrando && arrastrando !== item) {
                lista.insertBefore(arrastrando, item);
                actualizarInputs();
            }
        });
    });
}

function actualizarInputs() {
    const inputs = lista.querySelectorAll('input[name^="orden["]');
    inputs.forEach((input, i) => { input.value = i; });
}
</script>

</body>
</html>