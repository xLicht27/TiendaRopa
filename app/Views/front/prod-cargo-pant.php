<?php
// ================================================================================
// VISTA PRODUCTO: PROD-CARGO-PANT — Prenda casual 2 (Pantalón Chino Beige)
// Archivo: app/Views/front/prod-cargo-pant.php
// ================================================================================

$nombrePrenda = $producto['nombre'] ?? 'Pantalón Chino Beige';
$precioFinal  = $producto ? number_format((float)$producto['precio'], 2) : '75.00';
$stockActual  = $producto['stock'] ?? 0;
?>

<div class="contenedor">
    <div class="producto-detalle">

        <div class="producto-detalle__galeria" style="background: linear-gradient(135deg, #ede8df 0%, #d9d0c0 100%);">
            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-family:'Playfair Display',serif; font-size:clamp(4rem,10vw,8rem); color:rgba(120,100,70,0.15); font-style:italic;">
                Beige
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
                <?= htmlspecialchars($producto['descripcion'] ?? 'Pantalón de corte recto en gabardina de algodón. Tiro medio y bolsillos funcionales. El básico infaltable de cualquier guardarropa cápsula.', ENT_QUOTES, 'UTF-8') ?>
            </p>
            <div class="tallas__titulo">Talla (EU)</div>
            <div class="tallas__opciones">
                <?php foreach (['36', '38', '40', '42', '44', '46'] as $talla): ?>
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
                    <button type="submit" class="btn btn--primario" style="flex:1;" id="btn-prod2-agregar">Añadir al carrito</button>
                </form>
            <?php else: ?>
                <button class="btn btn--contorno btn--full" disabled id="btn-prod2-agotado">Agotado</button>
            <?php endif; ?>
            <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid var(--color-gris-medio); display:flex; flex-direction:column; gap:0.75rem; font-size:0.85rem; color:var(--color-gris-texto);">
                <span>✓ &nbsp; Algodón 100% de comercio justo</span>
                <span>✓ &nbsp; Lavable a máquina</span>
                <span>✓ &nbsp; Tinte natural vegetal</span>
            </div>
        </div>

    </div>
</div>
