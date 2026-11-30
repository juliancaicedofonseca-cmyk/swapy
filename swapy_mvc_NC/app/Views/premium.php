<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Premium | Swapy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/style/editarperfil_rediseno.css') ?>?v=20261129">
    <style>
        /* ===== Tema Premium: azul noche ===== */
        body.premium-dark {
            --pm-bg: #050E1D;
            --pm-card: rgba(16, 36, 66, .72);
            --pm-card-2: rgba(22, 48, 86, .65);
            --pm-line: rgba(124, 196, 245, .16);
            --pm-text: #EAF3FD;
            --pm-muted: #93A9C4;
            --pm-glow: #7CC4F5;
            --pm-ice: #CFE9FF;
            background:
                radial-gradient(900px 520px at 85% -10%, rgba(62, 142, 208, .35), transparent 60%),
                radial-gradient(700px 500px at -10% 30%, rgba(124, 196, 245, .12), transparent 60%),
                linear-gradient(180deg, #0B1E38 0%, var(--pm-bg) 55%);
            background-attachment: fixed;
            color: var(--pm-text);
        }
        .premium-dark .pf-nav { background: rgba(5, 14, 29, .55); backdrop-filter: blur(10px); border-bottom: 1px solid var(--pm-line); }

        .premium-dark .ac-banner { background: transparent; padding-bottom: 110px; }
        .premium-dark .ac-banner::before { background-image: radial-gradient(rgba(124, 196, 245, .14) 1px, transparent 1px); mask-image: linear-gradient(180deg, #000 30%, transparent); }
        .premium-dark .ac-banner::after {
            border: 2px solid rgba(124, 196, 245, .35);
            width: 420px; height: 420px; top: -210px; right: 6%;
            box-shadow: 0 0 80px rgba(124, 196, 245, .25), inset 0 0 60px rgba(124, 196, 245, .12);
        }
        .pm-crown {
            display: flex; width: fit-content; align-items: center; gap: 8px;
            padding: 6px 14px; border-radius: 999px;
            background: linear-gradient(90deg, rgba(124,196,245,.18), rgba(207,233,255,.08));
            border: 1px solid rgba(124, 196, 245, .35);
            color: var(--pm-ice); font-size: 11px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase;
            margin-bottom: 14px;
            box-shadow: 0 0 24px rgba(124, 196, 245, .18);
        }
        .pm-crown i { color: var(--pm-glow); }
        .premium-dark .ac-banner h1 { font-size: clamp(32px, 5vw, 50px); }
        .premium-dark .ac-banner h1 span {
            background: linear-gradient(90deg, #7CC4F5 0%, #FFFFFF 45%, #7CC4F5 90%);
            background-size: 200% auto;
            -webkit-background-clip: text; background-clip: text; color: transparent;
            animation: pm-shine 6s linear infinite;
        }
        @keyframes pm-shine { to { background-position: 200% center; } }
        @media (prefers-reduced-motion: reduce) { .premium-dark .ac-banner h1 span { animation: none; } }
        .premium-dark .ac-banner p { color: var(--pm-muted); }

        .premium-dark .ac-card {
            background: var(--pm-card);
            border: 1px solid var(--pm-line);
            box-shadow: 0 24px 60px rgba(0, 0, 0, .35), inset 0 1px 0 rgba(255, 255, 255, .04);
            backdrop-filter: blur(14px);
            color: var(--pm-text);
        }
        .premium-dark .ac-card h2 { color: #fff; }
        .premium-dark .ac-sub, .premium-dark .muted, .premium-dark .simulated { color: var(--pm-muted); }

        .premium-dark .status {
            background: linear-gradient(90deg, #7CC4F5, #CFE9FF); color: #06213F;
            box-shadow: 0 0 18px rgba(124, 196, 245, .45);
        }
        .premium-dark .detail { background: var(--pm-card-2); border-color: var(--pm-line); }
        .premium-dark .detail small { color: var(--pm-muted); }
        .premium-dark .detail strong { color: #fff; }
        .premium-dark .detail.main {
            background: linear-gradient(135deg, #1F6FB2 0%, #0F2A4A 100%);
            border-color: rgba(124, 196, 245, .45);
            box-shadow: 0 0 30px rgba(62, 142, 208, .35);
        }
        .premium-dark .detail.main strong { color: var(--pm-ice); }

        .premium-dark .btn-danger-ghost { background: transparent; color: #FF9B9B; border-color: rgba(255, 155, 155, .35); }
        .premium-dark .btn-danger-ghost:hover { background: rgba(255, 155, 155, .08); }

        .premium-dark .msg.ok { background: rgba(124, 196, 245, .1); color: var(--pm-ice); border-color: var(--pm-line); }
        .premium-dark .msg.warn { background: rgba(232, 149, 47, .12); color: #F5C98B; border-color: rgba(232, 149, 47, .3); }
        .premium-dark .empty-sub .ico, .premium-dark .payment .ico { background: rgba(124, 196, 245, .12); color: var(--pm-glow); }

        .premium-dark .plan {
            background: var(--pm-card-2);
            border-color: var(--pm-line);
            color: var(--pm-text);
        }
        .premium-dark .plan:hover { border-color: rgba(124, 196, 245, .5); box-shadow: 0 18px 40px rgba(0, 0, 0, .35); }
        .premium-dark .plan p, .premium-dark .price small { color: var(--pm-muted); }
        .premium-dark .price { color: #fff; }
        .premium-dark .plan li::before { color: var(--pm-glow); }
        .premium-dark .plan .btn-navy {
            background: rgba(124, 196, 245, .12); color: var(--pm-ice);
            border: 1px solid rgba(124, 196, 245, .35);
        }
        .premium-dark .plan .btn-navy:hover { background: rgba(124, 196, 245, .22); }
        .premium-dark .plan.featured {
            background: linear-gradient(160deg, #1B5A94 0%, #0F2A4A 70%);
            border: 1px solid rgba(124, 196, 245, .7);
            box-shadow: 0 0 0 1px rgba(124, 196, 245, .25), 0 0 46px rgba(124, 196, 245, .3);
            transform: translateY(-6px);
        }
        .premium-dark .plan.featured:hover { transform: translateY(-8px); }
        .premium-dark .plan.featured .price { color: var(--pm-ice); }
        .premium-dark .plan.featured .btn-navy {
            background: linear-gradient(90deg, #7CC4F5, #CFE9FF); color: #06213F; border: 0;
            box-shadow: 0 8px 24px rgba(124, 196, 245, .35);
        }
        .premium-dark .plan-tag { background: linear-gradient(90deg, #7CC4F5, #CFE9FF); color: #06213F; }

        .premium-dark .payment { border-bottom-color: var(--pm-line); }
        .premium-dark .payment strong { color: #fff; }
        .premium-dark .payment .ref, .premium-dark .payment .date { color: var(--pm-muted); }
        @media (max-width: 760px) { .premium-dark .plan.featured { transform: none; } }
    </style>
</head>
<body class="premium-dark">

    <!-- NAVBAR -->
    <nav class="pf-nav">
        <a href="<?= base_url('index2') ?>" class="pf-logo">swapy<span>.</span></a>
        <div class="pf-links">
            <a href="<?= base_url('index2') ?>">Inicio</a>
            <a href="<?= base_url('index2') ?>">Publicar</a>
            <a href="<?= base_url('chat') ?>">Mensajes</a>
            <a href="<?= base_url('perfil') ?>">Perfil</a>
            <a href="<?= base_url('premium') ?>" class="active">Premium</a>
        </div>
    </nav>

    <header class="ac-banner">
        <div class="ac-banner-inner">
            <a class="ac-back back" href="<?= base_url('perfil') ?>"><i class="fas fa-arrow-left"></i> Volver a mi perfil</a>
            <span class="pm-crown"><i class="fas fa-crown"></i> Swapy Premium</span>
            <h1>Mi <span>Premium</span></h1>
            <p class="lead">Consulta el estado de tu suscripción y los pagos registrados en tu cuenta.</p>
        </div>
    </header>

    <main class="ac-wrap">

        <?php if (!empty($mensaje)): ?>
            <p class="msg ok notice" role="status"><i class="fas fa-info-circle"></i> <span><?= esc($mensaje) ?></span></p>
        <?php endif; ?>

        <section class="ac-card" aria-labelledby="resumen-titulo">
            <?php if ($vigente && $suscripcion): ?>
                <div class="summary-head">
                    <div>
                        <h2 id="resumen-titulo">Resumen</h2>
                        <p class="ac-sub">Tus productos aparecen destacados como VIP.</p>
                    </div>
                    <span class="status"><i class="fas fa-star"></i> <?= esc($suscripcion['estado']) ?></span>
                </div>
                <div class="details">
                    <div class="detail main"><small>Plan</small><strong><?= esc($suscripcion['plan'] ?: 'Sin especificar') ?></strong></div>
                    <div class="detail"><small>Fecha de inicio</small><strong><?= !empty($suscripcion['fecha_inicio']) ? esc(date('d/m/Y', strtotime($suscripcion['fecha_inicio']))) : '—' ?></strong></div>
                    <div class="detail"><small>Vencimiento</small><strong><?= !empty($suscripcion['fecha_fin']) ? esc(date('d/m/Y', strtotime($suscripcion['fecha_fin']))) : 'Sin vencimiento' ?></strong></div>
                </div>
                <?php if (($suscripcion['estado'] ?? '') === 'cancelado'): ?>
                    <p class="msg warn notice"><i class="fas fa-exclamation-triangle"></i> <span>La renovación está cancelada. Tu acceso sigue disponible hasta el vencimiento.</span></p>
                <?php else: ?>
                    <form class="cancel-row actions-premium" action="<?= base_url('premium/cancelar') ?>" method="post" onsubmit="return confirm('¿Deseas cancelar la renovación de tu suscripción?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger-ghost">Cancelar suscripción</button>
                        <span class="muted">Tu plan Premium está activo. Conservarás el acceso hasta la fecha de vencimiento.</span>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <h2 id="resumen-titulo">Resumen</h2>
                <div class="empty-sub" style="margin-top:14px;">
                    <span class="ico"><i class="far fa-star"></i></span>
                    <div>
                        <p><strong>Aún no tienes una suscripción Premium vigente.</strong></p>
                        <?php if ($suscripcion): ?>
                            <p class="muted">Último estado registrado: <?= esc($suscripcion['estado']) ?>.</p>
                        <?php endif; ?>
                        <p class="muted">Si ya realizaste un pago, contacta al equipo de Swapy para revisar el registro.</p>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <section class="ac-card" aria-labelledby="suscripcion-titulo">
            <h2 id="suscripcion-titulo"><?= $vigente ? 'Renovar tu suscripción' : 'Activa tu suscripción Premium' ?></h2>
            <p class="ac-sub">Elige la duración. Todas las opciones incluyen prioridad VIP para tus productos en el catálogo.</p>
            <div class="plans">
                <?php foreach ($duraciones as $meses => $opcion): ?>
                    <?php $destacado = (string) $meses === '3'; ?>
                    <article class="plan <?= $destacado ? 'featured' : '' ?>">
                        <?php if ($destacado): ?><span class="plan-tag">Más elegido</span><?php endif; ?>
                        <h3><?= esc($opcion['nombre']) ?></h3>
                        <div class="price">$<?= esc(number_format($opcion['precio'], 0, ',', '.')) ?> <small>COP</small></div>
                        <p>Tu producto aparece antes que los productos de clientes sin VIP.</p>
                        <ul>
                            <li>Etiqueta VIP en tus publicaciones</li>
                            <li>Prioridad en el catálogo</li>
                        </ul>
                        <form action="<?= base_url('premium/comprar') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="meses" value="<?= esc((string) $meses) ?>">
                            <button type="submit" class="btn btn-navy">Suscribirme ahora</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="simulated"><i class="fas fa-lock"></i> Pago procesado por Mercado Pago (modo de prueba). Tu suscripción se activa cuando el pago es aprobado.</p>
        </section>

        <section class="ac-card" aria-labelledby="pagos-titulo">
            <h2 id="pagos-titulo">Panel de pagos</h2>
            <p class="ac-sub">Historial de compras y renovaciones de esta cuenta.</p>
            <?php if (!empty($pagos)): ?>
                <div class="payments">
                    <?php foreach ($pagos as $pago): ?>
                        <article class="payment">
                            <span class="ico"><i class="fas fa-receipt"></i></span>
                            <div>
                                <strong><?= esc(ucfirst($pago['plan'])) ?> · $<?= esc(number_format((float) $pago['monto'], 0, ',', '.')) ?></strong>
                                <span class="ref">Referencia: <?= esc($pago['referencia']) ?></span>
                            </div>
                            <span class="date"><?= esc(date('d/m/Y H:i', strtotime($pago['creado_en']))) ?></span>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-sub" style="margin-top:14px;">
                    <span class="ico"><i class="fas fa-receipt"></i></span>
                    <p class="muted">Aún no hay pagos exitosos registrados.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
