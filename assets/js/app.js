/* ============================================================================
   PORTFOLIO 3D - Script público
   ============================================================================ */

document.addEventListener('DOMContentLoaded', () => {
    initNav();
    initFiltros();
    initLightbox();
    initFormulario();
    animarAlScroll();
});

/* ---------- Menú móvil ---------- */
function initNav() {
    const toggle = document.querySelector('.nav-toggle');
    const links = document.querySelector('.nav-links');
    if (toggle && links) {
        toggle.addEventListener('click', () => {
            links.classList.toggle('abierto');
        });
        // Cerrar al hacer clic en un enlace
        links.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => links.classList.remove('abierto'));
        });
    }
}

/* ---------- Filtros por categoría ---------- */
function initFiltros() {
    const btns = document.querySelectorAll('.filtro-btn');
    const tarjetas = document.querySelectorAll('.tarjeta-proyecto');

    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filtro = btn.dataset.categoria;

            // Activar botón
            btns.forEach(b => b.classList.remove('activo'));
            btn.classList.add('activo');

            // Filtrar tarjetas
            tarjetas.forEach(t => {
                const cat = t.dataset.categoria;
                if (filtro === 'todos' || cat === filtro) {
                    t.style.display = 'block';
                    setTimeout(() => t.style.opacity = '1', 50);
                } else {
                    t.style.opacity = '0';
                    setTimeout(() => t.style.display = 'none', 300);
                }
            });
        });
    });
}

/* ---------- Lightbox de imágenes ---------- */
function initLightbox() {
    const lightbox = document.getElementById('lightbox');
    const imgLightbox = document.getElementById('img-lightbox');
    const cerrar = document.getElementById('cerrar-lightbox');

    if (!lightbox || !imgLightbox || !cerrar) return;

    // Abrir al hacer clic en una imagen de galería
    document.querySelectorAll('.galeria-item img').forEach(img => {
        img.addEventListener('click', () => {
            imgLightbox.src = img.src;
            lightbox.classList.add('abierto');
            document.body.style.overflow = 'hidden';
        });
    });

    function cerrarLightbox() {
        lightbox.classList.remove('abierto');
        document.body.style.overflow = '';
    }

    cerrar.addEventListener('click', cerrarLightbox);
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) cerrarLightbox();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') cerrarLightbox();
    });
}

/* ---------- Formulario de contacto ---------- */
function initFormulario() {
    const form = document.getElementById('form-contacto');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        const textoOriginal = btn.textContent;

        btn.textContent = 'Enviando...';
        btn.disabled = true;

        const formData = new FormData(form);

        try {
            const respuesta = await fetch('contacto.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const datos = await respuesta.json();

            if (datos.ok) {
                mostrarMensaje(form, '¡Mensaje enviado con éxito! Te responderé pronto.', 'exito');
                form.reset();
            } else {
                mostrarMensaje(form, datos.error || 'Error al enviar el mensaje.', 'error');
            }
        } catch (err) {
            mostrarMensaje(form, 'Error de conexión. Intenta de nuevo.', 'error');
        } finally {
            btn.textContent = textoOriginal;
            btn.disabled = false;
        }
    });
}

function mostrarMensaje(form, texto, tipo) {
    // Quitar mensaje previo
    const previo = form.querySelector('.mensaje-exito, .mensaje-error');
    if (previo) previo.remove();

    const div = document.createElement('div');
    div.className = tipo === 'exito' ? 'mensaje-exito' : 'mensaje-error';
    div.textContent = texto;
    form.insertAdjacentElement('beforebegin', div);

    setTimeout(() => div.remove(), 5000);
}

/* ---------- Animación al hacer scroll ---------- */
function animarAlScroll() {
    const observer = new IntersectionObserver((entradas) => {
        entradas.forEach(entrada => {
            if (entrada.isIntersecting) {
                entrada.target.classList.add('visible');
                observer.unobserve(entrada.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.tarjeta-proyecto, .sobre-imagen, .formulario-contacto').forEach(el => {
        el.classList.add('reveal');
        observer.observe(el);
    });
}

// Clase para animación CSS (se añade vía JS para evitar depender de más CSS)
const style = document.createElement('style');
style.textContent = `
    .reveal { opacity: 0; transform: translateY(30px); transition: all 0.6s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }
`;
document.head.appendChild(style);