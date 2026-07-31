<?php
// ================================================================================
// VISTA: SHOP — CATÁLOGO GENERAL DE PRODUCTOS
// Archivo: app/Views/front/shop.php
// ================================================================================
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <div class="breadcrumb">
            <a href="<?= URL_BASE ?>">Inicio</a> <span>/</span> <span>Tienda</span>
        </div>
        <h1 class="encabezado-pagina__titulo">Tienda</h1>
        <p class="encabezado-pagina__subtitulo">
            <?= count($listaProductos) ?> productos disponibles
        </p>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">

            <form action="<?= URL_BASE ?>tienda" method="GET" id="formulario-busqueda" style="display:flex; gap:0.5rem;">
                <input
                    class="formulario-input"
                    type="search"
                    name="q"
                    id="campo-busqueda"
                    placeholder="Buscar productos..."
                    value="<?= htmlspecialchars($termino ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    style="width:260px;"
                >
                <button type="submit" class="btn btn--primario btn--sm" id="btn-buscar">Buscar</button>
            </form>

            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                <a href="<?= URL_BASE ?>coleccion/basicos" class="btn btn--contorno btn--sm" id="btn-filtro-basicos">Básicos</a>
                <a href="<?= URL_BASE ?>coleccion/lino" class="btn btn--contorno btn--sm" id="btn-filtro-lino">Lino</a>
                <a href="<?= URL_BASE ?>coleccion/accesorios" class="btn btn--contorno btn--sm" id="btn-filtro-acc">Accesorios</a>
            </div>

        </div>

        <?php if (!empty($termino)): ?>
            <div class="alerta alerta--info" role="status">
                Resultados para: <strong>"<?= htmlspecialchars($termino, ENT_QUOTES, 'UTF-8') ?>"</strong>
                — <?= count($listaProductos) ?> encontrado(s).
                <a href="<?= URL_BASE ?>tienda" style="margin-left:1rem; color:inherit; text-decoration:underline;" id="link-limpiar-busqueda">Limpiar</a>
            </div>
        <?php endif; ?>

        <?php if (empty($listaProductos)): ?>
            <div style="text-align:center; padding:5rem 0;">
                <p style="font-size:3rem; color:var(--color-gris-medio); margin-bottom:1rem;">◻</p>
                <h2 style="font-family:'Playfair Display',serif; font-weight:400; margin-bottom:0.5rem;">Sin resultados</h2>
                <p style="color:var(--color-gris-texto);">No encontramos productos para esa búsqueda.</p>
            </div>
        <?php else: ?>
            <div class="productos__grid">
                <?php foreach ($listaProductos as $indice => $producto): ?>
                    <article class="tarjeta-producto" data-animar>
                        <div class="tarjeta-producto__imagen-wrap">
                            <?php
                                $rutaImagen = RAIZ_PUBLIC . 'assets/img/' . $producto['imagen'];
                                $tieneImagen = !empty($producto['imagen']) && $producto['imagen'] !== 'placeholder.jpg' && file_exists($rutaImagen);
                            ?>
                            <?php if ($tieneImagen): ?>
                                <img src="<?= URL_BASE ?>assets/img/<?= htmlspecialchars($producto['imagen'], ENT_QUOTES, 'UTF-8') ?>"
                                     alt="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                     class="tarjeta-producto__imagen">
                            <?php else: ?>
                                <div class="tarjeta-producto__placeholder">
                                    <div class="tarjeta-producto__placeholder-icono">◻</div>
                                    <span><?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            <?php endif; ?>
                            <span class="tarjeta-producto__categoria">
                                <?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                        <div class="tarjeta-producto__cuerpo">
                            <h2 class="tarjeta-producto__nombre">
                                <?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>
                            </h2>
                            <p class="tarjeta-producto__precio"><?= MONEDA ?> <?= number_format((float)$producto['precio'], 2) ?></p>
                            <form action="<?= URL_BASE ?>carrito/agregar" method="POST">
                                <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">
                                <input type="hidden" name="cantidad" value="1">
                                <input type="hidden" name="retorno" value="tienda">
                                <button type="submit" class="btn btn--contorno tarjeta-producto__accion" id="btn-shop-agregar-<?= (int)$producto['id'] ?>">
                                    Añadir al carrito
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
