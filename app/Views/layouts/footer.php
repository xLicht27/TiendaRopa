
</main>

<?php
// ================================================================================
// AURA E-COMMERCE — LAYOUT: FOOTER / PIE DE PÁGINA GLOBAL
// Archivo: app/Views/layouts/footer.php
// Descripción: Pie de página global. Carga global.js siempre y los JS modulares
//              específicos de cada sección usando $archivosJs del controlador.
// ================================================================================
?>

<footer class="footer" role="contentinfo">
    <div class="contenedor">

        <div class="footer__grid">

            <div>
                <div class="footer__marca">AURA</div>
                <p class="footer__descripcion">
                    Ropa diseñada para durar. Materiales conscientes, cortes atemporales
                    y una estética que no necesita ser explicada.
                </p>
                <div style="margin-top: 1.5rem;">
                    <div class="footer__newsletter">
                        <p class="footer__titulo">Newsletter</p>
                        <input type="email" id="email-newsletter" placeholder="tu@correo.com" aria-label="Correo para newsletter">
                        <button class="btn btn--acento btn--sm btn--full" id="btn-newsletter">Suscribirse</button>
                    </div>
                </div>
            </div>

            <div>
                <p class="footer__titulo">Tienda</p>
                <ul class="footer__lista">
                    <li><a href="<?= URL_BASE ?>tienda">Todos los Productos</a></li>
                    <li><a href="<?= URL_BASE ?>coleccion/basicos">Básicos</a></li>
                    <li><a href="<?= URL_BASE ?>coleccion/lino">Colección Lino</a></li>
                    <li><a href="<?= URL_BASE ?>coleccion/accesorios">Accesorios</a></li>
                </ul>
            </div>

            <div>
                <p class="footer__titulo">Marca</p>
                <ul class="footer__lista">
                    <li><a href="<?= URL_BASE ?>nosotros">Nuestra Historia</a></li>
                    <li><a href="<?= URL_BASE ?>contacto">Contacto</a></li>
                    <li><a href="<?= URL_BASE ?>terminos">Términos y Condiciones</a></li>
                    <li><a href="<?= URL_BASE ?>privacidad">Política de Privacidad</a></li>
                </ul>
            </div>

            <div>
                <p class="footer__titulo">Cuenta</p>
                <ul class="footer__lista">
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <li><a href="<?= URL_BASE ?>perfil">Mi Perfil</a></li>
                        <li><a href="<?= URL_BASE ?>carrito">Mi Carrito</a></li>
                        <li><a href="<?= URL_BASE ?>logout">Cerrar Sesión</a></li>
                    <?php else: ?>
                        <li><a href="<?= URL_BASE ?>login">Iniciar Sesión</a></li>
                        <li><a href="<?= URL_BASE ?>register">Crear Cuenta</a></li>
                        <li><a href="<?= URL_BASE ?>carrito">Mi Carrito</a></li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>

        <div class="footer__linea">
            <span>&copy; <?= date('Y') ?> AURA. Todos los derechos reservados.</span>
        </div>

    </div>
</footer>

<script src="<?= URL_BASE ?>assets/js/global.js"></script>

<?php foreach ($archivosJs as $archivoJs): ?>
    <script src="<?= URL_BASE ?>assets/js/<?= htmlspecialchars($archivoJs, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>

</body>
</html>
