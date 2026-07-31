<?php
// ================================================================================
// VISTA PRODUCTO: PROD-MASK-TECH — Prenda casual 5 (Bolso Tote de Lona)
// Archivo: app/Views/front/prod-mask-tech.php
// ================================================================================

$nombrePrenda = $producto['nombre'] ?? 'Bolso Tote de Lona Natural';
$precioFinal  = $producto ? number_format((float)$producto['precio'], 2) : '55.00';
$stockActual  = $producto['stock'] ?? 0;
?>

<div class="contenedor">
    <div class="producto-detalle">

        <div class="producto-detalle__galeria" style="background: linear-gradient(160deg, #f0ece4 0%, #e0d8cc 100%);">
            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-family:'Playfair Display',serif; font-size:clamp(3rem,8vw,6rem); color:rgba(150,130,100,0.18); font-style:italic; text-align:center; padding:2rem;">
                Lona<br>Natural
            </div>
        </div>

        <div class="producto-detalle__info">
            <div class="breadcrumb" style="margin-bottom:1.5rem; justify-content:flex-start;">
                <a href="<?= URL_BASE ?>">Inicio</a> <span>/</span>
                <a href="<?= URL_BASE ?>coleccion/accesorios">Accesorios</a> <span>/</span>
                <span><?= htmlspecialchars($nombrePrenda, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <p class="producto-detalle__categoria">Accesorios</p>
            <h1 class="producto-detalle__nombre"><?= htmlspecialchars($nombrePrenda, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="producto-detalle__precio"><?= MONEDA ?> <?= $precioFinal ?></p>
            <p class="producto-detalle__descripcion">
                <?= htmlspecialchars($producto['descripcion'] ?? 'Bolso de mano en lona 100% algodón sin blanquear. Asas largas reforzadas, interior con bolsillo de cierre. Diseño sin branding. Tamaño XL para el día a día.', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <div style="margin-bottom:1.5rem; padding:1.25rem; background:var(--color-gris-claro); border:1px solid var(--color-gris-medio);">
                <p style="font-size:0.75rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; margin-bottom:0.75rem;">Especificaciones</p>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.5rem; font-size:0.85rem; color:var(--color-gris-texto);">
                    <span>Material: Lona algodón</span>
                    <span>Capacidad: ~25L</span>
                    <span>Ancho: 40 cm</span>
                    <span>Alto: 42 cm</span>
                    <span>Asa: 60 cm</span>
                    <span>Cierre: Magnético</span>
                </div>
            </div>

            <p class="stock-info">Stock: <span><?= $stockActual > 0 ? "Disponible ({$stockActual} unidades)" : 'Agotado' ?></span></p>
            <?php if ($stockActual > 0): ?>
                <form action="<?= URL_BASE ?>carrito/agregar" method="POST" style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <input type="hidden" name="producto_id" value="<?= (int)($producto['id'] ?? 0) ?>">
                    <input type="hidden" name="retorno" value="carrito">
                    <input type="number" name="cantidad" value="1" min="1" max="<?= $stockActual ?>" class="cantidad-input" aria-label="Cantidad">
                    <button type="submit" class="btn btn--primario" style="flex:1;" id="btn-prod5-agregar">Añadir al carrito</button>
                </form>
            <?php else: ?>
                <button class="btn btn--contorno btn--full" disabled id="btn-prod5-agotado">Agotado</button>
            <?php endif; ?>
        </div>

    </div>
</div>
