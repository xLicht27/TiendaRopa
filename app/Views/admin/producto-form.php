<?php
// ================================================================================
// VISTA ADMIN: PRODUCTO-FORM — FORMULARIO CRUD (CREAR / EDITAR)
// Archivo: app/Views/admin/producto-form.php
// Descripción: Formulario dual para crear y editar productos. Cuando $producto
//              está definido actúa como edición; de lo contrario, como creación.
//              Soporta subida de imagen con previsualización JavaScript.
// ================================================================================

$esEdicion      = isset($producto) && !empty($producto);
$accionFormulario = $esEdicion
    ? URL_BASE . 'admin/productos/actualizar'
    : URL_BASE . 'admin/productos/crear';

$valNombre      = htmlspecialchars($producto['nombre']      ?? '', ENT_QUOTES, 'UTF-8');
$valDescripcion = htmlspecialchars($producto['descripcion'] ?? '', ENT_QUOTES, 'UTF-8');
$valPrecio      = $producto['precio']    ?? '';
$valCategoria   = htmlspecialchars($producto['categoria']   ?? '', ENT_QUOTES, 'UTF-8');
$valStock       = $producto['stock']     ?? '';
$valImagen      = htmlspecialchars($producto['imagen']      ?? 'placeholder.jpg', ENT_QUOTES, 'UTF-8');
$idProducto     = (int) ($producto['id'] ?? 0);
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="<?= URL_BASE ?>" style="display:block; font-family:'Playfair Display',serif; font-size:1.2rem; color:var(--color-blanco); letter-spacing:0.1em; margin-bottom:0.5rem;">AURA</a>
        <p style="font-size:0.7rem; color:rgba(255,255,255,0.3); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:2rem;">Panel Admin</p>
        <div class="admin-sidebar__menu">
            <a href="<?= URL_BASE ?>admin" class="admin-sidebar__link" id="nav-form-dashboard">◈ &nbsp; Dashboard</a>
            <a href="<?= URL_BASE ?>admin/productos" class="admin-sidebar__link activo" id="nav-form-productos">◻ &nbsp; Productos</a>
            <a href="<?= URL_BASE ?>admin/usuarios" class="admin-sidebar__link" id="nav-form-usuarios">○ &nbsp; Usuarios</a>
            <a href="<?= URL_BASE ?>logout" class="admin-sidebar__link" id="nav-form-logout">← &nbsp; Cerrar Sesión</a>
        </div>
    </aside>

    <div class="admin-contenido">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
            <div>
                <h1 style="font-family:'Playfair Display',serif; font-size:1.6rem; font-weight:400; margin-bottom:0.25rem;">
                    <?= $esEdicion ? 'Editar Producto' : 'Nuevo Producto' ?>
                </h1>
                <p style="font-size:0.85rem; color:var(--color-gris-texto);">
                    <?= $esEdicion ? 'Modifica los datos del producto seleccionado.' : 'Completa el formulario para agregar un producto al catálogo.' ?>
                </p>
            </div>
            <a href="<?= URL_BASE ?>admin/productos" class="btn btn--contorno btn--sm" id="btn-form-volver">← Volver al listado</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alerta alerta--error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="admin-tarjeta">
            <form
                action="<?= $accionFormulario ?>"
                method="POST"
                enctype="multipart/form-data"
                id="formulario-producto"
                class="admin-form"
                novalidate
            >
                <?php if ($esEdicion): ?>
                    <input type="hidden" name="id" value="<?= $idProducto ?>">
                    <input type="hidden" name="imagen_actual" value="<?= $valImagen ?>">
                <?php endif; ?>

                <div class="admin-form__grid-2">

                    <div class="formulario-grupo">
                        <label class="formulario-label" for="campo-nombre">Nombre del producto *</label>
                        <input
                            class="formulario-input"
                            type="text"
                            id="campo-nombre"
                            name="nombre"
                            value="<?= $valNombre ?>"
                            required
                            placeholder="Ej: Camisa de Lino Blanco"
                            maxlength="200"
                        >
                    </div>

                    <div class="formulario-grupo">
                        <label class="formulario-label" for="campo-categoria">Categoría *</label>
                        <select class="formulario-select" id="campo-categoria" name="categoria" required>
                            <option value="">— Selecciona una categoría —</option>
                            <?php
                            $categoriasExistentes = array_unique(array_merge(
                                $categorias ?? [],
                                ['Básicos', 'Lino', 'Accesorios']
                            ));
                            foreach ($categoriasExistentes as $cat): ?>
                                <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $valCategoria === $cat ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>

                <div class="formulario-grupo">
                    <label class="formulario-label" for="campo-descripcion">Descripción *</label>
                    <textarea
                        class="formulario-textarea"
                        id="campo-descripcion"
                        name="descripcion"
                        required
                        placeholder="Describe el material, corte, características..."
                        rows="5"
                    ><?= $valDescripcion ?></textarea>
                </div>

                <div class="admin-form__grid-2">

                    <div class="formulario-grupo">
                        <label class="formulario-label" for="campo-precio">Precio (<?= MONEDA ?>) *</label>
                        <input
                            class="formulario-input"
                            type="number"
                            id="campo-precio"
                            name="precio"
                            value="<?= $valPrecio ?>"
                            required
                            min="0.01"
                            step="0.01"
                            placeholder="0.00"
                        >
                    </div>

                    <div class="formulario-grupo">
                        <label class="formulario-label" for="campo-stock">Stock disponible *</label>
                        <input
                            class="formulario-input"
                            type="number"
                            id="campo-stock"
                            name="stock"
                            value="<?= $valStock ?>"
                            required
                            min="0"
                            placeholder="0"
                        >
                    </div>

                </div>

                <div class="formulario-grupo">
                    <label class="formulario-label" for="campo-imagen">
                        Imagen del producto <?= $esEdicion ? '(deja vacío para mantener la actual)' : '' ?>
                    </label>

                    <div class="admin-form__subida">
                        <div class="admin-form__imagen-preview" id="contenedor-prev">
                            <?php if ($esEdicion && $valImagen !== 'placeholder.jpg'): ?>
                                <img
                                    id="prev-imagen"
                                    src="<?= URL_BASE ?>assets/img/<?= $valImagen ?>"
                                    alt="Imagen actual"
                                >
                            <?php else: ?>
                                <img id="prev-imagen" src="" alt="Previsualización" style="display:none; width:100%; height:100%; object-fit:cover;">
                            <?php endif; ?>
                        </div>
                        <div>
                            <input
                                type="file"
                                id="campo-imagen"
                                name="imagen"
                                accept="image/jpeg,image/png,image/webp,image/gif"
                                class="formulario-input"
                                style="padding:0.5rem;"
                            >
                            <p style="font-size:0.78rem; color:var(--color-gris-texto); margin-top:0.5rem;">
                                Formatos: JPG, PNG, WEBP, GIF. Máximo 5 MB.
                            </p>
                        </div>
                    </div>
                </div>

                <div style="display:flex; gap:1rem; padding-top:1.5rem; border-top:1px solid var(--color-gris-medio);">
                    <button type="submit" class="btn btn--primario" id="btn-form-guardar">
                        <?= $esEdicion ? 'Guardar cambios' : 'Crear producto' ?>
                    </button>
                    <a href="<?= URL_BASE ?>admin/productos" class="btn btn--contorno" id="btn-form-cancelar">Cancelar</a>
                </div>

            </form>
        </div>

    </div>
</div>
