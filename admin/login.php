<?php
// ============================================================================
// PORTFOLIO 3D - Admin: Login
// ============================================================================
require_once __DIR__ . '/../config.php';

// Si ya está logueado, redirigir al dashboard
if (esAdmin()) {
    header('Location: ' . BASE_URL . 'admin/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$usuario || !$password) {
        $error = 'Usuario y contraseña son requeridos.';
    } else {
        $admin = queryOne("SELECT * FROM usuarios_admin WHERE usuario = ? AND activo = 1 LIMIT 1", [$usuario]);
        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_usuario'] = $admin['usuario'];
            $_SESSION['admin_rol'] = $admin['rol'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            // Actualizar último acceso
            db()->prepare("UPDATE usuarios_admin SET ultimo_acceso = NOW() WHERE id = ?")->execute([$admin['id']]);

            $redirect = $_GET['redirect'] ?? 'index.php';
            // Evitar redirect abierto
            if (strpos($redirect, 'http') === 0) $redirect = 'index.php';
            header('Location: ' . BASE_URL . 'admin/' . $redirect);
            exit;
        } else {
            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - <?= h($config = getConfig()['nombre_sitio'] ?? 'Portfolio 3D') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #0f172a;
            color: #fff;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #1e293b;
            padding: 2.5rem;
            border-radius: 16px;
            border: 1px solid #334155;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 50px -10px rgba(0,0,0,0.5);
        }
        .login-card h2 {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .login-card h2 span { color: #818cf8; }
        .login-card p { color: #94a3b8; margin-bottom: 1.75rem; font-size: 0.95rem; }
        .alerta {
            background: #7f1d1d;
            color: #fecaca;
            padding: 0.85rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            border: 1px solid #991b1b;
        }
        .form-group { margin-bottom: 1.25rem; display: flex; flex-direction: column; gap: 0.5rem; }
        .form-group label { font-size: 0.875rem; font-weight: 600; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.05em; }
        .form-group input {
            padding: 0.85rem;
            border-radius: 8px;
            border: 1px solid #475569;
            background: #0f172a;
            color: #fff;
            font-size: 0.95rem;
            font-family: inherit;
        }
        .form-group input:focus { outline: none; border-color: #818cf8; }
        button.btn-primary {
            width: 100%;
            padding: 0.9rem;
            background: #818cf8;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background 0.2s;
        }
        button.btn-primary:hover { background: #6366f1; }
        .footer-note {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.85rem;
            color: #94a3b8;
        }
        .footer-note code { color: #818cf8; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2><span>●</span> Admin Portfolio 3D</h2>
        <p>Accede al panel de administración para gestionar proyectos, imágenes, videos y textos.</p>

        <?php if ($error): ?>
            <div class="alerta"><?= h($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" required autocomplete="username">
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn-primary">Iniciar sesión</button>
        </form>

        <div class="footer-note">
            Usuario por defecto: <code>admin</code> / <code>admin123</code><br>
            Cambia la contraseña desde el panel tras entrar.
        </div>
    </div>
</body>
</html>