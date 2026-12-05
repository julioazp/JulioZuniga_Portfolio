/* ============================================================================
   PORTFOLIO 3D - Script del panel de administración
   ============================================================================ */
document.addEventListener('DOMContentLoaded', () => {
    // Auto-cerrar alertas después de 5 segundos
    setTimeout(() => {
        document.querySelectorAll('.alerta').forEach(a => {
            a.style.transition = 'opacity 0.5s ease';
            a.style.opacity = '0';
            setTimeout(() => a.remove(), 500);
        });
    }, 5000);

    // Preview de imagen al seleccionar en el formulario de proyecto
    const inputPortada = document.getElementById('input-portada');
    if (inputPortada) {
        inputPortada.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                let prev = document.getElementById('preview-portada');
                if (!prev) {
                    prev = document.createElement('img');
                    prev.id = 'preview-portada';
                    prev.style.cssText = 'margin-top:1rem;width:100%;max-width:300px;border-radius:6px;border:1px solid var(--admin-borde);display:block;';
                    inputPortada.parentNode.appendChild(prev);
                }
                prev.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    // Preview de imagen de galería
    const inputGaleria = document.getElementById('input-img');
    if (inputGaleria) {
        inputGaleria.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                let prev = document.getElementById('preview-galeria');
                if (!prev) {
                    prev = document.createElement('img');
                    prev.id = 'preview-galeria';
                    prev.style.cssText = 'margin-top:1rem;width:100%;max-width:200px;border-radius:6px;border:1px solid var(--admin-borde);display:block;';
                    inputGaleria.parentNode.appendChild(prev);
                }
                prev.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }
});