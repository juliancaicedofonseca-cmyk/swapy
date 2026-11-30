<?php
$rolNav = strtolower((string) (session()->get('rol') ?? ($usuario['rol'] ?? 'Cliente')));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil | Swapy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/style/editarperfil_rediseno.css') ?>?v=20261129">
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
            <?php if ($rolNav === 'cliente'): ?>
                <a href="<?= base_url('premium') ?>">Premium</a>
            <?php endif; ?>
        </div>
    </nav>

    <header class="ac-banner">
        <div class="ac-banner-inner">
            <a href="<?= base_url('perfil') ?>" class="ac-back nav-back"><i class="fas fa-arrow-left"></i> Volver al perfil</a>
            <span class="ac-eyebrow">Tu cuenta</span>
            <h1>Editar <span>perfil</span></h1>
            <p>Actualiza tu foto, tus datos y lo que te interesa intercambiar.</p>
        </div>
    </header>

    <main class="ac-wrap">

        <?php if (!empty($exito)): ?>
            <div class="msg ok"><i class="fas fa-check-circle"></i> <span><?= esc($exito) ?></span></div>
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
            <div class="msg err">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <?php foreach ((array) $errores as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <form class="edit-form" action="<?= base_url('editarperfil') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="edit-grid">

                <!-- FOTO -->
                <section class="ac-card photo-card">
                    <h2>Foto de perfil</h2>
                    <p class="ac-sub">JPG o PNG, máximo 2 MB.</p>

                    <div class="photo-frame">
                        <?php if (!empty($usuario['foto'])): ?>
                            <img src="<?= base_url('assets/IMG/' . $usuario['foto']) ?>" alt="<?= esc($usuario['username'] ?? 'Usuario') ?>" class="current-photo" id="fotoPreview">
                        <?php else: ?>
                            <div class="no-photo" id="fotoVacia"><i class="far fa-user"></i></div>
                            <img src="" alt="" class="current-photo" id="fotoPreview" hidden>
                        <?php endif; ?>
                        <label for="foto" class="photo-cam" title="Cambiar foto"><i class="fas fa-camera"></i></label>
                    </div>

                    <div class="photo-actions field">
                        <input type="file" id="foto" name="foto" accept="image/*" class="file-input">
                        <label for="foto" class="btn btn-ghost"><i class="fas fa-upload"></i> Subir nueva foto</label>
                        <span class="photo-name" id="fotoNombre"></span>
                        <?php if (!empty($usuario['foto'])): ?>
                            <label class="remove-photo-option">
                                <input type="checkbox" name="quitar_foto" value="1">
                                <span>Quitar foto actual</span>
                            </label>
                        <?php else: ?>
                            <label class="remove-photo-option" hidden>
                                <input type="checkbox" name="quitar_foto" value="1">
                                <span>Quitar foto</span>
                            </label>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- DATOS -->
                <section class="ac-card">
                    <h2>Datos personales</h2>
                    <p class="ac-sub" style="margin-bottom:18px;">Así te verán los demás en Swapy.</p>

                    <div class="edit-form">
                        <div class="field-row">
                            <div class="field">
                                <label for="username">Usuario</label>
                                <input type="text" id="username" name="username" maxlength="50" value="<?= esc(old('username', $usuario['username'] ?? '')) ?>" required>
                            </div>

                            <div class="field">
                                <label for="telefono">Teléfono</label>
                                <input type="tel" id="telefono" name="telefono" maxlength="20" value="<?= esc(old('telefono', $usuario['telefono'] ?? '')) ?>" placeholder="Ej. 300 123 4567">
                            </div>
                        </div>

                        <div class="field">
                            <label for="descripcion">Descripción</label>
                            <textarea id="descripcion" name="descripcion" maxlength="500" placeholder="Cuéntale a la comunidad qué te gusta intercambiar."><?= esc(old('descripcion', $usuario['descripcion'] ?? '')) ?></textarea>
                            <small><span id="descContador">0</span>/500 caracteres</small>
                        </div>

                        <div class="field">
                            <span class="label">Me interesa intercambiar</span>
                            <small>Elige las categorías que te interesan.</small>
                            <?php
                                $categoriasActuales = old('categorias', $usuario['categorias'] ?? '');
                                $seleccionadas = is_array($categoriasActuales)
                                    ? array_filter(array_map('trim', $categoriasActuales))
                                    : array_filter(array_map('trim', explode(',', $categoriasActuales)));
                            ?>
                            <div class="category-grid">
                                <?php foreach (($categoriasDisponibles ?? []) as $categoria): ?>
                                    <?php $nombreCategoria = $categoria['n_categoria'] ?? ''; ?>
                                    <label class="category-option">
                                        <input type="checkbox" name="categorias[]" value="<?= esc($nombreCategoria) ?>" <?= in_array($nombreCategoria, $seleccionadas, true) ? 'checked' : '' ?>>
                                        <span><?= esc($nombreCategoria) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="actions">
                            <a href="<?= base_url('perfil') ?>" class="btn btn-ghost btn-out">Cancelar</a>
                            <button type="submit" class="btn btn-navy btn-edit"><i class="fas fa-save"></i> Guardar cambios</button>
                        </div>
                    </div>
                </section>
            </div>
        </form>
    </main>

    <script>
    (function () {
        var input = document.getElementById('foto');
        var preview = document.getElementById('fotoPreview');
        var vacia = document.getElementById('fotoVacia');
        var nombre = document.getElementById('fotoNombre');
        if (input) {
            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (!file) return;
                nombre.textContent = file.name;
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.hidden = false;
                    if (vacia) vacia.hidden = true;
                };
                reader.readAsDataURL(file);
            });
        }

        var desc = document.getElementById('descripcion');
        var contador = document.getElementById('descContador');
        if (desc && contador) {
            var actualizar = function () { contador.textContent = desc.value.length; };
            desc.addEventListener('input', actualizar);
            actualizar();
        }
    })();
    </script>
</body>
</html>
