// ============================================================
// CONFIGURACIÓN DE SECCIONES Y TÍTULOS (SWAPY)
// ============================================================
const sections = ['inicio', 'intercambios', 'solicitudes', 'denuncias', 'errores', 'perfil'];

const titles = {
    inicio:       'Inicio <span>/ Dashboard</span>',
    intercambios: 'Reporte <span>/ Intercambios</span>',
    solicitudes:  'Solicitudes <span>/ Entrega</span>',
    denuncias:    'Centro <span>/ Denuncias</span>',
    errores:      'Soporte <span>/ Errores Frecuentes</span>',
    perfil:       'Mi <span>/ Perfil</span>',
};

// ============================================================
// 1. NAVEGACIÓN PRINCIPAL
// ============================================================
function go(id) {
    // Ocultar secciones y remover clases activas de la navegación
    sections.forEach(s => {
        document.getElementById('sec-' + s)?.classList.remove('active');
        document.getElementById('nav-' + s)?.classList.remove('active');
    });

    // Activar la sección y el botón correspondiente
    document.getElementById('sec-' + id)?.classList.add('active');
    document.getElementById('nav-' + id)?.classList.add('active');
    
    // Cambiar el título en la barra superior
    const topbarTitle = document.getElementById('topbar-title');
    if (topbarTitle) {
        topbarTitle.innerHTML = titles[id] || id;
    }

    // Cerrar el sidebar automáticamente en pantallas móviles/tablets
    if (window.innerWidth < 900) {
        document.getElementById('sidebar')?.classList.remove('open');
    }
}

function toggleSidebar() {
    document.getElementById('sidebar')?.classList.toggle('open');
}

// ============================================================
// 2. GESTIÓN DE MODALES
// ============================================================
function openModal(id) { 
    document.getElementById(id)?.classList.add('open'); 
}

function closeModal(id) { 
    document.getElementById(id)?.classList.remove('open'); 
}

// Cerrar modales al hacer clic fuera de la caja de contenido (en el fondo oscuro)
document.querySelectorAll('.modal-bg').forEach(m => {
    m.addEventListener('click', e => { 
        if (e.target === m) m.classList.remove('open'); 
    });
});

// Cerrar modales activos al presionar la tecla Escape (ESC)
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-bg.open').forEach(m => m.classList.remove('open'));
    }
});

// ============================================================
// 3. LOGICA DE SOPORTE Y UTILIDADES
// ============================================================

// Buscador dinámico para las tablas de la interfaz
function filtrarTabla(input, tableId) {
    const q = input.value.toLowerCase();
    document.querySelectorAll('#' + tableId + ' tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}function modificarEstadoProducto(idProducto, nuevoEstado) {
    var formData = new FormData();
    formData.append('id_producto', idProducto);
    formData.append('estado', nuevoEstado);

    // Usamos ruta relativa sin PHP para que no te dé el error de consola
    fetch('/producto/cambiarEstado', {
        method: 'POST',
        body: formData
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.ok) {
            alert('¡El producto ahora está: ' + nuevoEstado + '!');
            location.reload(); 
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(function(err) {
        alert('Error de conexión: ' + err.message);
    });
}

// Sistema global de notificaciones emergentes (Toast)
function toastMsg(msg) {
    const t = document.getElementById('toast');
    if (t) {
        t.textContent = msg;
        t.style.opacity = '1';
        t.style.transform = 'translateY(0)';
        
        setTimeout(() => {
            t.style.opacity = '0';
            t.style.transform = 'translateY(80px)';
        }, 2800);
    }
}

// ============================================================
// 4. ANIMACIONES E INICIALIZACIÓN
// ============================================================

// Animación de entrada para las barras de progreso al cargar la app
window.addEventListener('load', () => {
    document.querySelectorAll('.progress-fill').forEach(el => {
        const w = el.style.width;
        el.style.width = '0';
        setTimeout(() => { 
            el.style.width = w; 
        }, 200);
    });
});


// ============================================================
// NOTIFICACIONES (campana del topbar)
// Consulta el servidor cada 20 s: solicitudes de entrega y
// denuncias pendientes. Las vistas se guardan en el navegador.
// ============================================================
(function () {
    const bell = document.querySelector('.topbar-notif');
    if (!bell || !bell.dataset.url) return;

    const URL_NOTIF = bell.dataset.url;
    const CLAVE_VISTAS = 'swapy_emp_notif_vistas';
    const INTERVALO = 20000;

    let items = [];
    let conocidas = null; // ids ya recibidos (para detectar nuevas)

    const leerVistas = () => {
        try { return new Set(JSON.parse(localStorage.getItem(CLAVE_VISTAS) || '[]')); }
        catch (e) { return new Set(); }
    };
    const guardarVistas = (set) => localStorage.setItem(CLAVE_VISTAS, JSON.stringify(Array.from(set).slice(-300)));
    const esc = (t) => String(t == null ? '' : t).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // Estructura del desplegable
    const dot = bell.querySelector('.notif-dot');
    const contador = document.createElement('span');
    contador.className = 'notif-count';
    bell.appendChild(contador);

    const panel = document.createElement('div');
    panel.className = 'notif-panel';
    panel.innerHTML =
        '<div class="notif-head"><strong>Notificaciones</strong>' +
        '<button type="button" class="notif-leer">Marcar todo como leído</button></div>' +
        '<div class="notif-list"><p class="notif-vacio">Cargando…</p></div>';
    bell.appendChild(panel);
    bell.setAttribute('role', 'button');
    bell.setAttribute('tabindex', '0');
    bell.setAttribute('aria-haspopup', 'true');

    const lista = panel.querySelector('.notif-list');

    function formatoFecha(f) {
        if (!f) return '';
        const d = new Date(String(f).replace(' ', 'T'));
        if (isNaN(d)) return f;
        const min = Math.round((Date.now() - d.getTime()) / 60000);
        if (min < 1) return 'Ahora';
        if (min < 60) return 'Hace ' + min + ' min';
        if (min < 1440) return 'Hace ' + Math.round(min / 60) + ' h';
        return d.toLocaleDateString('es-CO', { day: '2-digit', month: '2-digit', year: 'numeric' });
    }

    function pintar() {
        const vistas = leerVistas();
        const sinLeer = items.filter(i => !vistas.has(i.id)).length;

        contador.textContent = sinLeer > 9 ? '9+' : String(sinLeer);
        contador.style.display = sinLeer > 0 ? 'flex' : 'none';
        if (dot) dot.style.display = sinLeer > 0 ? 'block' : 'none';
        bell.title = sinLeer > 0 ? sinLeer + ' notificaciones sin leer' : 'Notificaciones';

        if (!items.length) {
            lista.innerHTML = '<p class="notif-vacio">No tienes notificaciones pendientes.</p>';
            return;
        }
        lista.innerHTML = items.map(i =>
            '<button type="button" class="notif-item' + (vistas.has(i.id) ? '' : ' nueva') + '" data-id="' + esc(i.id) + '" data-seccion="' + esc(i.seccion) + '">' +
                '<span class="notif-ico ' + esc(i.tipo) + '">' + (i.tipo === 'denuncia' ? '🚩' : '🚚') + '</span>' +
                '<span class="notif-txt"><b>' + esc(i.titulo) + '</b><small>' + esc(i.detalle) + '</small>' +
                '<em>' + esc(formatoFecha(i.fecha)) + '</em></span>' +
            '</button>'
        ).join('');
    }

    async function cargar() {
        try {
            const res = await fetch(URL_NOTIF, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, cache: 'no-store' });
            if (!res.ok) return;
            const data = await res.json();
            if (!data || !data.ok) return;
            items = data.items || [];

            // Aviso emergente cuando llega algo nuevo mientras el panel está abierto
            if (conocidas !== null) {
                const vistas = leerVistas();
                const nuevas = items.filter(i => !conocidas.has(i.id) && !vistas.has(i.id));
                if (nuevas.length && typeof toastMsg === 'function') {
                    toastMsg(nuevas.length === 1
                        ? '🔔 ' + nuevas[0].titulo + ': ' + nuevas[0].detalle
                        : '🔔 Tienes ' + nuevas.length + ' notificaciones nuevas');
                }
            }
            conocidas = new Set(items.map(i => i.id));
            pintar();
        } catch (e) { /* sin conexión: se reintenta en el siguiente ciclo */ }
    }

    // Abrir / cerrar
    // Al abrir la campana se quita el numerito (las nuevas siguen resaltadas mientras está abierta)
    function alternarPanel() {
        const abrir = !panel.classList.contains('open');
        panel.classList.toggle('open', abrir);
        if (abrir) {
            const vistas = leerVistas();
            items.forEach(i => vistas.add(i.id));
            guardarVistas(vistas);
            contador.style.display = 'none';
            if (dot) dot.style.display = 'none';
            bell.title = 'Notificaciones';
        } else {
            pintar();
        }
    }
    bell.addEventListener('click', (e) => {
        if (panel.contains(e.target)) return;
        alternarPanel();
    });
    bell.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); alternarPanel(); }
    });
    document.addEventListener('click', (e) => { if (!bell.contains(e.target)) panel.classList.remove('open'); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') panel.classList.remove('open'); });

    // Ir a la sección de la notificación
    lista.addEventListener('click', (e) => {
        const btn = e.target.closest('.notif-item');
        if (!btn) return;
        const vistas = leerVistas();
        vistas.add(btn.dataset.id);
        guardarVistas(vistas);
        panel.classList.remove('open');
        pintar();
        if (typeof go === 'function' && document.getElementById('sec-' + btn.dataset.seccion)) {
            go(btn.dataset.seccion);
        }
    });

    panel.querySelector('.notif-leer').addEventListener('click', () => {
        const vistas = leerVistas();
        items.forEach(i => vistas.add(i.id));
        guardarVistas(vistas);
        pintar();
    });

    cargar();
    setInterval(cargar, INTERVALO);
})();


// ============================================================
// NUMERITOS DEL MENÚ LATERAL
// Al hacer clic en una sección se oculta su numerito. Vuelve a
// aparecer solo si el número sube (llegó algo nuevo).
// ============================================================
(function () {
    const CLAVE = 'swapy_emp_badges_vistos';
    let vistos = {};
    try { vistos = JSON.parse(localStorage.getItem(CLAVE) || '{}'); } catch (e) { vistos = {}; }

    document.querySelectorAll('.nav-item').forEach(item => {
        const badge = item.querySelector('.nav-badge');
        if (!badge || !item.id) return;
        const valor = parseInt(badge.textContent, 10) || 0;

        if (valor <= 0 || (vistos[item.id] !== undefined && valor <= vistos[item.id])) {
            badge.style.display = 'none';
        }

        item.addEventListener('click', () => {
            badge.style.display = 'none';
            vistos[item.id] = valor;
            localStorage.setItem(CLAVE, JSON.stringify(vistos));
        });
    });
})();
