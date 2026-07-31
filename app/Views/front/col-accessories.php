<?php
// ================================================================================
// VISTA: COL-ACCESSORIES — COLECCIÓN ACCESORIOS
// Archivo: app/Views/front/col-accessories.php
// ================================================================================
?>

<div class="banner-coleccion" style="background: linear-gradient(135deg, #2c2a28 0%, #4a4540 100%);">
    <div class="contenedor">
        <div class="banner-coleccion__texto">
            <div class="breadcrumb" style="color:rgba(255,255,255,0.5); justify-content:flex-start; margin-bottom:0.75rem;">
                <a href="<?= URL_BASE ?>" style="color:rgba(255,255,255,0.5);">Inicio</a>
                <span>/</span>
                <span>Accesorios</span>
            </div>
            <h1 class="banner-coleccion__titulo">
                <?= htmlspecialchars($nombreColeccion, ENT_QUOTES, 'UTF-8') ?>
            </h1>
            <p class="banner-coleccion__descripcion">
                Los detalles que elevan cada look. Materiales naturales, diseño funcional.
            </p>
        </div>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
            <p style="font-size:0.88rem; color:var(--color-gris-texto);">
                <?= count($listaProductos) ?> piezas en esta colección
            </p>
            <a href="<?= URL_BASE ?>tienda" class="btn btn--contorno btn--sm" id="btn-acc-ver-todo">Ver todo el catálogo</a>
        </div>
        <?php if (empty($listaProductos)): ?>
            <div style="text-align:center; padding:5rem 0;">
                <p style="color:var(--color-gris-texto);">No hay accesorios disponibles.</p>
            </div>
        <?php else: ?>
            <div class="productos__grid">
                <?php foreach ($listaProductos as $producto): ?>
                    <article class="tarjeta-producto" data-animar>
                        <div class="tarjeta-producto__imagen-wrap" style="background: #f0ede8;">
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
                                    <span>Accesorio</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="tarjeta-producto__cuerpo">
                            <h2 class="tarjeta-producto__nombre"><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p style="font-size:0.85rem; color:var(--color-gris-texto); margin-bottom:0.75rem; line-height:1.6;">
                                <?= htmlspecialchars(mb_substr($producto['descripcion'], 0, 80), ENT_QUOTES, 'UTF-8') ?>…
                            </p>
                            <p class="tarjeta-producto__precio"><?= MONEDA ?> <?= number_format((float)$producto['precio'], 2) ?></p>
                            <form action="<?= URL_BASE ?>carrito/agregar" method="POST">
                                <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">
                                <input type="hidden" name="cantidad" value="1">
                                <input type="hidden" name="retorno" value="coleccion/accesorios">
                                <button type="submit" class="btn btn--contorno tarjeta-producto__accion" id="btn-acc-agregar-<?= (int)$producto['id'] ?>">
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
