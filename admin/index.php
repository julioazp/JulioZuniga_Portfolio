<?php
// ============================================================================
// PORTFOLIO 3D - Admin: Dashboard
// ============================================================================
require_once __DIR__ . '/../config.php';
reqAdmin();

$config = getConfig();
$totalProyectos = (int) queryOne("SELECT COUNT(*) AS c FROM proyectos")['c'];
$totalDestacados = (int) queryOne("SELECT COUNT(*) AS c FROM proyectos WHERE destacado = 1")['c'];
$totalCategorias = (int) queryOne("SELECT COUNT(*) AS c FROM categorias")['c'];
$totalMensajes = (int) queryOne("SELECT COUNT(*) AS c FROM mensajes_contacto")['c'];
$mensajesNoLeidos = (int) queryOne("SELECT COUNT(*) AS c FROM mensajes_contacto WHERE leido = 0")['c'];
$proyectosRecientes = query("
    SELECT p.*, c.nombre AS categoria_nombre
    FROM proyectos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    ORDER BY p.creada_en DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= h($config['nombre_sitio']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>admin/css/admin.css?v=1.0">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <span>●</span> Portfolio 3D
    </div>
    <nav class="sidebar-nav">
        <a href="index.php" class="activo">📊 Dashboard</a>
        <a href="proyectos.php">🎬 Proyectos</a>
        <a href="configuracion.php">⚙️ Configuración</a>
        <a href="mensajes.php">📩 Mensajes (<?= $mensajesNoLeidos ?>)</a>
        <a href="logout.php">🚪 Cerrar sesión</a>
    </nav>
    <div class="sidebar-footer">
        <?= h($_SESSION['admin_usuario'] ?? '') ?> · <?= h($_SESSION['admin_rol'] ?? '') ?>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <h1>Panel de Administración</h1>
        <div class="user-info">
            <span>👤 <?= h($_SESSION['admin_usuario'] ?? '') ?></span>
            <a href="logout.php" style="margin-left:0.75rem;color:var(--admin-texto-suave);">Salir</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="numero"><?= $totalProyectos ?></div>
            <div class="etiqueta">Proyectos totales</div>
        </div>
        <div class="stat-card">
            <div class="numero"><?= $totalDestacados ?></div>
            <div class="etiqueta">Destacados</div>
        </div>
        <div class="stat-card">
            <div class="numero"><?= $totalCategorias ?></div>
            <div class="etiqueta">Categorías</div>
        </div>
        <div class="stat-card">
            <div class="numero" style="color:#dc2626;"><?= $mensajesNoLeidos ?></div>
            <div class="etiqueta">Mensajes nuevos</div>
        </div>
    </div>

    <div class="seccion">
        <div class="seccion-header">
            <h2>Proyectos recientes</h2>
            <a href="proyectos.php" class="btn btn-primary btn-sm">Ver todos</a>
        </div>
        <div class="seccion-body">
            <?php if (empty($proyectosRecientes)): ?>
                <div class="vacio">No hay proyectos aún. <a href="proyectos.php">Agregar primero</a>.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Título</th>
                            <th>Categoría</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proyectosRecientes as $p): ?>
                            <tr>
                                <td>
                                    <?php if ($p['imagen_portada']): ?>
                                        <img src="<?= h($p['imagen_portada']) ?>" class="img-miniatura" alt="">
                                    <?php else: ?>
                                        <span style="color:var(--admin-texto-suave);">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= h($p['titulo']) ?></strong>
                                    <?php if ($p['destacado']): ?>
                                        <span class="badge badge-destacado" style="margin-left:0.5rem;">Destacado</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= h($p['categoria_nombre'] ?? '—') ?></td>
                                <td>
                                    <span class="badge badge-<?= $p['estado'] == 'publicado' ? 'publicado' : 'borrador' ?>">
                                        <?= ucfirst($p['estado']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($p['creada_en'])) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="editar-proyecto.php?id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">Editar</a>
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