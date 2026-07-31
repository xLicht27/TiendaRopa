<?php
// ================================================================================
// VISTA: CONTACT — FORMULARIO DE CONTACTO
// Archivo: app/Views/front/contact.php
// ================================================================================
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <span class="etiqueta-seccion">Hablemos</span>
        <h1 class="encabezado-pagina__titulo">Contacto</h1>
        <p class="encabezado-pagina__subtitulo">Respondemos en menos de 24 horas hábiles.</p>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">
        <div class="contacto-grid">

            <div>
                <span class="etiqueta-seccion">Información</span>
                <h2 class="seccion__titulo" style="margin-bottom:2rem;">Estamos aquí para ayudarte.</h2>

                <div class="contacto-info__item">
                    <div class="contacto-info__icono">◈</div>
                    <div class="contacto-info__texto">
                        <h3>Correo electrónico</h3>
                        <p>contacto@aura.com</p>
                    </div>
                </div>

                <div class="contacto-info__item">
                    <div class="contacto-info__icono">◎</div>
                    <div class="contacto-info__texto">
                        <h3>Horario de atención</h3>
                        <p>Lunes a viernes, 10:00 – 18:00 (GMT-6)</p>
                    </div>
                </div>

                <div class="contacto-info__item">
                    <div class="contacto-info__icono">◇</div>
                    <div class="contacto-info__texto">
                        <h3>Devoluciones</h3>
                        <p>Política de 30 días. Sin preguntas.</p>
                    </div>
                </div>

                <div style="margin-top:2.5rem; padding:1.5rem; background:var(--color-acento-light); border-left:3px solid var(--color-acento);">
                    <p style="font-size:0.88rem; color:var(--color-carbon); line-height:1.7;">
                        <strong>Antes de escribir</strong>, revisa nuestra sección de preguntas frecuentes —
                        probablemente encontrarás la respuesta ahí.
                    </p>
                </div>
            </div>

            <div>
                <?php if ($enviado): ?>
                    <div class="alerta alerta--exito" role="status">
                        ✓ Mensaje enviado correctamente. Te responderemos pronto.
                    </div>
                <?php endif; ?>

                <form action="<?= URL_BASE ?>contacto" method="POST" id="formulario-contacto" novalidate>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                        <div class="formulario-grupo">
                            <label class="formulario-label" for="contacto-nombre">Nombre</label>
                            <input class="formulario-input" type="text" id="contacto-nombre" name="nombre" required placeholder="Tu nombre">
                        </div>
                        <div class="formulario-grupo">
                            <label class="formulario-label" for="contacto-email">Correo</label>
                            <input class="formulario-input" type="email" id="contacto-email" name="email" required placeholder="tu@correo.com">
                        </div>
                    </div>

                    <div class="formulario-grupo">
                        <label class="formulario-label" for="contacto-asunto">Asunto</label>
                        <select class="formulario-select" id="contacto-asunto" name="asunto">
                            <option value="pedido">Consulta sobre pedido</option>
                            <option value="devolucion">Devolución / cambio</option>
                            <option value="producto">Información de producto</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div class="formulario-grupo">
                        <label class="formulario-label" for="contacto-mensaje">Mensaje</label>
                        <textarea class="formulario-textarea" id="contacto-mensaje" name="mensaje" required placeholder="Cuéntanos cómo podemos ayudarte..."></textarea>
                    </div>

                    <button type="submit" class="btn btn--primario btn--full" id="btn-contacto-enviar">
                        Enviar mensaje
                    </button>

                </form>
            </div>

        </div>
    </div>
</section>
