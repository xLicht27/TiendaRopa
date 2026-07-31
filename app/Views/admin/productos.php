<?php
// ================================================================================
// VISTA ADMIN: PRODUCTOS — LISTADO CON ACCIONES CRUD
// Archivo: app/Views/admin/productos.php
// ================================================================================
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="<?= URL_BASE ?>" style="display:block; font-family:'Playfair Display',serif; font-size:1.2rem; color:var(--color-blanco); letter-spacing:0.1em; margin-bottom:0.5rem;">AURA</a>
        <p style="font-size:0.7rem; color:rgba(255,255,255,0.3); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:2rem;">Panel Admin</p>
        <div class="admin-sidebar__menu">
            <a href="<?= URL_BASE ?>admin" class="admin-sidebar__link" id="nav-prod-dashboard">◈ &nbsp; Dashboard</a>
            <a href="<?= URL_BASE ?>admin/productos" class="admin-sidebar__link activo" id="nav-prod-productos">◻ &nbsp; Productos</a>
            <a href="<?= URL_BASE ?>admin/usuarios" class="admin-sidebar__link" id="nav-prod-usuarios">○ &nbsp; Usuarios</a>
            <a href="<?= URL_BASE ?>tienda" class="admin-sidebar__link" id="nav-prod-tienda">◇ &nbsp; Ver Tienda</a>
            <a href="<?= URL_BASE ?>logout" class="admin-sidebar__link" id="nav-prod-logout">← &nbsp; Cerrar Sesión</a>
        </div>
    </aside>

    <div class="admin-contenido">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
            <div>
                <h1 style="font-family:'Playfair Display',serif; font-size:1.6rem; font-weight:400; margin-bottom:0.25rem;">Gestión de Productos</h1>
                <p style="font-size:0.85rem; color:var(--color-gris-texto);"><?= count($listaProductos) ?> productos en total</p>
            </div>
            <a href="<?= URL_BASE ?>admin/productos/nuevo" class="btn btn--acento btn--sm" id="btn-nuevo-producto">
                + Nuevo Producto
            </a>
        </div>

        <?php if (!empty($mensajeExito)): ?>
            <div class="alerta alerta--exito" role="status"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!empty($mensajeError)): ?>
            <div class="alerta alerta--error" role="alert"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="admin-tarjeta">
            <div style="margin-bottom:1rem;">
                <input type="search" id="busqueda-admin" class="formulario-input" placeholder="Buscar producto por nombre, categoría o slug..." style="max-width:400px;" aria-label="Búsqueda en tabla">
            </div>

            <table class="tabla-admin" role="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Imagen</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Categoría</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listaProductos as $producto): ?>
                        <tr>
                            <td><?= (int)$producto['id'] ?></td>
                            <td>
                                <?php
                                    $rutaImagen = RAIZ_PUBLIC . 'assets/img/' . $producto['imagen'];
                                    $tieneImagen = $producto['imagen'] !== 'placeholder.jpg' && file_exists($rutaImagen);
                                ?>
                                <?php if ($tieneImagen): ?>
                                    <img src="<?= URL_BASE ?>assets/img/<?= htmlspecialchars($producto['imagen'], ENT_QUOTES, 'UTF-8') ?>"
                                         alt="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                         style="width:50px; height:62px; object-fit:cover;">
                                <?php else: ?>
                                    <div style="width:50px; height:62px; background:var(--color-gris-claro); display:flex; align-items:center; justify-content:center; font-size:1.2rem; color:var(--color-gris-medio);">◻</div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= MONEDA ?> <?= number_format((float)$producto['precio'], 2) ?></td>
                            <td>
                                <span style="color:<?= (int)$producto['stock'] > 10 ? 'var(--color-exito)' : 'var(--color-error)' ?>; font-weight:500;">
                                    <?= (int)$producto['stock'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="admin-acciones-fila">
                                    <a href="<?= URL_BASE ?>admin/productos/editar?id=<?= (int)$producto['id'] ?>"
                                       class="enlace-accion enlace-accion--editar"
                                       id="btn-editar-<?= (int)$producto['id'] ?>">
                                        Editar
                                    </a>
                                    <a href="<?= URL_BASE ?>admin/productos/eliminar?id=<?= (int)$producto['id'] ?>"
                                       class="enlace-accion enlace-accion--eliminar enlace-eliminar-producto"
                                       data-nombre="<?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                       id="btn-eliminar-<?= (int)$producto['id'] ?>">
                                        Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
