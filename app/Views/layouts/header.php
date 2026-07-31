<?php

// ================================================================================
// AURA E-COMMERCE — LAYOUT: HEADER / CABECERA GLOBAL
// Archivo: app/Views/layouts/header.php
// Descripción: Plantilla de cabecera reutilizable. Carga global.css siempre y
//              los CSS/JS específicos de cada vista usando las variables
//              $archivosCss y $archivosJs inyectadas por el controlador.
// ================================================================================

$carrito        = new Carrito();
$itemsEnCarrito = $carrito->contarItems();
$urlActual      = trim($_GET['url'] ?? '', '/');

function esRutaActiva(string $ruta, string $urlActual): string {
    return $ruta === $urlActual ? 'activo' : '';
}

$archivosCss = $archivosCss ?? [];
$archivosJs  = $archivosJs  ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AURA — Ropa casual y refinada. Minimalismo consciente para el día a día.">
    <meta name="theme-color" content="#c9a96e">
    <title><?= htmlspecialchars($tituloPagina ?? 'AURA', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= URL_BASE ?>assets/css/global.css">

    <?php foreach ($archivosCss as $archivoCss): ?>
        <link rel="stylesheet" href="<?= URL_BASE ?>assets/css/<?= htmlspecialchars($archivoCss, ENT_QUOTES, 'UTF-8') ?>">
    <?php endforeach; ?>
</head>
<body>

<header class="header" role="banner">
    <div class="header__inner">

        <a href="<?= URL_BASE ?>" class="header__logo" aria-label="AURA — Inicio">
            AU<span>R</span>A
        </a>

        <nav class="header__nav" role="navigation" aria-label="Navegación principal">
            <a href="<?= URL_BASE ?>tienda"               class="<?= esRutaActiva('tienda', $urlActual) ?>">Tienda</a>
            <a href="<?= URL_BASE ?>coleccion/basicos"    class="<?= esRutaActiva('coleccion/basicos', $urlActual) ?>">Básicos</a>
            <a href="<?= URL_BASE ?>coleccion/lino"       class="<?= esRutaActiva('coleccion/lino', $urlActual) ?>">Lino</a>
            <a href="<?= URL_BASE ?>coleccion/accesorios" class="<?= esRutaActiva('coleccion/accesorios', $urlActual) ?>">Accesorios</a>
            <a href="<?= URL_BASE ?>nosotros"             class="<?= esRutaActiva('nosotros', $urlActual) ?>">Nosotros</a>
            <a href="<?= URL_BASE ?>contacto"             class="<?= esRutaActiva('contacto', $urlActual) ?>">Contacto</a>
        </nav>

        <div class="header__acciones">
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <a href="<?= URL_BASE ?>perfil" class="header__icono" title="Mi perfil">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    <span><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php else: ?>
                <a href="<?= URL_BASE ?>login" class="header__icono" title="Iniciar sesión">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    <span>Cuenta</span>
                </a>
            <?php endif; ?>

            <a href="<?= URL_BASE ?>carrito" class="header__icono" title="Carrito de compras" id="btn-carrito">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                <?php if ($itemsEnCarrito > 0): ?>
                    <span class="carrito-badge" aria-label="<?= $itemsEnCarrito ?> artículos en carrito"><?= $itemsEnCarrito ?></span>
                <?php endif; ?>
            </a>

            <button class="header__menu-toggle" id="boton-menu" aria-label="Abrir menú" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

    </div>

    <nav class="nav-movil" id="nav-movil" aria-label="Menú móvil">
        <a href="<?= URL_BASE ?>tienda">Tienda</a>
        <a href="<?= URL_BASE ?>coleccion/basicos">Básicos</a>
        <a href="<?= URL_BASE ?>coleccion/lino">Lino</a>
        <a href="<?= URL_BASE ?>coleccion/accesorios">Accesorios</a>
        <a href="<?= URL_BASE ?>nosotros">Nosotros</a>
        <a href="<?= URL_BASE ?>contacto">Contacto</a>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="<?= URL_BASE ?>perfil">Mi Perfil</a>
            <a href="<?= URL_BASE ?>logout">Cerrar Sesión</a>
        <?php else: ?>
            <a href="<?= URL_BASE ?>login">Iniciar Sesión</a>
            <a href="<?= URL_BASE ?>register">Crear Cuenta</a>
        <?php endif; ?>
    </nav>
</header>

<main id="contenido-principal" tabindex="-1">
