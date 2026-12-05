# 🎨 Portfolio 3D con Panel de Administración

Portfolio web completo para artistas 3D (renders de productos, animación, visualización arquitectónica) con un **cPanel/Administrador** integrado para editar textos, subir imágenes y videos, y gestionar proyectos desde el navegador.

---

## 📁 Estructura del proyecto

```
portfolio-3d/
├── config.php              # Conexión a BD y funciones globales
├── functions.php           # (incluido en config.php)
├── index.php               # Página pública (inicio)
├── proyecto.php            # Detalle de proyecto
├── contacto.php            # Procesa el formulario de contacto (AJAX)
├── 404.php                 # Página de error
├── database.sql            # Esquema de base de datos (importar en phpMyAdmin)
├── .htaccess               # Reglas de Apache / URLs amigables
├── assets/
│   ├── css/style.css       # Estilos públicos
│   ├── js/app.js           # Interactividad pública
│   └── images/             # Imágenes estáticas
├── uploads/
│   ├── images/             # Imágenes subidas (portadas y galería)
│   └── videos/             # Videos subidos
└── admin/                  # Panel de administración
    ├── index.php           # Dashboard
    ├── login.php           # Inicio de sesión
    ├── logout.php          # Cerrar sesión
    ├── proyectos.php       # Listado de proyectos
    ├── editar-proyecto.php # Agregar / editar proyecto
    ├── imagenes.php        # Galería de imágenes por proyecto
    ├── configuracion.php   # Textos, redes, colores, SEO
    ├── mensajes.php        # Mensajes del formulario de contacto
    ├── css/admin.css       # Estilos del admin
    └── js/admin.js         # Scripts del admin
```

---

## 🚀 Instalación en cPanel (Hosting compartido)

### 1. Subir los archivos
Sube todo el contenido de esta carpeta al directorio público de tu hosting (usualmente `public_html`) mediante el **Administrador de Archivos de cPanel** o por FTP.

### 2. Crear la base de datos
1. En cPanel, ve a **Bases de datos MySQL®**.
2. Crea una base de datos (ej. `usuario_portfolio3d`).
3. Crea un usuario de MySQL y una contraseña.
4. Asigna el usuario a la base de datos con todos los privilegios.

### 3. Importar el esquema
1. Ve a **phpMyAdmin** en cPanel.
2. Selecciona tu base de datos nueva.
3. Haz clic en **Importar** y sube el archivo `database.sql`.
4. Esto creará las tablas y un usuario administrador por defecto.

### 4. Configurar credenciales de BD
Edita el archivo `config.php` y actualiza:

```php
define('DB_USER', 'tu_usuario_de_cpanel');
define('DB_PASS', 'tu_contraseña_de_cpanel');
define('DB_NAME', 'nombre_de_tu_base_de_datos');
```

### 5. Permisos de carpeta
Asegúrate de que la carpeta `uploads/` y sus subcarpetas (`images/`, `videos/`) tengan permisos de escritura (generalmente `755` o `777` según tu servidor).

---

## 🔐 Acceso al panel de administración

- URL: `https://tudominio.com/admin/login.php`
- Usuario por defecto: `admin`
- Contraseña por defecto: `admin123`

⚠️ **Cambia la contraseña inmediatamente** después del primer ingreso desde la sección de configuración o directamente en la base de datos.

---

## 🛠️ Qué puedes hacer desde el admin

| Sección | Funciones |
|---------|-----------|
| **Dashboard** | Ver estadísticas rápidas (proyectos, destacados, categorías, mensajes nuevos) |
| **Proyectos** | Listar, agregar, editar y eliminar proyectos. Marcar como destacados o borradores |
| **Editar proyecto** | Título, slug, categoría, cliente, fecha, descripción corta y completa, imagen de portada, video (YouTube/Vimeo/archivo local) |
| **Imágenes** | Subir varias imágenes a la galería de cada proyecto y reordenarlas |
| **Configuración** | Nombre del sitio, textos del hero, "Sobre mí", email, redes sociales, colores primario/secundario, meta SEO |
| **Mensajes** | Ver, marcar como leídos y eliminar mensajes del formulario de contacto |

---

## 🌐 URLs públicas (amigables)

Gracias al `.htaccess`, las URLs son limpias:

- `https://tudominio.com/` — Inicio
- `https://tudominio.com/proyecto/nombre-del-proyecto` — Detalle de un proyecto
- `https://tudominio.com/admin/` — Panel de administración

---

## ✨ Características principales

- ✅ Diseño oscuro moderno, ideal para resaltar renders y animación 3D
- ✅ Totalmente responsive (móvil, tablet, escritorio)
- ✅ Panel de administración protegido con sesión
- ✅ Subida y gestión de imágenes y videos
- ✅ Videos de YouTube, Vimeo o archivos locales (MP4)
- ✅ Galería de imágenes por proyecto con lightbox (ampliar al hacer clic)
- ✅ Filtros por categoría
- ✅ Formulario de contacto con guardado en BD
- ✅ SEO: meta títulos, descripciones, Open Graph
- ✅ URLs amigables (slugs)
- ✅ Protección CSRF y consultas preparadas (SQL injection seguro)

---

## 📬 Soporte

Si tienes dudas al instalar, revisa que:
1. PHP esté activo en tu cPanel (versión 7.4 o superior recomendada).
2. La extensión PDO de MySQL esté habilitada (viene por defecto en casi todos los hosting).
3. El archivo `.htaccess` esté subido (algunos servidores lo ocultan por empezar con punto).
