<?php
// ================================================================================
// VISTA: PROFILE — PERFIL DEL USUARIO AUTENTICADO
// Archivo: app/Views/front/profile.php
// ================================================================================
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <div class="breadcrumb">
            <a href="<?= URL_BASE ?>">Inicio</a> <span>/</span> <span>Mi Perfil</span>
        </div>
        <h1 class="encabezado-pagina__titulo">Mi Cuenta</h1>
    </div>
</div>

<div class="contenedor">
    <div class="perfil-layout">

        <aside class="perfil-sidebar">
            <div class="perfil-avatar" aria-hidden="true">
                <?= htmlspecialchars(mb_substr($usuario['nombre'] ?? 'U', 0, 1), ENT_QUOTES, 'UTF-8') ?>
            </div>
            <h2 class="perfil-nombre"><?= htmlspecialchars($usuario['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="perfil-rol"><?= htmlspecialchars($usuario['rol'] ?? 'cliente', ENT_QUOTES, 'UTF-8') ?></p>

            <div style="margin-top: 2rem; display: flex; flex-direction: column; gap: 0.75rem;">
                <a href="<?= URL_BASE ?>carrito" class="btn btn--contorno btn--sm" id="btn-perfil-carrito">Mi Carrito</a>
                <?php if (($usuario['rol'] ?? '') === 'admin'): ?>
                    <a href="<?= URL_BASE ?>admin" class="btn btn--acento btn--sm" id="btn-perfil-admin">Panel Admin</a>
                <?php endif; ?>
                <a href="<?= URL_BASE ?>logout" class="btn btn--sm" style="color:var(--color-error); border:1px solid var(--color-error);" id="btn-cerrar-sesion">
                    Cerrar Sesión
                </a>
            </div>
        </aside>

        <div>
            <?php if (!empty($_SESSION['pedido_confirmado'])): ?>
                <div class="alerta alerta--exito" role="alert">
                    ✓ ¡Tu pedido ha sido procesado exitosamente! Gracias por comprar en AURA.
                </div>
                <?php unset($_SESSION['pedido_confirmado']); ?>
            <?php endif; ?>

            <div class="admin-tarjeta">
                <h3 style="font-family: 'Playfair Display', serif; font-weight:400; font-size:1.2rem; margin-bottom:1.5rem;">
                    Información de la cuenta
                </h3>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                    <div>
                        <p style="font-size:0.72rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--color-gris-texto); margin-bottom:0.25rem;">Nombre</p>
                        <p style="font-size:0.95rem;"><?= htmlspecialchars($usuario['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div>
                        <p style="font-size:0.72rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--color-gris-texto); margin-bottom:0.25rem;">Correo</p>
                        <p style="font-size:0.95rem;"><?= htmlspecialchars($usuario['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div>
                        <p style="font-size:0.72rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--color-gris-texto); margin-bottom:0.25rem;">Rol</p>
                        <p style="font-size:0.95rem;"><?= htmlspecialchars(ucfirst($usuario['rol'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div>
                        <p style="font-size:0.72rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--color-gris-texto); margin-bottom:0.25rem;">Miembro desde</p>
                        <p style="font-size:0.95rem;"><?= date('d \d\e F, Y', strtotime($usuario['creado_en'] ?? 'now')) ?></p>
                    </div>
                </div>
            </div>

            <div class="admin-tarjeta">
                <h3 style="font-family: 'Playfair Display', serif; font-weight:400; font-size:1.2rem; margin-bottom:1.5rem;">
                    Descubre nuestra tienda
                </h3>
                <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1rem;">
                    <a href="<?= URL_BASE ?>coleccion/basicos" class="btn btn--contorno btn--sm" id="btn-perfil-basicos">Básicos</a>
                    <a href="<?= URL_BASE ?>coleccion/lino" class="btn btn--contorno btn--sm" id="btn-perfil-lino">Lino</a>
                    <a href="<?= URL_BASE ?>coleccion/accesorios" class="btn btn--contorno btn--sm" id="btn-perfil-acc">Accesorios</a>
                </div>
            </div>
        </div>

    </div>
</div>
