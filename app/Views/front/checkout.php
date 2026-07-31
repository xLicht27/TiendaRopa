<?php
// ================================================================================
// VISTA: CHECKOUT — PROCESO DE COMPRA
// Archivo: app/Views/front/checkout.php
// ================================================================================
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <div class="breadcrumb">
            <a href="<?= URL_BASE ?>">Inicio</a> <span>/</span>
            <a href="<?= URL_BASE ?>carrito">Carrito</a> <span>/</span>
            <span>Checkout</span>
        </div>
        <h1 class="encabezado-pagina__titulo">Finalizar Compra</h1>
    </div>
</div>

<div class="contenedor">
    <div class="checkout__layout">

        <div>
            <form action="<?= URL_BASE ?>checkout/procesar" method="POST" id="formulario-checkout">

                <section style="margin-bottom:2.5rem;">
                    <p class="checkout__seccion-titulo">1. Información de Contacto</p>
                    <div class="formulario-grupo">
                        <label class="formulario-label" for="checkout-nombre">Nombre completo</label>
                        <input class="formulario-input" type="text" id="checkout-nombre" name="nombre" required
                               value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="formulario-grupo">
                        <label class="formulario-label" for="checkout-email">Correo electrónico</label>
                        <input class="formulario-input" type="email" id="checkout-email" name="email" required
                               placeholder="tu@correo.com">
                    </div>
                    <div class="formulario-grupo">
                        <label class="formulario-label" for="checkout-telefono">Teléfono</label>
                        <input class="formulario-input" type="tel" id="checkout-telefono" name="telefono"
                               placeholder="+52 55 1234 5678">
                    </div>
                </section>

                <section style="margin-bottom:2.5rem;">
                    <p class="checkout__seccion-titulo">2. Dirección de Envío</p>
                    <div class="formulario-grupo">
                        <label class="formulario-label" for="checkout-direccion">Dirección</label>
                        <input class="formulario-input" type="text" id="checkout-direccion" name="direccion" required placeholder="Calle, número, colonia">
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                        <div class="formulario-grupo">
                            <label class="formulario-label" for="checkout-ciudad">Ciudad</label>
                            <input class="formulario-input" type="text" id="checkout-ciudad" name="ciudad" required>
                        </div>
                        <div class="formulario-grupo">
                            <label class="formulario-label" for="checkout-codigo-postal">Código Postal</label>
                            <input class="formulario-input" type="text" id="checkout-codigo-postal" name="codigo_postal" required maxlength="10">
                        </div>
                    </div>
                    <div class="formulario-grupo">
                        <label class="formulario-label" for="checkout-pais">País</label>
                        <select class="formulario-select" id="checkout-pais" name="pais">
                            <option value="PE">Perú</option>
                            <option value="MX">México</option>
                            <option value="ES">España</option>
                            <option value="AR">Argentina</option>
                            <option value="CO">Colombia</option>
                            <option value="CL">Chile</option>
                        </select>
                    </div>
                </section>

                <section>
                    <p class="checkout__seccion-titulo">3. Método de Pago</p>
                    <div style="display:flex; flex-direction:column; gap:0.75rem; margin-bottom:1.5rem;">
                        <label style="display:flex; gap:0.75rem; align-items:center; padding:1rem; border:1px solid var(--color-gris-medio); cursor:pointer; transition:var(--transicion);">
                            <input type="radio" name="metodo_pago" value="tarjeta" checked id="pago-tarjeta"> Tarjeta de crédito / débito
                        </label>
                        <label style="display:flex; gap:0.75rem; align-items:center; padding:1rem; border:1px solid var(--color-gris-medio); cursor:pointer; transition:var(--transicion);">
                            <input type="radio" name="metodo_pago" value="transferencia" id="pago-transferencia"> Transferencia bancaria
                        </label>
                        <label style="display:flex; gap:0.75rem; align-items:center; padding:1rem; border:1px solid var(--color-gris-medio); cursor:pointer; transition:var(--transicion);">
                            <input type="radio" name="metodo_pago" value="contra_entrega" id="pago-entrega"> Pago contra entrega
                        </label>
                    </div>
                    <button type="submit" class="btn btn--primario btn--full" id="btn-checkout-confirmar">
                        Confirmar Pedido — <?= MONEDA ?> <?= number_format($totalCarrito + ($totalCarrito >= 100 ? 0 : 10), 2) ?>
                    </button>
                    <p style="font-size:0.78rem; color:var(--color-gris-texto); text-align:center; margin-top:1rem;">
                        Al confirmar aceptas nuestros <a href="<?= URL_BASE ?>terminos" style="color:var(--color-acento);">Términos y Condiciones</a>
                    </p>
                </section>

            </form>
        </div>

        <div>
            <div class="resumen-pedido">
                <p class="resumen-pedido__titulo">Tu Pedido</p>
                <?php foreach ($itemsCarrito as $item): ?>
                    <div class="checkout__item">
                        <?php
                            $rutaImagen = RAIZ_PUBLIC . 'assets/img/' . $item['imagen'];
                            $tieneImagen = !empty($item['imagen']) && $item['imagen'] !== 'placeholder.jpg' && file_exists($rutaImagen);
                        ?>
                        <?php if ($tieneImagen): ?>
                            <img src="<?= URL_BASE ?>assets/img/<?= htmlspecialchars($item['imagen'], ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                 class="checkout__item-imagen">
                        <?php else: ?>
                            <div class="checkout__item-imagen" style="display:flex; align-items:center; justify-content:center; font-size:1.2rem; color:var(--color-gris-medio);">◻</div>
                        <?php endif; ?>
                        <span class="checkout__item-nombre">
                            <?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?>
                            <br>
                            <small style="color:var(--color-gris-texto);">× <?= (int)$item['cantidad'] ?></small>
                        </span>
                        <span class="checkout__item-precio">
                            <?= MONEDA ?> <?= number_format((float)$item['precio'] * (int)$item['cantidad'], 2) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
                <div class="resumen-linea" style="margin-top:1rem;">
                    <span>Subtotal</span>
                    <span><?= MONEDA ?> <?= number_format($totalCarrito, 2) ?></span>
                </div>
                <div class="resumen-linea">
                    <span>Envío</span>
                    <span><?= $totalCarrito >= 100 ? 'Gratuito' : 'S/. 10.00' ?></span>
                </div>
                <div class="resumen-total">
                    <span>Total</span>
                    <span><?= MONEDA ?> <?= number_format($totalCarrito + ($totalCarrito >= 100 ? 0 : 10), 2) ?></span>
                </div>
            </div>
        </div>

    </div>
</div>
