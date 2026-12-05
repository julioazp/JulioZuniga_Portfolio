<?php
// ============================================================================
// PORTFOLIO 3D - Configuración y conexión a base de datos
// ============================================================================
declare(strict_types=1);

session_start();

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Cabeceras UTF-8
header('Content-Type: text/html; charset=utf-8');

// Rutas base
define('BASE_PATH', __DIR__);
define('BASE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']));
define('UPLOADS_DIR', BASE_PATH . '/uploads');
define('UPLOADS_URL', BASE_URL . '/uploads');
define('IMAGES_DIR', UPLOADS_DIR . '/images');
define('IMAGES_URL', UPLOADS_URL . '/images');
define('VIDEOS_DIR', UPLOADS_DIR . '/videos');
define('VIDEOS_URL', UPLOADS_URL . '/videos');

// Crear carpetas de subida si no existen
foreach ([IMAGES_DIR, VIDEOS_DIR] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// ============================================================================
// CONFIGURACIÓN DE BASE DE DATOS (cPanel / MySQL)
// ============================================================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfolio_3d');
define('DB_USER', 'tu_usuario_de_cpanel');   // <-- Cambiar en cPanel
define('DB_PASS', 'tu_contraseña_de_cpanel'); // <-- Cambiar en cPanel
define('DB_CHARSET', 'utf8mb4');

/**
 * Conexión PDO a MySQL
 */
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die('Error de conexión a la base de datos: ' . htmlspecialchars($e->getMessage()));
        }
    }
    return $pdo;
}

/**
 * Ejecutar consulta y devolver todos los resultados
 */
function query(string $sql, array $params = []): array {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Ejecutar consulta y devolver una fila
 */
function queryOne(string $sql, array $params = []): ?array {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch() ?: null;
}

/**
 * Ejecutar consulta y devolver el último ID insertado
 */
function insert(string $sql, array $params = []): int {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) db()->lastInsertId();
}

/**
 * Sanitizar salida HTML
 */
function h(?string $s): string {
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Obtener configuración del sitio (tabla configuracion)
 */
function getConfig(): array {
    $row = queryOne("SELECT * FROM configuracion LIMIT 1");
    if (!$row) {
        return [
            'nombre_sitio' => 'Mi Portfolio 3D',
            'titular_hero' => 'Renders 3D · Animación · Productos',
            'subtitulo_hero' => 'Proyectos de modelado, renderizado y animación 3D.',
            'texto_sobre' => '',
            'email_contacto' => 'contacto@tudominio.com',
            'facebook_url' => null,
            'instagram_url' => null,
            'behance_url' => null,
            'linkedin_url' => null,
            'youtube_url' => null,
            'color_primario' => '#6366f1',
            'color_secundario' => '#ec4899',
            'meta_titulo' => 'Portfolio 3D - Renders y Animación',
            'meta_descripcion' => 'Portfolio de proyectos 3D.',
        ];
    }
    return $row;
}

/**
 * Verificar si el usuario está autenticado como admin
 */
function esAdmin(): bool {
    return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Requerir autenticación de admin, redirigir al login si no
 */
function reqAdmin(): void {
    if (!esAdmin()) {
        header('Location: ' . BASE_URL . 'admin/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? ''));
        exit;
    }
}

/**
 * Subir archivo (imagen o video) con validación
 * Retorna ['ok'=>true, 'ruta'=>'...', 'url'=>'...'] o ['ok'=>false, 'error'=>'...']
 */
function subirArchivo(array $file, string $tipo = 'imagen'): array {
    $maxImagen = 12 * 1024 * 1024;   // 12 MB
    $maxVideo  = 500 * 1024 * 1024;  // 500 MB

    $extImg = ['jpg','jpeg','png','webp','gif'];
    $extVid = ['mp4','webm','mov','m4v'];

    if ($tipo === 'imagen') {
        $permitidas = $extImg;
        $max = $maxImagen;
        $dir = IMAGES_DIR;
        $url = IMAGES_URL;
    } else {
        $permitidas = $extVid;
        $max = $maxVideo;
        $dir = VIDEOS_DIR;
        $url = VIDEOS_URL;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Error al subir el archivo (código ' . $file['error'] . ').'];
    }

    $nombreOriginal = pathinfo($file['name'], PATHINFO_FILENAME);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $permitidas, true)) {
        return ['ok' => false, 'error' => 'Extensión no permitida. Usa: ' . implode(', ', $permitidas)];
    }

    if ($file['size'] > $max) {
        return ['ok' => false, 'error' => 'El archivo excede el tamaño máximo permitido.'];
    }

    // Validar que sea realmente el tipo que dice ser (imagen)
    if ($tipo === 'imagen') {
        $info = getimagesize($file['tmp_name']);
        if ($info === false) {
            return ['ok' => false, 'error' => 'El archivo no es una imagen válida.'];
        }
    }

    $nombreArchivo = uniqid('arch_', true) . '.' . $ext;
    $destino = $dir . DIRECTORY_SEPARATOR . $nombreArchivo;

    if (!move_uploaded_file($file['tmp_name'], $destino)) {
        return ['ok' => false, 'error' => 'No se pudo guardar el archivo en el servidor.'];
    }

    // Permisos seguros
    @chmod($destino, 0644);

    return [
        'ok' => true,
        'ruta' => $destino,
        'url'  => $url . '/' . $nombreArchivo,
        'nombre' => $nombreArchivo,
    ];
}

/**
 * Generar slug amigable
 */
function slugify(string $texto): string {
    $slug = mb_strtolower($texto, 'UTF-8');
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug ?: 'proyecto';
}

/**
 * CSRF token
 */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verificarCsrf(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}