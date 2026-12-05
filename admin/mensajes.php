<?php
// ============================================================================
// PORTFOLIO 3D - Admin: Mensajes de contacto
// ============================================================================
require_once __DIR__ . '/../config.php';
reqAdmin();

$config = getConfig();
$mensaje = '';
$tipoMensaje = 'exito';

// Marcar como leído
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'leer' && verificarCsrf($_POST['csrf_token'] ?? '')) {
    $id = (int)($_POST['id'] ?? 0);
    db()->prepare("UPDATE mensajes_contacto SET leido = 1 WHERE id = ?")->execute([$id]);
    $mensaje = 'Mensaje marcado como leído.';
}

// Eliminar mensaje
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'eliminar' && verificarCsrf($_POST['csrf_token'] ?? '')) {
    $id = (int)($_POST['id'] ?? 0);
    db()->prepare("DELETE FROM mensajes_contacto WHERE id = ?")->execute([$id]);
    $mensaje = 'Mensaje eliminado.';
}

$mensajes = query("SELECT * FROM mensajes_contacto ORDER BY creada_en DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajes - Admin - <?= h($config['nombre_sitio']) ?></title>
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
        <a href="mensajes.php" class="activo">📩 Mensajes</a>
        <a href="logout.php">🚪 Cerrar sesión</a>
    </nav>
    <div class="sidebar-footer"><?= h($_SESSION['admin_usuario'] ?? '') ?></div>
</div>

<div class="main">
    <div class="topbar">
        <h1>Mensajes de Contacto</h1>
    </div>

    <?php if ($mensaje): ?>
        <div class="alerta alerta-<?= $tipoMensaje ?>"><?= h($mensaje) ?></div>
    <?php endif; ?>

    <div class="seccion">
        <div class="seccion-body">
            <?php if (empty($mensajes)): ?>
                <div class="vacio">No hay mensajes aún.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Asunto</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mensajes as $m): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($m['creada_en'])) ?></td>
                                <td><strong><?= h($m['nombre']) ?></strong></td>
                                <td><?= h($m['email']) ?></td>
                                <td><?= h($m['asunto']) ?></td>
                                <td>
                                    <span class="badge <?= $m['leido'] == 1 ? 'badge-publicado' : 'badge-destacado' ?>">
                                        <?= $m['leido'] == 1 ? 'Leído' : 'Nuevo' ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('<?= $m['leido'] == 1 ? '¿Marcar como no leído?' : '¿Marcar como leído?'; ?>');">
                                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                                        <input type="hidden" name="accion" value="leer">
                                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline"><?= $m['leido'] == 1 ? 'No leído' : 'Leído' ?></button>
                                    </form>
                                    <form method="POST" style="display:inline;margin-left:0.5rem;" onsubmit="return confirm('¿Eliminar este mensaje?');">
                                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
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