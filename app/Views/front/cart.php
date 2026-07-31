<?php
// ================================================================================
// VISTA: CART — CARRITO DE COMPRAS
// Archivo: app/Views/front/cart.php
// ================================================================================
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <div class="breadcrumb">
            <a href="<?= URL_BASE ?>">Inicio</a> <span>/</span> <span>Carrito</span>
        </div>
        <h1 class="encabezado-pagina__titulo">Mi Carrito</h1>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">

        <?php if (!empty($_SESSION['mensaje_carrito'])): ?>
            <div class="alerta alerta--exito" role="status">
                <?= htmlspecialchars($_SESSION['mensaje_carrito'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['mensaje_carrito']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error_carrito'])): ?>
            <div class="alerta alerta--error" role="alert">
                <?= htmlspecialchars($_SESSION['error_carrito'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['error_carrito']); ?>
        <?php endif; ?>

        <?php if (empty($itemsCarrito)): ?>

            <div class="carrito-vacio">
                <div class="carrito-vacio__icono" aria-hidden="true">◻</div>
                <h2 style="font-family:'Playfair Display',serif; font-weight:400; font-size:1.8rem; margin-bottom:0.75rem;">
                    Tu carrito está vacío
                </h2>
                <p style="color:var(--color-gris-texto); margin-bottom:2rem;">
                    Descubre nuestras piezas minimalistas y añade tus favoritas.
                </p>
                <a href="<?= URL_BASE ?>tienda" class="btn btn--primario" id="btn-carrito-explorar">Explorar la tienda</a>
            </div>

        <?php else: ?>

            <div class="carrito__layout">

                <div>
                    <form action="<?= URL_BASE ?>carrito/actualizar" method="POST" id="formulario-carrito">
                        <table class="tabla-carrito" role="table">
                            <thead>
                                <tr>
                                    <th scope="col">Producto</th>
                                    <th scope="col">Precio</th>
                                    <th scope="col">Cantidad</th>
                                    <th scope="col">Subtotal</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($itemsCarrito as $item): ?>
                                    <tr>
                                        <td>
                                            <div style="display:flex; gap:1rem; align-items:center;">
                                                <?php
                                                    $rutaImagen = RAIZ_PUBLIC . 'assets/img/' . $item['imagen'];
                                                    $tieneImagen = !empty($item['imagen']) && $item['imagen'] !== 'placeholder.jpg' && file_exists($rutaImagen);
                                                ?>
                                                <?php if ($tieneImagen): ?>
                                                    <img src="<?= URL_BASE ?>assets/img/<?= htmlspecialchars($item['imagen'], ENT_QUOTES, 'UTF-8') ?>"
                                                         alt="<?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                                         class="carrito-item__imagen">
                                                <?php else: ?>
                                                    <div class="carrito-item__imagen" style="display:flex; align-items:center; justify-content:center; font-size:1.5rem; color:var(--color-gris-medio);">◻</div>
                                                <?php endif; ?>
                                                <span class="carrito-item__nombre">
                                                    <?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td><?= MONEDA ?> <?= number_format((float)$item['precio'], 2) ?></td>
                                        <td>
                                            <input
                                                type="number"
                                                name="cantidades[<?= (int)$item['id'] ?>]"
                                                value="<?= (int)$item['cantidad'] ?>"
                                                min="0"
                                                max="99"
                                                class="cantidad-input"
                                                aria-label="Cantidad de <?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                            >
                                        </td>
                                        <td><strong><?= MONEDA ?> <?= number_format((float)$item['precio'] * (int)$item['cantidad'], 2) ?></strong></td>
                                        <td>
                                            <a href="<?= URL_BASE ?>carrito/eliminar?id=<?= (int)$item['id'] ?>" class="enlace-eliminar" id="btn-carrito-quitar-<?= (int)$item['id'] ?>" onclick="return confirm('¿Eliminar este producto?')">
                                                Quitar
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid var(--color-gris-medio);">
                            <a href="<?= URL_BASE ?>tienda" class="btn btn--contorno btn--sm" id="btn-carrito-seguir">← Seguir comprando</a>
                            <button type="submit" class="btn btn--sm" style="color:var(--color-gris-texto); border:1px solid var(--color-gris-medio);" id="btn-carrito-actualizar">Actualizar carrito</button>
                        </div>
                    </form>
                </div>

                <div class="resumen-pedido">
                    <p class="resumen-pedido__titulo">Resumen del Pedido</p>
                    <div class="resumen-linea">
                        <span>Subtotal</span>
                        <span><?= MONEDA ?> <?= number_format($totalCarrito, 2) ?></span>
                    </div>
                    <div class="resumen-linea">
                        <span>Envío</span>
                        <span><?= $totalCarrito >= 100 ? 'Gratuito' : 'S/. 10.00' ?></span>
                    </div>
                    <?php if ($totalCarrito < 100): ?>
                        <p style="font-size:0.8rem; color:var(--color-acento); margin-bottom:1rem;">
                            Envío gratuito desde <?= MONEDA ?> 100.00. 
                        </p>
                    <?php endif; ?>
                    <div class="resumen-total">
                        <span>Total</span>
                        <span><?= MONEDA ?> <?= number_format($totalCarrito + ($totalCarrito >= 100 ? 0 : 10), 2) ?></span>
                    </div>
                    <a href="<?= URL_BASE ?>checkout" class="btn btn--primario btn--full" style="margin-top:1.5rem;" id="btn-carrito-checkout">
                        Proceder al Checkout
                    </a>
                </div>

            </div>

        <?php endif; ?>

    </div>
</section>
