<?php
// ================================================================================
// VISTA PRODUCTO: PROD-HOODIE-V1 — Prenda casual 1 (Camisa de Lino Blanco)
// Archivo: app/Views/front/prod-hoodie-v1.php
// ================================================================================

$nombrePrenda = $producto['nombre'] ?? 'Camisa de Lino Blanco';
$precioFinal  = $producto ? number_format((float)$producto['precio'], 2) : '89.00';
$stockActual  = $producto['stock'] ?? 0;
?>

<div class="contenedor">
    <div class="producto-detalle">

        <div class="producto-detalle__galeria" style="background: linear-gradient(135deg, #f5f0ea 0%, #ede4d4 100%);">
            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-family:'Playfair Display',serif; font-size:clamp(5rem,12vw,10rem); color:rgba(201,169,110,0.18); font-style:italic;">
                Lino
            </div>
        </div>

        <div class="producto-detalle__info">
            <div class="breadcrumb" style="margin-bottom:1.5rem; justify-content:flex-start;">
                <a href="<?= URL_BASE ?>">Inicio</a> <span>/</span>
                <a href="<?= URL_BASE ?>coleccion/lino">Lino</a> <span>/</span>
                <span><?= htmlspecialchars($nombrePrenda, ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <p class="producto-detalle__categoria">Colección Lino</p>
            <h1 class="producto-detalle__nombre"><?= htmlspecialchars($nombrePrenda, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="producto-detalle__precio"><?= MONEDA ?> <?= $precioFinal ?></p>

            <p class="producto-detalle__descripcion">
                <?= htmlspecialchars($producto['descripcion'] ?? 'Camisa confeccionada en lino 100% natural. Corte relajado, cuello mao y botones de nácar. Perfecta para el verano urbano.', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <div class="tallas__titulo">Talla</div>
            <div class="tallas__opciones">
                <?php foreach (['XS', 'S', 'M', 'L', 'XL'] as $talla): ?>
                    <button type="button" class="talla-btn" data-talla="<?= $talla ?>" aria-label="Talla <?= $talla ?>"><?= $talla ?></button>
                <?php endforeach; ?>
            </div>

            <p class="stock-info">
                Stock: <span><?= $stockActual > 0 ? "Disponible ({$stockActual} unidades)" : 'Agotado' ?></span>
            </p>

            <?php if ($stockActual > 0): ?>
                <form action="<?= URL_BASE ?>carrito/agregar" method="POST" style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <input type="hidden" name="producto_id" value="<?= (int)($producto['id'] ?? 0) ?>">
                    <input type="hidden" name="retorno" value="carrito">
                    <input type="hidden" name="talla" id="talla-seleccionada" value="">
                    <input type="number" name="cantidad" id="cantidad-hoodie" value="1" min="1" max="<?= $stockActual ?>" class="cantidad-input" aria-label="Cantidad">
                    <button type="submit" class="btn btn--primario" style="flex:1;" id="btn-prod1-agregar">Añadir al carrito</button>
                </form>
            <?php else: ?>
                <button class="btn btn--contorno btn--full" disabled id="btn-prod1-agotado">Agotado</button>
            <?php endif; ?>

            <div style="margin-top:2rem; padding-top:2rem; border-top:1px solid var(--color-gris-medio);">
                <div style="display:flex; flex-direction:column; gap:0.75rem; font-size:0.85rem; color:var(--color-gris-texto);">
                    <span>✓ &nbsp; Envío gratuito en pedidos +<?= MONEDA ?> 100</span>
                    <span>✓ &nbsp; Devoluciones gratuitas 30 días</span>
                    <span>✓ &nbsp; Lino 100% natural certificado</span>
                </div>
            </div>
        </div>

    </div>
</div>
