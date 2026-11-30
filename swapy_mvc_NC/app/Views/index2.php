<?php
$session = \Config\Services::session();

if (!$session->get('isLoggedIn')) {
    header("Location: " . base_url('?login_error=acceso'));
    exit();
}

$correoUsuario = $session->get('correo') ?? 'cliente@swapy.com';
$rolUsuario = $session->get('rol') ?? 'Cliente';
$nombreUsuario = $session->get('username') ?? explode('@', $correoUsuario)[0];
$inicial = strtoupper(substr($nombreUsuario, 0, 1));

$productoModel = new \App\Models\ProductoModel();
$categorias = $productoModel->obtenerCategorias();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swapy — Marketplace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/style/index2_style.css') ?>?v=20261129">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar-container">
        <a href="<?= base_url('index2') ?>" class="brand" aria-label="Swapy inicio">swapy<span>.</span></a>
        <div class="menu">
            <a href="<?= base_url('index2') ?>" class="link active">
                <span class="link-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </span>
                <span class="link-title">Inicio</span>
            </a>
            <a href="#" class="link" onclick="openModal(); return false;">
                <span class="link-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
                    </svg>
                </span>
                <span class="link-title">Publicar</span>
            </a>
            <a href="<?= base_url('chat') ?>" class="link">
                <span class="link-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </span>
                <span class="link-title">Mensajes</span>
            </a>
            <a href="<?= base_url('perfil') ?>" class="link">
                <span class="link-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                </span>
                <span class="link-title">Perfil</span>
            </a>
            <?php if (strtolower((string) $rolUsuario) === 'cliente'): ?>
                <a href="<?= base_url('premium') ?>" class="link">
                    <span class="link-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1L3.2 9.4l6.1-.9L12 3z"/>
                        </svg>
                    </span>
                    <span class="link-title">Premium</span>
                </a>
            <?php endif; ?>
            <a href="<?= base_url('auth?accion=logout') ?>" class="link link-out">
                <span class="link-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </span>
                <span class="link-title">Salir</span>
            </a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero-banner">
        <p class="hero-eyebrow">Bienvenido al mercado de intercambios</p>
        <h1 class="hero-title">Intercambia lo que tienes<br>por lo que <span>necesitas</span></h1>
        <p class="hero-subtitle">Miles de productos esperando encontrar un nuevo dueño</p>
        <div class="search-bar">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#8A99AE" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" id="searchInput" placeholder="Buscar celulares, ropa, electrodomésticos…" autocomplete="off">
            <button class="search-btn" onclick="filtrarProductos()">Buscar</button>
        </div>
        <div class="trending" id="trending">
            <span>Lo más buscado:</span>
        </div>
    </section>

    <div class="page">

        <!-- CATEGORÍAS -->
        <div class="section-header">
            <h2 class="section-title">Explorar categorías</h2>
        </div>
        <section class="categories-wrapper" id="categoriesWrapper">
            <a href="#" class="cat-card active" data-categoria="todos" onclick="filtrarPorCategoria('todos', this); return false;">
                <div class="cat-icon-wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#7CC4F5" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                </div>
                <div class="cat-card-title">Todos</div>
                <div class="cat-card-count" data-count="todos">–</div>
            </a>
            <?php foreach ($categorias as $cat): ?>
                <?php
                    $color = 'c' . (($cat['id_categoria'] - 1) % 6);
                    $svg = [
                        'tecnolog' => '<rect x="2" y="4" width="20" height="13" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
                        'hogar'    => '<path d="M3 10l9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
                        'juego'    => '<rect x="2" y="7" width="20" height="11" rx="5"/><line x1="7" y1="11" x2="7" y2="14"/><line x1="5.5" y1="12.5" x2="8.5" y2="12.5"/><circle cx="16" cy="11.5" r=".8"/><circle cx="18" cy="13.5" r=".8"/>',
                        'moda'     => '<path d="M8 3l-5 3 2 5 3-1v11h8V10l3 1 2-5-5-3a4 4 0 0 1-8 0z"/>',
                        'deporte'  => '<circle cx="12" cy="12" r="9"/><path d="M12 3a14 14 0 0 1 0 18M3 12h18M5.6 5.6c3 2.2 9.8 2.2 12.8 0M5.6 18.4c3-2.2 9.8-2.2 12.8 0"/>',
                        'mascota'  => '<circle cx="5" cy="10" r="2"/><circle cx="9" cy="5.5" r="2"/><circle cx="15" cy="5.5" r="2"/><circle cx="19" cy="10" r="2"/><path d="M8 18c0-3 2-6 4-6s4 3 4 6c0 2-2 2.5-4 2.5S8 20 8 18z"/>',
                        'autom'    => '<path d="M5 16l1.5-5A2 2 0 0 1 8.4 9.5h7.2a2 2 0 0 1 1.9 1.5L19 16"/><rect x="3" y="16" width="18" height="4" rx="1.5"/><circle cx="7" cy="20" r="1"/><circle cx="17" cy="20" r="1"/>',
                    ];
                    $nombreLower = mb_strtolower($cat['n_categoria']);
                    $icono = '<path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><line x1="12" y1="13" x2="12" y2="21"/>';
                    foreach ($svg as $clave => $trazo) {
                        if (str_contains($nombreLower, $clave)) { $icono = $trazo; break; }
                    }
                    $icono = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">' . $icono . '</svg>';
                ?>
                <a href="#" class="cat-card <?= $color ?>" data-categoria="<?= $cat['id_categoria'] ?>" onclick="filtrarPorCategoria('<?= $cat['id_categoria'] ?>', this); return false;">
                    <div class="cat-icon-wrap"><?= $icono ?></div>
                    <div class="cat-card-title"><?= htmlspecialchars($cat['n_categoria']) ?></div>
                    <div class="cat-card-count" data-count="<?= $cat['id_categoria'] ?>">–</div>
                </a>
            <?php endforeach; ?>
        </section>

        <!-- MARKETPLACE -->
        <div class="marketplace-layout">
            <aside class="sidebar-tools">
                <div class="filter-card">
                    <div class="filter-card-head">
                        <h3>Filtros</h3>
                        <button type="button" class="filter-clear" onclick="limpiarFiltros()">Limpiar</button>
                    </div>

                    <div class="filter-group">
                        <p class="filter-label">Valor de cambio</p>
                        <label class="radio-row"><input type="radio" name="rangoValor" value="todos" checked> Cualquier valor</label>
                        <label class="radio-row"><input type="radio" name="rangoValor" value="hasta100"> Hasta $100.000</label>
                        <label class="radio-row"><input type="radio" name="rangoValor" value="100a150"> $100.000 – $150.000</label>
                        <label class="radio-row"><input type="radio" name="rangoValor" value="mas150"> Más de $150.000</label>
                    </div>

                    <div class="filter-group">
                        <p class="filter-label">Tipo de publicación</p>
                        <div class="segmented" id="tipoFiltro">
                            <button type="button" class="active" data-tipo="todas">Todas</button>
                            <button type="button" data-tipo="vip">VIP</button>
                            <button type="button" data-tipo="nuevas">Nuevas</button>
                        </div>
                    </div>
                </div>

                <div class="sidebar-cta">
                    <h4>¿Tienes algo para intercambiar?</h4>
                    <p>Sube una foto, pon su valor y recibe ofertas.</p>
                    <button type="button" onclick="openModal()">+ Nueva publicación</button>
                </div>
            </aside>

            <section class="products-section">
                <div class="filters-bar">
                    <span class="results-meta" id="results-count">Cargando...</span>
                    <label class="sort-wrap">Ordenar por
                        <select class="sort-select" id="ordenSelect">
                            <option value="recientes">Más recientes</option>
                            <option value="vip">VIP primero</option>
                            <option value="menor">Menor valor</option>
                            <option value="mayor">Mayor valor</option>
                        </select>
                    </label>
                </div>
                <div class="products-grid" id="products-grid">
                    <!-- Productos se cargan dinámicamente -->
                </div>
            </section>
        </div>
    </div>

    <!-- MODAL PUBLICAR -->
    <div class="modal-overlay" id="modalOverlay" onclick="handleOverlayClick(event)">
        <div class="modal" id="modalBox">
            <div class="modal-header">
                <h2>Nueva <span>publicación</span></h2>
                <div class="modal-close" onclick="closeModal()">✕</div>
            </div>
            <div class="modal-body">
                <div>
                    <label class="field-label">Foto del producto</label>
                    <div class="upload-zone" id="uploadZone">
                        <input type="file" accept="image/*" id="fileInput" name="imagen" onchange="previewImage(event)">
                        <div class="upload-icon" id="uploadIcon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                        </div>
                        <p id="uploadText"><strong>Haz clic</strong> o arrastra una imagen</p>
                    </div>
                </div>

                <div>
                    <label class="field-label">Nombre del producto</label>
                    <input type="text" class="field-input" id="p-nombre" name="nombre_producto" placeholder="ej. Celular Phone X" required>
                </div>

                <div>
                    <label class="field-label">Categoría</label>
                    <div class="cat-select-wrapper">
                        <select class="cat-select" id="p-categoria" name="fk_id_categoria" required>
                            <option value="" disabled selected>Selecciona una categoría…</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['n_categoria']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <small id="cat-debug" class="cat-debug"></small>
                </div>

                <div>
                    <label class="field-label">Descripción del producto</label>
                    <textarea class="field-textarea" id="p-descripcion" name="desc_producto" placeholder="Describe tu producto…" required></textarea>
                </div>

                <div>
                    <label class="field-label">Valor estimado</label>
                    <div class="price-wrapper">
                        <span class="price-prefix">$</span>
                        <input type="number" class="price-input" id="p-valor" name="valor_estimado" placeholder="ej. 500000" min="0">
                    </div>
                </div>

                <button class="modal-submit" type="button" onclick="publicarProducto()">Publicar intercambio →</button>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/script/publicar_script.js') ?>"></script>

    <script>
    // Filtros que van al servidor
    var categoriaActual = 'todos';
    var busquedaActual = '';

    // Filtros que se aplican en el navegador sobre la última respuesta
    var productosCargados = [];
    var rangoActual = 'todos';
    var tipoActual = 'todas';
    var ordenActual = 'recientes';

    var IMG_BASE = '<?= base_url('assets/IMG/') ?>';
    var FAV_KEY = 'swapy_favs';

    function escapeHtml(valor) {
        return String(valor == null ? '' : valor)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function leerFavoritos() {
        try { return JSON.parse(localStorage.getItem(FAV_KEY)) || []; } catch (e) { return []; }
    }

    function toggleFavorito(id, btn) {
        var favs = leerFavoritos().map(String);
        var pos = favs.indexOf(String(id));
        if (pos >= 0) favs.splice(pos, 1); else favs.push(String(id));
        try { localStorage.setItem(FAV_KEY, JSON.stringify(favs)); } catch (e) {}
        btn.classList.toggle('active', pos < 0);
        btn.setAttribute('aria-pressed', pos < 0 ? 'true' : 'false');
    }

    // Debug categoría (oculto visualmente)
    document.getElementById('p-categoria').addEventListener('change', function() {
        document.getElementById('cat-debug').textContent = 'Seleccionado: ' + this.value;
    });

    function publicarProducto() {
        var nombre = document.getElementById('p-nombre').value.trim();
        var descripcion = document.getElementById('p-descripcion').value.trim();
        var categoriaSelect = document.getElementById('p-categoria');
        var categoria = categoriaSelect.value;
        var valor = document.getElementById('p-valor').value;
        var fileInput = document.getElementById('fileInput');

        if (!nombre) { alert('Ingresa el nombre del producto'); return; }
        if (!descripcion) { alert('Ingresa la descripción'); return; }
        if (!categoria || categoria === '') { alert('Selecciona una categoría'); categoriaSelect.focus(); return; }

        var formData = new FormData();
        formData.append('nombre_producto', nombre);
        formData.append('desc_producto', descripcion);
        formData.append('fk_id_categoria', categoria);
        formData.append('valor_estimado', valor);

        if (fileInput.files.length > 0) {
            formData.append('imagen', fileInput.files[0]);
        }

        var btn = document.querySelector('.modal-submit');
        btn.textContent = 'Publicando...';
        btn.disabled = true;

        fetch('<?= base_url('producto?accion=guardar') ?>', {
            method: 'POST',
            body: formData
        })
        .then(function(r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(function(data) {
            btn.textContent = 'Publicar intercambio →';
            btn.disabled = false;

            if (data.ok) {
                // Recarga la lista desde el servidor para respetar el orden VIP (plan) y fecha
                cargarProductosFiltrados();
                cargarConteos();
                limpiarFormulario();
                closeModal();
                alert('¡Producto publicado exitosamente!');
            } else {
                alert('Error: ' + (data.error || 'Error desconocido del servidor'));
            }
        })
        .catch(function(err) {
            btn.textContent = 'Publicar intercambio →';
            btn.disabled = false;
            alert('Error de conexión: ' + err.message);
            console.error('Error:', err);
        });
    }

    function crearCard(producto, favs) {
        var nombre = escapeHtml(producto.nombre_producto);
        var imgHtml;
        if (producto.imagen && producto.imagen !== '' && producto.imagen !== 'null') {
            imgHtml = '<img src="' + escapeHtml(IMG_BASE + producto.imagen) + '" alt="' + nombre + '" loading="lazy">';
        } else {
            imgHtml = '<div class="sin-imagen">📷 Sin imagen</div>';
        }

        var valorFormateado = producto.valor_estimado
            ? parseFloat(producto.valor_estimado).toLocaleString('es-CO')
            : '0';

        var esPremium = Number(producto.es_premium || 0) === 1;
        var esFav = favs.indexOf(String(producto.id_producto)) >= 0;
        var id = parseInt(producto.id_producto, 10) || 0;

        var card = document.createElement('div');
        card.className = 'product-item';
        card.dataset.esPremium = esPremium ? '1' : '0';
        card.style.animation = 'fadeInUp 0.35s ease';

        card.innerHTML =
            '<div class="card__image-wrap">' +
                imgHtml +
                (esPremium
                    ? '<div class="card__badge vip">★ VIP</div>'
                    : '<div class="card__badge nuevo">NUEVO</div>') +
                '<button type="button" class="card__fav' + (esFav ? ' active' : '') + '" title="Favorito" aria-pressed="' + esFav + '" onclick="toggleFavorito(' + id + ', this)">' +
                    '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/></svg>' +
                '</button>' +
            '</div>' +
            '<div class="card__content">' +
                (producto.n_categoria ? '<p class="card__cat">' + escapeHtml(producto.n_categoria) + '</p>' : '') +
                '<p class="card__title">' + nombre + '</p>' +
                '<p class="card__description">' + escapeHtml(producto.desc_producto) + '</p>' +
            '</div>' +
            '<div class="card__footer">' +
                '<div><span class="card__price-label">Lo cambio por ~</span>' +
                '<span class="card__price">$' + valorFormateado + '</span></div>' +
                '<button type="button" class="card__chat-btn" title="Chatear sobre este producto" onclick="irAlChat(' + id + ')">' +
                    '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">' +
                        '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>' +
                    '</svg>Mensaje' +
                '</button>' +
            '</div>';
        return card;
    }

    // ============================================
    // IR AL CHAT DE UN PRODUCTO ESPECÍFICO
    // ============================================
    function irAlChat(idProducto) {
        window.location.href = '<?= base_url('chat') ?>?producto=' + idProducto;
    }

    function limpiarFormulario() {
        document.getElementById('p-nombre').value = '';
        document.getElementById('p-descripcion').value = '';
        document.getElementById('p-categoria').value = '';
        document.getElementById('p-valor').value = '';
        document.getElementById('fileInput').value = '';
        document.getElementById('cat-debug').textContent = '';
        var texto = document.getElementById('uploadText');
        texto.innerHTML = '<strong>Haz clic</strong> o arrastra una imagen';
        texto.style.display = '';
        var icon = document.getElementById('uploadIcon');
        if (icon) icon.style.display = '';
        var oldPreview = document.querySelector('.preview-img');
        if (oldPreview) oldPreview.remove();
    }

    // ============================================
    // FILTRAR POR CATEGORÍA (servidor)
    // ============================================
    function filtrarPorCategoria(categoriaId, elemento) {
        categoriaActual = categoriaId;

        document.querySelectorAll('.cat-card').forEach(function(card) {
            card.classList.remove('active');
        });
        var activa = elemento || document.querySelector('.cat-card[data-categoria="' + categoriaId + '"]');
        if (activa) activa.classList.add('active');

        cargarProductosFiltrados();
    }

    // ============================================
    // FILTRAR POR BÚSQUEDA (servidor)
    // ============================================
    function filtrarProductos() {
        busquedaActual = document.getElementById('searchInput').value.trim();
        cargarProductosFiltrados();
    }

    var temporizadorBusqueda = null;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(temporizadorBusqueda);
        temporizadorBusqueda = setTimeout(filtrarProductos, 250);
    });
    document.getElementById('searchInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') { clearTimeout(temporizadorBusqueda); filtrarProductos(); }
    });

    // ============================================
    // FILTROS LOCALES: valor, tipo y orden
    // ============================================
    document.querySelectorAll('input[name="rangoValor"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            rangoActual = this.value;
            renderProductos();
        });
    });

    document.querySelectorAll('#tipoFiltro button').forEach(function(boton) {
        boton.addEventListener('click', function() {
            tipoActual = this.dataset.tipo;
            document.querySelectorAll('#tipoFiltro button').forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');
            renderProductos();
        });
    });

    document.getElementById('ordenSelect').addEventListener('change', function() {
        ordenActual = this.value;
        renderProductos();
    });

    function limpiarFiltros() {
        rangoActual = 'todos';
        tipoActual = 'todas';
        ordenActual = 'recientes';
        document.querySelector('input[name="rangoValor"][value="todos"]').checked = true;
        document.querySelectorAll('#tipoFiltro button').forEach(function(b) {
            b.classList.toggle('active', b.dataset.tipo === 'todas');
        });
        document.getElementById('ordenSelect').value = 'recientes';

        var huboServidor = categoriaActual !== 'todos' || busquedaActual !== '';
        document.getElementById('searchInput').value = '';
        busquedaActual = '';
        if (huboServidor) {
            filtrarPorCategoria('todos');
        } else {
            renderProductos();
        }
    }

    function valorDe(p) {
        return parseFloat(p.valor_estimado) || 0;
    }

    function renderProductos() {
        var grid = document.getElementById('products-grid');
        var lista = productosCargados.filter(function(p) {
            var v = valorDe(p);
            if (rangoActual === 'hasta100' && v > 100000) return false;
            if (rangoActual === '100a150' && (v < 100000 || v > 150000)) return false;
            if (rangoActual === 'mas150' && v <= 150000) return false;

            var vip = Number(p.es_premium || 0) === 1;
            if (tipoActual === 'vip' && !vip) return false;
            if (tipoActual === 'nuevas' && vip) return false;
            return true;
        });

        // Copia con índice original para conservar el orden del servidor en empates
        var ordenada = lista.map(function(p, i) { return { p: p, i: i }; });
        if (ordenActual === 'vip') {
            ordenada.sort(function(a, b) {
                return (Number(b.p.es_premium || 0) - Number(a.p.es_premium || 0))
                    || ((parseInt(b.p.id_producto, 10) || 0) - (parseInt(a.p.id_producto, 10) || 0));
            });
        } else if (ordenActual === 'menor') {
            ordenada.sort(function(a, b) { return (valorDe(a.p) - valorDe(b.p)) || (a.i - b.i); });
        } else if (ordenActual === 'mayor') {
            ordenada.sort(function(a, b) { return (valorDe(b.p) - valorDe(a.p)) || (a.i - b.i); });
        }

        grid.innerHTML = '';
        var total = ordenada.length;
        document.getElementById('results-count').innerHTML =
            '<b>' + total + '</b> publicaci' + (total === 1 ? 'ón encontrada' : 'ones encontradas');

        if (total === 0) {
            grid.innerHTML =
                '<div class="no-results">' +
                    '<div class="no-results-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>' +
                    '<p>No se encontraron productos</p>' +
                    '<small>Intenta con otra búsqueda, categoría o filtro</small>' +
                '</div>';
            return;
        }

        var favs = leerFavoritos().map(String);
        var fragment = document.createDocumentFragment();
        ordenada.forEach(function(item) { fragment.appendChild(crearCard(item.p, favs)); });
        grid.appendChild(fragment);
    }

    // ============================================
    // CARGAR PRODUCTOS CON FILTROS (servidor)
    // ============================================
    var peticionActual = 0;
    function cargarProductosFiltrados() {
        var grid = document.getElementById('products-grid');
        grid.innerHTML = '<div class="no-results"><div class="loader"></div><small>Cargando publicaciones…</small></div>';
        document.getElementById('results-count').textContent = 'Cargando...';

        var url = '<?= base_url('producto?accion=filtrar') ?>';
        var params = [];

        if (categoriaActual && categoriaActual !== 'todos') {
            params.push('categoria=' + encodeURIComponent(categoriaActual));
        }

        if (busquedaActual) {
            params.push('q=' + encodeURIComponent(busquedaActual));
        }

        if (params.length > 0) {
            url += '&' + params.join('&');
        }

        var miPeticion = ++peticionActual;
        fetch(url)
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (miPeticion !== peticionActual) return; // llegó una respuesta más nueva
            if (data.ok && data.productos) {
                productosCargados = data.productos;
                renderProductos();
            } else {
                productosCargados = [];
                grid.innerHTML = '<div class="no-results"><p>Error al cargar productos</p><small>Intenta recargar la página</small></div>';
                document.getElementById('results-count').textContent = '';
            }
        })
        .catch(function(err) {
            if (miPeticion !== peticionActual) return;
            console.error('Error cargando productos:', err);
            grid.innerHTML = '<div class="no-results"><p>Error de conexión</p><small>Revisa tu conexión e intenta de nuevo</small></div>';
            document.getElementById('results-count').textContent = '';
        });
    }

    function cargarProductos() {
        cargarProductosFiltrados();
    }

    // ============================================
    // CONTEOS POR CATEGORÍA + "LO MÁS BUSCADO"
    // ============================================
    var PALABRAS_IGNORADAS = ['de', 'la', 'el', 'los', 'las', 'con', 'para', 'por', 'y', 'en', 'un', 'una', 'del', 'al'];

    function cargarConteos() {
        fetch('<?= base_url('producto?accion=listar') ?>')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (!data.ok || !data.productos) return;
            var conteo = {};
            data.productos.forEach(function(p) {
                var c = String(p.fk_id_categoria);
                conteo[c] = (conteo[c] || 0) + 1;
            });
            document.querySelectorAll('.cat-card-count').forEach(function(el) {
                var key = el.dataset.count;
                el.textContent = key === 'todos' ? data.productos.length : (conteo[key] || 0);
            });
            pintarTendencias(data.productos);
        })
        .catch(function() {
            pintarTendencias([]);
        });
    }

    function pintarTendencias(productos) {
        var frecuencia = {};
        productos.forEach(function(p) {
            var primera = String(p.nombre_producto || '').trim().split(/\s+/)[0] || '';
            var palabra = primera.toLowerCase();
            if (palabra.length < 3 || PALABRAS_IGNORADAS.indexOf(palabra) >= 0) return;
            if (!frecuencia[palabra]) frecuencia[palabra] = { texto: primera, n: 0 };
            frecuencia[palabra].n++;
        });
        var top = Object.keys(frecuencia)
            .sort(function(a, b) { return frecuencia[b].n - frecuencia[a].n; })
            .slice(0, 4)
            .map(function(k) { return frecuencia[k].texto.charAt(0).toUpperCase() + frecuencia[k].texto.slice(1); });
        if (top.length === 0) top = ['Celular', 'Chaqueta', 'Teclado', 'Cafetera'];

        var cont = document.getElementById('trending');
        cont.innerHTML = '<span>Lo más buscado:</span>';
        top.forEach(function(t) {
            var chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'trending-chip';
            chip.textContent = t;
            chip.addEventListener('click', function() {
                document.getElementById('searchInput').value = t;
                filtrarProductos();
            });
            cont.appendChild(chip);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        cargarProductos();
        cargarConteos();
    });
    </script>

</body>
</html>
