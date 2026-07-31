<?php
// ================================================================================
// VISTA: INDEX — PÁGINA DE INICIO
// Archivo: app/Views/front/index.php
// ================================================================================
?>

<section class="hero">
    <div class="contenedor">
        <div class="hero__contenido">
            <p class="hero__etiqueta animar-entrada">Nueva Colección — Verano 2026</p>
            <h1 class="hero__titulo animar-entrada animar-entrada--retraso-1">
                Viste<br>
                <em>el silencio.</em>
            </h1>
            <p class="hero__subtitulo animar-entrada animar-entrada--retraso-2">
                Ropa para quienes no necesitan que la ropa hable por ellos.
                Materiales naturales, siluetas limpias, intención pura.
            </p>
            <div class="hero__acciones animar-entrada animar-entrada--retraso-3">
                <a href="<?= URL_BASE ?>tienda" class="btn btn--primario" id="btn-hero-tienda">Ver Colección</a>
                <a href="<?= URL_BASE ?>nosotros" class="btn btn--contorno" id="btn-hero-nosotros">Nuestra Historia</a>
            </div>
        </div>
    </div>
    <img class="hero__fondo-decorativo" src="<?= URL_BASE ?>assets/img/topAURA1.jpg" alt="AURA Colección" aria-hidden="true" style="
        position: absolute; right: 0; top: 0;
        width: 46%; height: 100%;
        object-fit: cover;
    ">
</section>


<section class="seccion">
    <div class="contenedor">
        <div class="seccion__encabezado" data-animar>
            <span class="etiqueta-seccion">Lo más nuevo</span>
            <h2 class="seccion__titulo">Piezas destacadas</h2>
            <p class="seccion__descripcion">Seleccionadas por nuestro equipo de diseño para comenzar tu guardarropa cápsula.</p>
        </div>

        <div class="productos__grid">
            <?php foreach ($productosDestacados as $indice => $producto): ?>
                <article class="tarjeta-producto" data-animar style="animation-delay: <?= $indice * 0.08 ?>s">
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
                        <h3 class="tarjeta-producto__nombre">
                            <a href="<?= URL_BASE ?>tienda"><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></a>
                        </h3>
                        <p class="tarjeta-producto__precio"><?= MONEDA ?> <?= number_format((float)$producto['precio'], 2) ?></p>
                        <form action="<?= URL_BASE ?>carrito/agregar" method="POST">
                            <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">
                            <input type="hidden" name="cantidad" value="1">
                            <input type="hidden" name="retorno" value="">
                            <button type="submit" class="btn btn--contorno tarjeta-producto__accion" id="btn-agregar-<?= (int)$producto['id'] ?>">
                                Añadir al carrito
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top: 3rem;" data-animar>
            <a href="<?= URL_BASE ?>tienda" class="btn btn--primario" id="btn-ver-todos">Ver todos los productos</a>
        </div>
    </div>
</section>


<section class="seccion seccion--gris">
    <div class="contenedor">
        <div class="seccion__encabezado texto-centrado" data-animar>
            <span class="etiqueta-seccion">Nuestra promesa</span>
            <h2 class="seccion__titulo">Hecho para durar</h2>
        </div>
        <div class="caracteristicas__grid">
            <div class="caracteristica" data-animar>
                <div class="caracteristica__icono">◈</div>
                <h3 class="caracteristica__titulo">Materiales naturales</h3>
                <p class="caracteristica__texto">Lino, algodón orgánico y cuero curtido al vegetal. Sin sintéticos, sin compromiso.</p>
            </div>
            <div class="caracteristica" data-animar>
                <div class="caracteristica__icono">◎</div>
                <h3 class="caracteristica__titulo">Producción ética</h3>
                <p class="caracteristica__texto">Talleres locales con salarios justos. Conocemos el nombre de cada persona que hace tu ropa.</p>
            </div>
            <div class="caracteristica" data-animar>
                <div class="caracteristica__icono">◇</div>
                <h3 class="caracteristica__titulo">Diseño atemporal</h3>
                <p class="caracteristica__texto">Sin tendencias. Sin temporadas. Piezas que se ven bien en 2026 y en 2036.</p>
            </div>
        </div>
    </div>
</section>


<section class="seccion">
    <div class="contenedor">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center;" data-animar>
            <div>
                <span class="etiqueta-seccion">Colecciones</span>
                <h2 class="seccion__titulo" style="margin-bottom:1.5rem;">Explora por categoría</h2>
                <div style="display:flex; flex-direction:column; gap:1rem;">
                    <a href="<?= URL_BASE ?>coleccion/basicos" class="btn btn--contorno" style="justify-content:space-between;" id="btn-nav-basicos">
                        Básicos <span>→</span>
                    </a>
                    <a href="<?= URL_BASE ?>coleccion/lino" class="btn btn--contorno" style="justify-content:space-between;" id="btn-nav-lino">
                        Colección Lino <span>→</span>
                    </a>
                    <a href="<?= URL_BASE ?>coleccion/accesorios" class="btn btn--contorno" style="justify-content:space-between;" id="btn-nav-accesorios">
                        Accesorios <span>→</span>
                    </a>
                </div>
            </div>
            <img src="<?= URL_BASE ?>assets/img/downColecciones.jpg" alt="Colecciones AURA" style="width:100%; aspect-ratio:1; object-fit:cover; object-position: top center;">
        </div>
    </div>
</section>
