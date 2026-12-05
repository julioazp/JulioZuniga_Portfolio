-- ============================================================================
// BASE DE DATOS - Portfolio 3D (Renders, Animación, Productos)
// Importar este archivo en phpMyAdmin o desde la consola de MySQL de cPanel
-- ============================================================================

CREATE DATABASE IF NOT EXISTS portfolio_3d CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_3d;

-- --------------------------------------------------------
-- Tabla: configuracion del sitio (textos, redes sociales, colores, etc.)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS configuracion (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_sitio VARCHAR(150) DEFAULT 'Mi Portfolio 3D',
    titular_hero VARCHAR(200) DEFAULT 'Renders 3D · Animación · Productos',
    subtitulo_hero VARCHAR(250) DEFAULT 'Proyectos de modelado, renderizado y animación 3D de alta calidad.',
    texto_sobre TEXT DEFAULT 'Soy artista 3D especializado en renders fotorrealistas, animación de productos y visualización arquitectónica.',
    email_contacto VARCHAR(150) DEFAULT 'contacto@tudominio.com',
    facebook_url VARCHAR(255) DEFAULT NULL,
    instagram_url VARCHAR(255) DEFAULT NULL,
    behance_url VARCHAR(255) DEFAULT NULL,
    linkedin_url VARCHAR(255) DEFAULT NULL,
    youtube_url VARCHAR(255) DEFAULT NULL,
    color_primario VARCHAR(20) DEFAULT '#6366f1',
    color_secundario VARCHAR(20) DEFAULT '#ec4899',
    meta_titulo VARCHAR(200) DEFAULT 'Portfolio 3D - Renders y Animación',
    meta_descripcion VARCHAR(300) DEFAULT 'Portfolio de proyectos 3D: renders de productos, animación y visualización.',
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO configuracion (nombre_sitio, titular_hero, subtitulo_hero, texto_sobre, email_contacto)
VALUES ('Mi Portfolio 3D', 'Renders 3D · Animación · Productos', 'Proyectos de modelado, renderizado y animación 3D de alta calidad.', 'Soy artista 3D especializado en renders fotorrealistas, animación de productos y visualización arquitectónica.', 'contacto@tudominio.com');

-- --------------------------------------------------------
-- Tabla: categorias (Renders de producto, Animación, Arquitectura, etc.)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    color VARCHAR(20) DEFAULT '#6366f1',
    orden INT DEFAULT 0,
    creada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categorias (nombre, slug, color, orden) VALUES
('Renders de Producto', 'renders-producto', '#ef4444', 1),
('Animación 3D', 'animacion-3d', '#10b981', 2),
('Arquitectura e Interiores', 'arquitectura', '#f59e0b', 3),
('Personajes y Criaturas', 'personajes', '#8b5cf6', 4),
('Motion Graphics', 'motion-graphics', '#06b6d4', 5);

-- --------------------------------------------------------
-- Tabla: proyectos (proyectos principales)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS proyectos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    categoria_id INT NULL,
    titulo VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    descripcion TEXT NULL,
    descripcion_corta VARCHAR(300) NULL,
    imagen_portada VARCHAR(255) NULL,
    video_url VARCHAR(255) NULL,       -- URL de YouTube/Vimeo o ruta local
    tipo_video ENUM('ninguno','youtube','vimeo','local') DEFAULT 'ninguno',
    cliente VARCHAR(150) NULL,
    fecha_proyecto DATE NULL,
    destacado TINYINT(1) DEFAULT 0,
    estado ENUM('borrador','publicado') DEFAULT 'publicado',
    visitas INT DEFAULT 0,
    creada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: imagenes_proyecto (galería de imágenes por proyecto)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS imagenes_proyecto (
    id INT PRIMARY KEY AUTO_INCREMENT,
    proyecto_id INT NOT NULL,
    ruta_imagen VARCHAR(255) NOT NULL,
    titulo VARCHAR(150) NULL,
    orden INT DEFAULT 0,
    creada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: usuarios_administradores (acceso al cPanel del portfolio)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios_admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('administrador','editor') DEFAULT 'administrador',
    activo TINYINT(1) DEFAULT 1,
    ultimo_acceso TIMESTAMP NULL DEFAULT NULL,
    creada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuario por defecto: admin / admin123 (cambiar contraseña al entrar)
INSERT INTO usuarios_admin (nombre, email, usuario, password_hash, rol)
VALUES ('Administrador', 'admin@tudominio.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrador');

-- --------------------------------------------------------
-- Tabla: mensajes_contacto (formulario de contacto del sitio)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS mensajes_contacto (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    asunto VARCHAR(200) NOT NULL,
    mensaje TEXT NOT NULL,
    leido TINYINT(1) DEFAULT 0,
    creada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Índices para rendimiento
-- --------------------------------------------------------
CREATE INDEX idx_proyectos_categoria ON proyectos(categoria_id);
CREATE INDEX idx_proyectos_estado ON proyectos(estado);
CREATE INDEX idx_proyectos_destacado ON proyectos(destacado);
CREATE INDEX idx_imagenes_proyecto ON imagenes_proyecto(proyecto_id);