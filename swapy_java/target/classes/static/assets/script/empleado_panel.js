// ---------- Navegación entre secciones (SPA simple, sin recargar) ----------
const TITULOS = {
    inicio: 'Inicio / Dashboard',
    intercambios: 'Reporte / Intercambios',
    reportes: 'Gestión / Reportes',
    solicitudes: 'Logística / Solicitudes de Entrega',
    entregas: 'Logística / Mis Entregas',
    denuncias: 'Seguridad / Denuncias',
    empleados: 'Administración / Empleados',
    errores: 'Soporte / Errores Frecuentes',
    perfil: 'Mi cuenta / Perfil'
};

function go(seccion) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.getElementById('sec-' + seccion).classList.add('active');
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('nav-' + seccion).classList.add('active');
    document.getElementById('topbar-title').innerHTML =
        seccion.charAt(0).toUpperCase() + seccion.slice(1) + ' <span>/ ' + (TITULOS[seccion] || '') + '</span>';
    if (window.innerWidth <= 980) document.getElementById('sidebar').classList.remove('open');
}

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}

function toggleError(header) {
    const body = header.nextElementSibling;
    const arrow = header.querySelector('.err-arrow');
    const open = body.style.display === 'block';
    body.style.display = open ? 'none' : 'block';
    if (arrow) arrow.style.transform = open ? 'rotate(0deg)' : 'rotate(180deg)';
}

function filtrarTabla(input, tablaId) {
    const filtro = input.value.toLowerCase();
    const filas = document.querySelectorAll('#' + tablaId + ' tbody tr');
    filas.forEach(fila => {
        fila.style.display = fila.textContent.toLowerCase().includes(filtro) ? '' : 'none';
    });
}

function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

let toastTimer;
function toastMsg(msg) {
    const toast = document.getElementById('toast');
    toast.textContent = msg;
    toast.style.transform = 'translateY(0)';
    toast.style.opacity = '1';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.style.transform = 'translateY(80px)';
        toast.style.opacity = '0';
    }, 2600);
}

// ---------- Helper genérico para llamar a la API del panel ----------
async function apiCall(method, url, body) {
    const res = await fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: body ? JSON.stringify(body) : undefined
    });
    if (res.status === 401) {
        toastMsg('Tu sesión expiró, vuelve a iniciar sesión.');
        setTimeout(() => window.location.href = '/spempleados', 1200);
        throw new Error('No autenticado');
    }
    const data = await res.json().catch(() => ({}));
    if (!res.ok || data.ok === false) {
        throw new Error(data.error || 'Ocurrió un error, intenta de nuevo.');
    }
    return data;
}
async function apiPost(url, body) { return apiCall('POST', url, body); }

function recargar() { setTimeout(() => window.location.reload(), 700); }

// ---------- Solicitudes de entrega (por asignar) ----------
async function aceptarSolicitud(id) {
    try {
        await apiPost(`/api/empleado/solicitudes-entrega/${id}/aceptar`);
        toastMsg('Solicitud aceptada ✓ Revisa "Mis Entregas"');
        recargar();
    } catch (e) { toastMsg(e.message); }
}

async function rechazarSolicitud(id) {
    try {
        await apiPost(`/api/empleado/solicitudes-entrega/${id}/rechazar`);
        toastMsg('Solicitud rechazada');
        recargar();
    } catch (e) { toastMsg(e.message); }
}

// ---------- Mis entregas (flujo de entrega física) ----------
async function marcarEnRuta(id) {
    try {
        await apiPost(`/api/empleado/solicitudes-entrega/${id}/en-ruta`);
        toastMsg('Recogido — en camino al destino 🚚');
        recargar();
    } catch (e) { toastMsg(e.message); }
}

async function marcarEntregada(id) {
    try {
        await apiPost(`/api/empleado/solicitudes-entrega/${id}/entregada`);
        toastMsg('Entrega confirmada ✓');
        recargar();
    } catch (e) { toastMsg(e.message); }
}

async function intentoFallido(id) {
    try {
        const data = await apiPost(`/api/empleado/solicitudes-entrega/${id}/intento-fallido`);
        toastMsg(data.estado === 'Fallida'
            ? 'Entrega marcada como fallida tras 3 intentos'
            : 'Intento registrado, se reagendará automáticamente');
        recargar();
    } catch (e) { toastMsg(e.message); }
}

// ---------- Denuncias ----------
let denunciaActualId = null;

document.addEventListener('click', (ev) => {
    const btn = ev.target.closest('.abrir-denuncia');
    if (!btn) return;
    denunciaActualId = btn.dataset.id;
    document.getElementById('denuncia-titulo').textContent = `Denuncia #${denunciaActualId} — ${btn.dataset.tipo}`;
    document.getElementById('denuncia-desc').value = btn.dataset.desc;
    document.getElementById('denuncia-respuesta').value = '';
    openModal('modal-denuncia');
});

async function enviarRespuestaDenuncia() {
    const respuesta = document.getElementById('denuncia-respuesta').value.trim();
    if (!respuesta) { toastMsg('Escribe una respuesta antes de enviar.'); return; }
    try {
        await apiPost(`/api/empleado/denuncias/${denunciaActualId}/responder`, { respuesta });
        closeModal('modal-denuncia');
        toastMsg('Respuesta enviada ✓');
        recargar();
    } catch (e) { toastMsg(e.message); }
}

async function resolverDenunciaDesdeModal() {
    try {
        await apiPost(`/api/empleado/denuncias/${denunciaActualId}/resolver`);
        closeModal('modal-denuncia');
        toastMsg('Denuncia marcada como resuelta ✓');
        recargar();
    } catch (e) { toastMsg(e.message); }
}

async function resolverDenuncia(id) {
    try {
        await apiPost(`/api/empleado/denuncias/${id}/resolver`);
        toastMsg('Denuncia marcada como resuelta ✓');
        recargar();
    } catch (e) { toastMsg(e.message); }
}

// ---------- Perfil ----------
async function guardarPerfil() {
    const body = {
        nombreCompleto: document.getElementById('p-nombre').value.trim(),
        correo: document.getElementById('p-correo').value.trim(),
        telefono: document.getElementById('p-telefono').value.trim(),
        ciudad: document.getElementById('p-ciudad').value.trim(),
        medioTransporte: document.getElementById('p-transporte').value.trim()
    };
    try {
        await apiPost('/api/empleado/perfil/actualizar', body);
        toastMsg('Cambios guardados correctamente ✓');
    } catch (e) { toastMsg(e.message); }
}

async function cambiarContrasena() {
    const actual = document.getElementById('pw-actual').value;
    const nueva = document.getElementById('pw-nueva').value;
    if (!nueva || nueva.length < 8) { toastMsg('La nueva contraseña debe tener mínimo 8 caracteres.'); return; }
    try {
        await apiPost('/api/empleado/perfil/cambiar-contrasena', { actual, nueva });
        toastMsg('Contraseña actualizada ✓');
        document.getElementById('pw-actual').value = '';
        document.getElementById('pw-nueva').value = '';
    } catch (e) { toastMsg(e.message); }
}

// ---------- CRUD Empleados ----------
function abrirNuevoEmpleado() {
    document.getElementById('empleado-modal-titulo').textContent = 'Nuevo Empleado';
    document.getElementById('empleado-id').value = '';
    document.getElementById('empleado-numdoc').value = '';
    document.getElementById('empleado-numdoc').disabled = false;
    document.getElementById('empleado-tipo-doc').disabled = false;
    document.getElementById('empleado-pnombre').value = '';
    document.getElementById('empleado-snombre').value = '';
    document.getElementById('empleado-papellido').value = '';
    document.getElementById('empleado-sapellido').value = '';
    document.getElementById('empleado-correo').value = '';
    document.getElementById('empleado-contrasena').value = '';
    document.getElementById('empleado-pass-group').style.display = '';
    openModal('modal-empleado');
}

document.addEventListener('click', (ev) => {
    const btn = ev.target.closest('.editar-empleado');
    if (!btn) return;
    document.getElementById('empleado-modal-titulo').textContent = `Editar Empleado #${btn.dataset.id}`;
    document.getElementById('empleado-id').value = btn.dataset.id;
    document.getElementById('empleado-numdoc').value = btn.dataset.id;
    document.getElementById('empleado-numdoc').disabled = true; // el documento es la llave, no se edita
    document.getElementById('empleado-tipo-doc').disabled = true;
    document.getElementById('empleado-pnombre').value = btn.dataset.pnombre || '';
    document.getElementById('empleado-snombre').value = btn.dataset.snombre || '';
    document.getElementById('empleado-papellido').value = btn.dataset.papellido || '';
    document.getElementById('empleado-sapellido').value = btn.dataset.sapellido || '';
    document.getElementById('empleado-correo').value = btn.dataset.correo || '';
    document.getElementById('empleado-pass-group').style.display = 'none'; // la contraseña se cambia desde "Mi perfil"
    openModal('modal-empleado');
});

async function guardarEmpleado() {
    const id = document.getElementById('empleado-id').value;
    const body = {
        idTipoDoc: document.getElementById('empleado-tipo-doc').value,
        numeroDocumento: document.getElementById('empleado-numdoc').value,
        primerNombre: document.getElementById('empleado-pnombre').value.trim(),
        segundoNombre: document.getElementById('empleado-snombre').value.trim(),
        primerApellido: document.getElementById('empleado-papellido').value.trim(),
        segundoApellido: document.getElementById('empleado-sapellido').value.trim(),
        correo: document.getElementById('empleado-correo').value.trim(),
        contrasena: document.getElementById('empleado-contrasena').value
    };
    if (!body.primerNombre || !body.primerApellido || !body.correo) {
        toastMsg('Nombre, apellido y correo son obligatorios.'); return;
    }
    try {
        if (id) {
            await apiCall('PUT', `/api/empleado/gestion/${id}`, body);
            toastMsg('Empleado actualizado ✓');
        } else {
            if (!body.numeroDocumento || !body.contrasena || body.contrasena.length < 8) {
                toastMsg('Documento y contraseña (mínimo 8 caracteres) son obligatorios.'); return;
            }
            await apiPost('/api/empleado/gestion', body);
            toastMsg('Empleado creado correctamente ✓');
        }
        closeModal('modal-empleado');
        recargar();
    } catch (e) { toastMsg(e.message); }
}

async function eliminarEmpleado(id) {
    if (!confirm(`¿Eliminar al empleado #${id}? Esta acción no se puede deshacer.`)) return;
    try {
        await apiCall('DELETE', `/api/empleado/gestion/${id}`);
        toastMsg('Empleado eliminado');
        recargar();
    } catch (e) { toastMsg(e.message); }
}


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
