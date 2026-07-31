<?php
// ================================================================================
// VISTA: ABOUT — NUESTRA HISTORIA / MANIFIESTO
// Archivo: app/Views/front/about.php
// ================================================================================
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <span class="etiqueta-seccion">Sobre AURA</span>
        <h1 class="encabezado-pagina__titulo">Nuestra Historia</h1>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">
        <div class="about-grid">
            <div class="about-imagen">
                <img src="<?= URL_BASE ?>assets/img/NosotrosFoto.jpg" alt="Nosotros AURA">
            </div>
            <div class="about-texto">
                <span class="etiqueta-seccion">El Origen</span>
                <h2 class="about-texto__titulo">Nació del cansancio del exceso.</h2>
                <p class="about-texto__cuerpo">
                    AURA comenzó en 2020 cuando su fundadora, cansada de armarios llenos y nada que ponerse,
                    decidió diseñar las piezas que siempre había buscado: ropa que no necesitara ser explicada.
                    Sin logos visibles, sin tendencias efímeras, sin materiales sintéticos.
                </p>
                <p class="about-texto__cuerpo">
                    Cada pieza de AURA nace de una pregunta simple: ¿La seguiré usando en diez años? Si la
                    respuesta es no, no la hacemos. Este filtro radical es lo que define nuestra colección.
                </p>
                <a href="<?= URL_BASE ?>tienda" class="btn btn--primario" id="btn-about-tienda">Descubrir la colección</a>
            </div>
        </div>
    </div>
</section>

<section class="seccion seccion--gris">
    <div class="contenedor">
        <div class="texto-centrado" data-animar>
            <span class="etiqueta-seccion">El Manifiesto</span>
            <h2 class="seccion__titulo" style="max-width:600px; margin:0 auto 2rem;">
                La ropa no debería gritar. Debería respirar.
            </h2>
            <div class="separador"></div>
            <p style="max-width:560px; margin:0 auto; color:var(--color-gris-texto); line-height:1.9; font-size:0.97rem;">
                Vivimos en una cultura que usa la ropa para anunciarse. En AURA creemos lo contrario:
                la prenda perfecta pasa desapercibida porque simplemente es correcta. Correcta en forma,
                correcta en material, correcta en propósito.
            </p>
        </div>
    </div>
</section>

<section class="seccion">
    <div class="contenedor">
        <div class="texto-centrado" data-animar>
            <span class="etiqueta-seccion">En números</span>
            <h2 class="seccion__titulo" style="margin-bottom:3rem;">AURA en cifras</h2>
        </div>
        <div class="valores-grid">
            <div class="valor">
                <div class="valor__numero">100%</div>
                <div class="valor__label">Materiales naturales</div>
            </div>
            <div class="valor">
                <div class="valor__numero">0</div>
                <div class="valor__label">Sintéticos usados</div>
            </div>
            <div class="valor">
                <div class="valor__numero">+500</div>
                <div class="valor__label">Clientes satisfechos</div>
            </div>
        </div>
    </div>
</section>
