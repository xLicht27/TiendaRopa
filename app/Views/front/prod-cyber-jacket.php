<?php
// ================================================================================
// VISTA PRODUCTO: PROD-CYBER-JACKET — Prenda casual 3 (Hoodie Terry Crema)
// Archivo: app/Views/front/prod-cyber-jacket.php
// ================================================================================

$nombrePrenda = $producto['nombre'] ?? 'Hoodie Terry Crema';
$precioFinal  = $producto ? number_format((float)$producto['precio'], 2) : '120.00';
$stockActual  = $producto['stock'] ?? 0;
?>

<div class="contenedor">
    <div class="producto-detalle">

        <div class="producto-detalle__galeria" style="background: linear-gradient(160deg, #f5f0ea, #ede8df);">
            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-family:'Playfair Display',serif; font-size:clamp(4rem,10vw,8rem); color:rgba(201,169,110,0.2); font-style:italic;">
                Terry
            </div>
        </div>

        <div class="producto-detalle__info">
            <div class="breadcrumb" style="margin-bottom:1.5rem; justify-content:flex-start;">
                <a href="<?= URL_BASE ?>">Inicio</a> <span>/</span>
                <a href="<?= URL_BASE ?>coleccion/basicos">Básicos</a> <span>/</span>
                <span><?= htmlspecialchars($nombrePrenda, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <p class="producto-detalle__categoria">Colección Básicos</p>
            <h1 class="producto-detalle__nombre"><?= htmlspecialchars($nombrePrenda, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="producto-detalle__precio"><?= MONEDA ?> <?= $precioFinal ?></p>
            <p class="producto-detalle__descripcion">
                <?= htmlspecialchars($producto['descripcion'] ?? 'Sudadera de tejido terry rizado en tono crema. Interior cepillado. Capucha doble capa y cordón plano. Oversize con caída perfecta.', ENT_QUOTES, 'UTF-8') ?>
            </p>
            <div class="tallas__titulo">Talla (Oversize — pide una talla menos de lo habitual)</div>
            <div class="tallas__opciones">
                <?php foreach (['XS/S', 'M/L', 'XL/XXL'] as $talla): ?>
                    <button type="button" class="talla-btn" data-talla="<?= $talla ?>" style="width:70px; font-size:0.75rem;"><?= $talla ?></button>
                <?php endforeach; ?>
            </div>
            <p class="stock-info">Stock: <span><?= $stockActual > 0 ? "Disponible ({$stockActual} unidades)" : 'Agotado' ?></span></p>
            <?php if ($stockActual > 0): ?>
                <form action="<?= URL_BASE ?>carrito/agregar" method="POST" style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <input type="hidden" name="producto_id" value="<?= (int)($producto['id'] ?? 0) ?>">
                    <input type="hidden" name="retorno" value="carrito">
                    <input type="hidden" id="talla-seleccionada" name="talla" value="">
                    <input type="number" name="cantidad" value="1" min="1" max="<?= $stockActual ?>" class="cantidad-input" aria-label="Cantidad">
                    <button type="submit" class="btn btn--primario" style="flex:1;" id="btn-prod3-agregar">Añadir al carrito</button>
                </form>
            <?php else: ?>
                <button class="btn btn--contorno btn--full" disabled id="btn-prod3-agotado">Agotado</button>
            <?php endif; ?>
            <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid var(--color-gris-medio); display:flex; flex-direction:column; gap:0.75rem; font-size:0.85rem; color:var(--color-gris-texto);">
                <span>✓ &nbsp; Terry rizado 380g/m² — extra suave</span>
                <span>✓ &nbsp; Sin blanqueadores ópticos</span>
                <span>✓ &nbsp; Diseño unisex</span>
            </div>
        </div>

    </div>
</div>
