<?php
// ================================================================================
// VISTA: 404 — PÁGINA NO ENCONTRADA
// Archivo: app/Views/front/404.php
// ================================================================================
?>

<div class="pagina-404">
    <div class="pagina-404__numero" aria-hidden="true">404</div>
    <h1 class="pagina-404__titulo">Página no encontrada</h1>
    <p class="pagina-404__texto">
        La página que buscas no existe o ha sido movida. Como nuestra ropa,
        solo mantenemos lo esencial.
    </p>
    <div style="display:flex; gap:1rem; flex-wrap:wrap; justify-content:center;">
        <a href="<?= URL_BASE ?>" class="btn btn--primario" id="btn-404-inicio">Volver al inicio</a>
        <a href="<?= URL_BASE ?>tienda" class="btn btn--contorno" id="btn-404-tienda">Ver la tienda</a>
    </div>
</div>
