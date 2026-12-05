<?php
// ============================================================================
// PORTFOLIO 3D - Admin: Listado de proyectos
// ============================================================================
require_once __DIR__ . '/../config.php';
reqAdmin();

$config = getConfig();
$mensaje = '';
$tipoMensaje = '';

// ---------- Cambiar estado destacado / publicado ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && verificarCsrf($_POST['csrf_token'] ?? '')) {
    $id = (int)($_POST['id'] ?? 0);
    $accion = $_POST['accion'];

    if ($accion === 'destacado') {
        $valor = (int)($_POST['valor'] ?? 0);
        db()->prepare("UPDATE proyectos SET destacado = ? WHERE id = ?")->execute([$valor, $id]);
        $mensaje = 'Estado de destacado actualizado.';
        $tipoMensaje = 'exito';
    } elseif ($accion === 'estado') {
        $valor = $_POST['valor'] ?? 'publicado';
        db()->prepare("UPDATE proyectos SET estado = ? WHERE id = ?")->execute([$valor, $id]);
        $mensaje = 'Estado del proyecto actualizado.';
        $tipoMensaje = 'exito';
    } elseif ($accion === 'eliminar') {
        // Borrar archivos asociados
        $proy = queryOne("SELECT imagen_portada, video_url FROM proyectos WHERE id = ?", [$id]);
        if ($proy) {
            if ($proy['imagen_portada'] && file_exists($proy['imagen_portada'])) @unlink($proy['imagen_portada']);
            if ($proy['video_url'] && strpos($proy['video_url'], BASE_URL . 'uploads/') === 0 && file_exists($proy['video_url'])) @unlink($proy['video_url']);
            // Borrar imágenes de galería
            $imgs = query("SELECT ruta_imagen FROM imagenes_proyecto WHERE proyecto_id = ?", [$id]);
            foreach ($imgs as $im) {
                if ($im['ruta_imagen'] && file_exists($im['ruta_imagen'])) @unlink($im['ruta_imagen']);
            }
        }
        db()->prepare("DELETE FROM proyectos WHERE id = ?")->execute([$id]);
        $mensaje = 'Proyecto eliminado.';
        $tipoMensaje = 'exito';
    }
}

// ---------- Listar proyectos ----------
$proyectos = query("
    SELECT p.*, c.nombre AS categoria_nombre
    FROM proyectos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    ORDER BY p.destacado DESC, p.creada_en DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyectos - Admin - <?= h($config['nombre_sitio']) ?></title>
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
        <h1>Gestión de Proyectos</h1>
        <a href="editar-proyecto.php" class="btn btn-primary">+ Agregar Proyecto</a>
    </div>

    <?php if ($mensaje): ?>
        <div class="alerta alerta-<?= $tipoMensaje ?>"><?= h($mensaje) ?></div>
    <?php endif; ?>

    <div class="seccion">
        <div class="seccion-body">
            <?php if (empty($proyectos)): ?>
                <div class="vacio">No hay proyectos registrados.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Portada</th>
                            <th>Título</th>
                            <th>Categoría</th>
                            <th>Destacado</th>
                            <th>Estado</th>
                            <th>Visitas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proyectos as $p): ?>
                            <tr>
                                <td>
                                    <?php if ($p['imagen_portada']): ?>
                                        <img src="<?= h($p['imagen_portada']) ?>" class="img-miniatura" alt="">
                                    <?php else: ?>
                                        <span style="color:var(--admin-texto-suave);font-size:0.8rem;">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= h($p['titulo']) ?></strong></td>
                                <td><?= h($p['categoria_nombre'] ?? '—') ?></td>
                                <td>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('¿Cambiar estado de destacado?');">
                                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                                        <input type="hidden" name="accion" value="destacado">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <input type="hidden" name="valor" value="<?= $p['destacado'] == 1 ? 0 : 1 ?>">
                                        <button type="submit" class="btn btn-sm <?= $p['destacado'] == 1 ? 'btn-primary' : 'btn-outline' ?>">
                                            <?= $p['destacado'] == 1 ? '✓ Sí' : '○ No' ?>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $p['estado'] == 'publicado' ? 'publicado' : 'borrador' ?>">
                                        <?= ucfirst($p['estado']) ?>
                                    </span>
                                </td>
                                <td><?= $p['visitas'] ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="editar-proyecto.php?id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Editar</a>
                                        <a href="imagenes.php?proyecto=<?= $p['id'] ?>" class="btn btn-outline btn-sm">🖼️ Imágenes</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar este proyecto y sus archivos?');">
                                            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>