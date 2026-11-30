<?php
$misProductos = $misProductos ?? [];
$resenas = $resenas ?? [];
$categoriasDisponibles = $categoriasDisponibles ?? [];
$esPremium = !empty($usuario['premium']);
$rolUsuario = $usuario['rol'] ?? 'Cliente';
$nombreMostrar = $usuario['username'] ?: 'Usuario de Swapy';

$categoriasUsuario = array_values(array_filter(array_map('trim', explode(',', $usuario['categorias'] ?? ''))));
$categoriasUsuarioLower = array_map('mb_strtolower', $categoriasUsuario);

// Completa tu perfil
$checklist = [
    ['ok' => ($usuario['verificado'] ?? '') === 'SI', 'texto' => 'Correo verificado', 'url' => null],
    ['ok' => $esPremium, 'texto' => 'Plan Premium', 'url' => base_url('premium')],
    ['ok' => !empty($usuario['foto']), 'texto' => 'Sube una foto de perfil', 'url' => base_url('editarperfil')],
    ['ok' => !empty(trim((string) ($usuario['descripcion'] ?? ''))), 'texto' => 'Escribe tu descripción', 'url' => base_url('editarperfil')],
    ['ok' => !empty(trim((string) ($usuario['telefono'] ?? ''))), 'texto' => 'Agrega tu teléfono', 'url' => base_url('editarperfil')],
];
$completados = count(array_filter($checklist, static fn ($i) => $i['ok']));
$progreso = (int) round($completados * 100 / count($checklist));

$premiumFin = !empty($usuario['premium_fin']) ? date('d/m/Y', strtotime($usuario['premium_fin'])) : null;
$estadoCuenta = $usuario['estado'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil | Swapy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/style/perfil_rediseno.css') ?>?v=20261130">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="pf-nav">
        <a href="<?= base_url('index2') ?>" class="pf-logo">swapy<span>.</span></a>
        <div class="pf-links">
            <a href="<?= base_url('index2') ?>">Inicio</a>
            <a href="<?= base_url('index2') ?>">Publicar</a>
            <a href="<?= base_url('chat') ?>">Mensajes</a>
            <a href="<?= base_url('perfil') ?>" class="active">Perfil</a>
            <?php if (strtolower((string) $rolUsuario) === 'cliente'): ?>
                <a href="<?= base_url('premium') ?>">Premium</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- BANNER -->
    <header class="pf-banner" aria-hidden="true">
        <div class="pf-dots"></div>
        <div class="pf-ring"></div>
        <div class="pf-blob"></div>
    </header>

    <main class="pf-wrap">

        <?php if (!empty($exito)): ?>
            <div class="pf-toast" id="pfToast"><i class="fas fa-check-circle"></i> <?= esc($exito) ?></div>
        <?php endif; ?>

        <!-- TARJETA PRINCIPAL -->
        <section class="pf-head">
            <div class="pf-photo">
                <?php if (!empty($usuario['foto'])): ?>
                    <img src="<?= base_url('assets/IMG/' . $usuario['foto']) ?>" alt="<?= esc($nombreMostrar) ?>">
                <?php else: ?>
                    <div class="pf-photo-empty"><i class="far fa-user"></i></div>
                <?php endif; ?>
                <span class="pf-online" title="En línea"></span>
                <a href="<?= base_url('editarperfil') ?>" class="pf-cam" title="Cambiar foto"><i class="fas fa-camera"></i></a>
            </div>

            <div class="pf-info">
                <h1>
                    <?= esc($nombreMostrar) ?>
                    <?php if ($esPremium): ?>
                        <span class="pf-vip" title="Usuario Premium"><i class="fas fa-star"></i> VIP</span>
                    <?php endif; ?>
                    <?php if (($usuario['verificado'] ?? '') === 'SI'): ?>
                        <i class="fas fa-circle-check pf-verified" title="Cuenta verificada"></i>
                    <?php endif; ?>
                </h1>
                <p class="pf-role"><?= esc($rolUsuario) ?></p>
                <p class="pf-desc">
                    <?= !empty(trim((string) ($usuario['descripcion'] ?? ''))) ? esc($usuario['descripcion']) : 'Aún no tienes descripción. Cuéntale a la comunidad qué te gusta intercambiar.' ?>
                </p>
                <div class="pf-chips">
                    <span class="pf-chip"><i class="far fa-envelope"></i> <?= esc($usuario['correo'] ?? '') ?></span>
                    <?php if (!empty($usuario['telefono'])): ?>
                        <span class="pf-chip"><i class="fas fa-phone"></i> <?= esc($usuario['telefono']) ?></span>
                    <?php else: ?>
                        <a href="<?= base_url('editarperfil') ?>" class="pf-chip pf-chip-add"><i class="fas fa-plus"></i> Agregar teléfono</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pf-actions">
                <button class="pf-btn-edit" onclick="window.location.href='<?= base_url('editarperfil') ?>'"><i class="fas fa-pen"></i> Editar perfil</button>
                <button onclick="logout()" class="pf-btn-out" title="Cerrar sesión" aria-label="Cerrar sesión"><i class="fas fa-arrow-right-from-bracket"></i></button>
            </div>
        </section>

        <!-- ESTADÍSTICAS -->
        <section class="pf-stats">
            <div class="pf-stat pf-stat-dark">
                <span>Calificación</span>
                <b><?= number_format($estadisticas['calificacion'] ?? 5.0, 1) ?></b>
                <div class="pf-stars">
                    <?php $cal = (float) ($estadisticas['calificacion'] ?? 5); for ($i = 1; $i <= 5; $i++): ?>
                        <i class="<?= $i <= round($cal) ? 'fas' : 'far' ?> fa-star"></i>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="pf-stat">
                <span>Canjes realizados</span>
                <b><?= (int) ($estadisticas['canjes'] ?? 0) ?></b>
            </div>
            <div class="pf-stat">
                <span>Productos publicados</span>
                <b><?= (int) ($estadisticas['productos'] ?? 0) ?></b>
            </div>
            <div class="pf-stat">
                <?php if ($esPremium): ?>
                    <span>Premium activo hasta</span>
                    <b><?= $premiumFin ?: 'Sin fecha' ?></b>
                <?php else: ?>
                    <span>Premium</span>
                    <b class="pf-stat-small">Sin Premium</b>
                    <?php if (strtolower((string) $rolUsuario) === 'cliente'): ?>
                        <a href="<?= base_url('premium') ?>" class="pf-stat-link">Hazte Premium →</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>

        <div class="pf-grid">
            <!-- COLUMNA IZQUIERDA -->
            <aside class="pf-side">

                <div class="pf-card">
                    <div class="pf-card-top">
                        <h3>Completa tu perfil</h3>
                        <span class="pf-pct"><?= $progreso ?>%</span>
                    </div>
                    <div class="pf-bar"><div style="width: <?= $progreso ?>%"></div></div>
                    <ul class="pf-check">
                        <?php foreach ($checklist as $item): ?>
                            <li class="<?= $item['ok'] ? 'done' : '' ?>">
                                <span class="pf-tick"><?php if ($item['ok']): ?><i class="fas fa-check"></i><?php endif; ?></span>
                                <?php if (!$item['ok'] && $item['url']): ?>
                                    <a href="<?= $item['url'] ?>"><?= esc($item['texto']) ?></a>
                                <?php else: ?>
                                    <span><?= esc($item['texto']) ?></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="pf-card">
                    <h3>Datos de la cuenta</h3>
                    <dl class="pf-data">
                        <dt>Correo</dt><dd><?= esc($usuario['correo'] ?? '') ?></dd>
                        <dt>Estado</dt>
                        <dd><span class="pf-pill <?= strtolower($estadoCuenta) === 'activo' ? 'ok' : 'off' ?>"><?= esc($estadoCuenta ?: '—') ?></span></dd>
                        <dt>Plan</dt><dd><?= $esPremium ? 'Premium' . (!empty($usuario['premium_plan']) ? ' · ' . esc($usuario['premium_plan']) : '') : 'Gratuito' ?></dd>
                    </dl>
                </div>

                <div class="pf-card">
                    <h3>Me interesa intercambiar</h3>
                    <p class="pf-sub">Elige categorías para ver mejores ofertas.</p>
                    <form method="POST" action="<?= base_url('perfil/actualizar') ?>" id="pfCatsForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="username" value="<?= esc($usuario['username'] ?? '') ?>">
                        <input type="hidden" name="telefono" value="<?= esc($usuario['telefono'] ?? '') ?>">
                        <input type="hidden" name="descripcion" value="<?= esc($usuario['descripcion'] ?? '') ?>">
                        <div class="pf-tags">
                            <?php if (!empty($categoriasDisponibles)): ?>
                                <?php foreach ($categoriasDisponibles as $cat): ?>
                                    <?php $sel = in_array(mb_strtolower(trim($cat['n_categoria'])), $categoriasUsuarioLower, true); ?>
                                    <label class="pf-tag <?= $sel ? 'on' : '' ?>">
                                        <input type="checkbox" name="categorias[]" value="<?= esc($cat['n_categoria']) ?>" <?= $sel ? 'checked' : '' ?>>
                                        <?= esc($cat['n_categoria']) ?>
                                    </label>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <?php foreach ($categoriasUsuario as $categoria): ?>
                                    <span class="pf-tag on"><?= esc($categoria) ?></span>
                                <?php endforeach; ?>
                                <?php if (empty($categoriasUsuario)): ?><p class="pf-sub">Sin categorías seleccionadas.</p><?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($categoriasDisponibles) && !empty($usuario['username'])): ?>
                            <button type="submit" class="pf-save" id="pfCatsSave" hidden>Guardar intereses</button>
                        <?php elseif (!empty($categoriasDisponibles)): ?>
                            <a href="<?= base_url('editarperfil') ?>" class="pf-save" id="pfCatsSave" hidden>Guardar en Editar perfil</a>
                        <?php endif; ?>
                    </form>
                </div>
            </aside>

            <!-- COLUMNA DERECHA -->
            <section class="pf-card pf-main">
                <div class="pf-tabs" role="tablist">
                    <button class="pf-tab active" data-tab="pubs" role="tab">Mis publicaciones (<?= count($misProductos) ?>)</button>
                    <button class="pf-tab" data-tab="resenas" role="tab">Reseñas (<?= count($resenas) ?>)</button>
                </div>

                <div class="pf-panel active" id="tab-pubs">
                    <?php if (!empty($misProductos)): ?>
                        <div class="pf-products">
                            <?php foreach ($misProductos as $p): ?>
                                <article class="pf-prod" data-id="<?= (int) $p['id_producto'] ?>">
                                    <button type="button" class="pf-prod-del" title="Eliminar publicación" aria-label="Eliminar <?= esc($p['nombre_producto']) ?>" onclick="eliminarProducto(<?= (int) $p['id_producto'] ?>, this)">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                    <div class="pf-prod-img">
                                        <?php if (!empty($p['imagen'])): ?>
                                            <img src="<?= base_url('assets/IMG/' . $p['imagen']) ?>" alt="<?= esc($p['nombre_producto']) ?>">
                                        <?php else: ?>
                                            <i class="far fa-image"></i>
                                        <?php endif; ?>
                                        <?php if ($esPremium): ?><span class="pf-prod-badge"><i class="fas fa-star"></i> VIP</span><?php endif; ?>
                                    </div>
                                    <div class="pf-prod-body">
                                        <small><?= esc($p['n_categoria'] ?? 'Sin categoría') ?></small>
                                        <h4><?= esc($p['nombre_producto']) ?></h4>
                                        <p><?= esc($p['desc_producto'] ?? '') ?></p>
                                        <div class="pf-prod-price"><span>Lo cambio por ~</span><b>$<?= number_format((float) ($p['valor_estimado'] ?? 0), 0, ',', '.') ?></b></div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="pf-empty">
                            <div class="pf-empty-ico"><i class="fas fa-right-left"></i></div>
                            <h4>Aún no has publicado nada</h4>
                            <p>Sube tu primer producto y empieza a recibir ofertas de intercambio.<?= $esPremium ? ' Como eres VIP, saldrá destacado.' : '' ?></p>
                            <a href="<?= base_url('index2') ?>" class="pf-btn-dark"><i class="fas fa-plus"></i> Nueva publicación</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="pf-panel" id="tab-resenas">
                    <?php if (!empty($resenas)): ?>
                        <?php foreach ($resenas as $r): ?>
                            <div class="pf-review">
                                <div class="pf-mini"><?= esc(strtoupper(substr($r['remitente'], 0, 1))) ?></div>
                                <div>
                                    <strong><?= esc($r['remitente']) ?> <span class="pf-review-stars"><?= number_format($r['estrellas'], 1) ?> <i class="fas fa-star"></i></span></strong>
                                    <p><?= esc($r['comentario']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="pf-empty">
                            <div class="pf-empty-ico"><i class="far fa-star"></i></div>
                            <h4>Aún no tienes reseñas</h4>
                            <p>Cuando completes intercambios, las personas podrán calificarte aquí.</p>
                            <a href="<?= base_url('index2') ?>" class="pf-btn-dark"><i class="fas fa-magnifying-glass"></i> Explorar productos</a>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <script>
        function logout() {
            window.location.href = "<?= base_url('auth?accion=logout') ?>";
        }

        // Eliminar una publicación propia
        function eliminarProducto(id, btn) {
            var card = btn.closest('.pf-prod');
            var nombre = card ? (card.querySelector('h4') || {}).textContent : 'este producto';
            if (!confirm('¿Eliminar "' + nombre + '"? Esta acción no se puede deshacer.')) return;

            btn.disabled = true;
            var datos = new FormData();
            datos.append('id_producto', id);

            fetch('<?= base_url('producto?accion=eliminar') ?>', { method: 'POST', body: datos })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res.ok) {
                        btn.disabled = false;
                        alert(res.error || 'No se pudo eliminar el producto.');
                        return;
                    }
                    // Recarga para actualizar contadores, tarjetas y progreso
                    window.location.reload();
                })
                .catch(function () {
                    btn.disabled = false;
                    alert('Error de conexión. Intenta de nuevo.');
                });
        }

        // Pestañas
        document.querySelectorAll('.pf-tab').forEach(function (tab) {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.pf-tab').forEach(function (t) { t.classList.remove('active'); });
                document.querySelectorAll('.pf-panel').forEach(function (p) { p.classList.remove('active'); });
                tab.classList.add('active');
                document.getElementById('tab-' + tab.dataset.tab).classList.add('active');
            });
        });

        // Categorías de interés seleccionables
        (function () {
            var form = document.getElementById('pfCatsForm');
            var save = document.getElementById('pfCatsSave');
            if (!form || !save) return;
            var inicial = Array.from(form.querySelectorAll('input[type=checkbox]')).map(function (c) { return c.checked; }).join();
            form.querySelectorAll('input[type=checkbox]').forEach(function (cb) {
                cb.addEventListener('change', function () {
                    cb.parentElement.classList.toggle('on', cb.checked);
                    var actual = Array.from(form.querySelectorAll('input[type=checkbox]')).map(function (c) { return c.checked; }).join();
                    save.hidden = actual === inicial;
                });
            });
        })();

        // Ocultar aviso de éxito
        setTimeout(function () {
            var t = document.getElementById('pfToast');
            if (t) t.classList.add('hide');
        }, 3500);
    </script>
</body>
</html>
