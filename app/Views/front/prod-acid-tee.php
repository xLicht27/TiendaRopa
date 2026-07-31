<?php
// ================================================================================
// VISTA PRODUCTO: PROD-ACID-TEE — Prenda casual 4 (Camiseta Básica Gris)
// Archivo: app/Views/front/prod-acid-tee.php
// ================================================================================

$nombrePrenda = $producto['nombre'] ?? 'Camiseta Básica Gris Melange';
$precioFinal  = $producto ? number_format((float)$producto['precio'], 2) : '35.00';
$stockActual  = $producto['stock'] ?? 0;
?>

<div class="contenedor">
    <div class="producto-detalle">

        <div class="producto-detalle__galeria" style="background: linear-gradient(160deg, #e8e8e8 0%, #d0d0d0 100%);">
            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-family:'Playfair Display',serif; font-size:clamp(4rem,10vw,8rem); color:rgba(100,100,100,0.12); font-style:italic; letter-spacing:-0.03em;">
                Melange
            </div>
        </div>

        <div class="producto-detalle__info">
            <div class="breadcrumb" style="margin-bottom:1.5rem; justify-content:flex-start;">
                <a href="<?= URL_BASE ?>">Inicio</a> <span>/</span>
                <a href="<?= URL_BASE ?>coleccion/basicos">Básicos</a> <span>/</span>
                <span><?= htmlspecialchars($nombrePrenda, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <p class="producto-detalle__categoria">Básico Esencial</p>
            <h1 class="producto-detalle__nombre"><?= htmlspecialchars($nombrePrenda, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="producto-detalle__precio"><?= MONEDA ?> <?= $precioFinal ?></p>
            <p class="producto-detalle__descripcion">
                <?= htmlspecialchars($producto['descripcion'] ?? 'Camiseta de cuello redondo en mezcla algodón-modal. Textura suave al tacto, lavado enzimático para acabado vintage. El básico definitivo.', ENT_QUOTES, 'UTF-8') ?>
            </p>
            <div class="tallas__titulo">Talla</div>
            <div class="tallas__opciones">
                <?php foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $talla): ?>
                    <button type="button" class="talla-btn" data-talla="<?= $talla ?>"><?= $talla ?></button>
                <?php endforeach; ?>
            </div>
            <p class="stock-info">Stock: <span><?= $stockActual > 0 ? "Disponible ({$stockActual} unidades)" : 'Agotado' ?></span></p>
            <?php if ($stockActual > 0): ?>
                <form action="<?= URL_BASE ?>carrito/agregar" method="POST" style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <input type="hidden" name="producto_id" value="<?= (int)($producto['id'] ?? 0) ?>">
                    <input type="hidden" name="retorno" value="carrito">
                    <input type="hidden" id="talla-seleccionada" name="talla" value="">
                    <input type="number" name="cantidad" value="1" min="1" max="<?= $stockActual ?>" class="cantidad-input" aria-label="Cantidad">
                    <button type="submit" class="btn btn--primario" style="flex:1;" id="btn-prod4-agregar">Añadir al carrito</button>
                </form>
            <?php else: ?>
                <button class="btn btn--contorno btn--full" disabled id="btn-prod4-agotado">Agotado</button>
            <?php endif; ?>
            <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid var(--color-gris-medio); display:flex; flex-direction:column; gap:0.75rem; font-size:0.85rem; color:var(--color-gris-texto);">
                <span>✓ &nbsp; 60% algodón / 40% modal</span>
                <span>✓ &nbsp; Lavado pre-encogido</span>
                <span>✓ &nbsp; Múltiples unidades con descuento</span>
            </div>
        </div>

    </div>
</div>
