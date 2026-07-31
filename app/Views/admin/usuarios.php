<?php
// ================================================================================
// VISTA ADMIN: USUARIOS — LISTADO DE USUARIOS REGISTRADOS
// Archivo: app/Views/admin/usuarios.php
// ================================================================================
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="<?= URL_BASE ?>" style="display:block; font-family:'Playfair Display',serif; font-size:1.2rem; color:var(--color-blanco); letter-spacing:0.1em; margin-bottom:0.5rem;">AURA</a>
        <p style="font-size:0.7rem; color:rgba(255,255,255,0.3); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:2rem;">Panel Admin</p>
        <div class="admin-sidebar__menu">
            <a href="<?= URL_BASE ?>admin" class="admin-sidebar__link" id="nav-usr-dashboard">◈ &nbsp; Dashboard</a>
            <a href="<?= URL_BASE ?>admin/productos" class="admin-sidebar__link" id="nav-usr-productos">◻ &nbsp; Productos</a>
            <a href="<?= URL_BASE ?>admin/usuarios" class="admin-sidebar__link activo" id="nav-usr-usuarios">○ &nbsp; Usuarios</a>
            <a href="<?= URL_BASE ?>logout" class="admin-sidebar__link" id="nav-usr-logout">← &nbsp; Cerrar Sesión</a>
        </div>
    </aside>
    <div class="admin-contenido">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
            <h1 style="font-family:'Playfair Display',serif; font-size:1.6rem; font-weight:400;">Usuarios Registrados</h1>
            <span style="font-size:0.85rem; color:var(--color-gris-texto);"><?= count($listaUsuarios) ?> usuarios en total</span>
        </div>
        <div class="admin-tarjeta">
            <table class="tabla-admin" role="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Correo electrónico</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Registrado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listaUsuarios as $usuario): ?>
                        <tr>
                            <td><?= (int)$usuario['id'] ?></td>
                            <td><strong><?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="badge badge--<?= htmlspecialchars($usuario['rol'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars(ucfirst($usuario['rol']), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($usuario['creado_en'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
