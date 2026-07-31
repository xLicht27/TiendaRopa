<?php
// ================================================================================
// VISTA ADMIN: DASHBOARD — PANEL PRINCIPAL DE ADMINISTRACIÓN
// Archivo: app/Views/admin/dashboard.php
// ================================================================================
?>

<div class="admin-layout">

    <aside class="admin-sidebar">
        <a href="<?= URL_BASE ?>" style="display:block; font-family:'Playfair Display',serif; font-size:1.2rem; color:var(--color-blanco); letter-spacing:0.1em; margin-bottom:0.5rem;">AURA</a>
        <p style="font-size:0.7rem; color:rgba(255,255,255,0.3); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:2rem;">Panel Admin</p>

        <p class="admin-sidebar__titulo">Principal</p>
        <div class="admin-sidebar__menu">
            <a href="<?= URL_BASE ?>admin" class="admin-sidebar__link activo" id="nav-admin-dashboard">
                ◈ &nbsp; Dashboard
            </a>
            <a href="<?= URL_BASE ?>admin/productos" class="admin-sidebar__link" id="nav-admin-productos">
                ◻ &nbsp; Productos
            </a>
            <a href="<?= URL_BASE ?>admin/usuarios" class="admin-sidebar__link" id="nav-admin-usuarios">
                ○ &nbsp; Usuarios
            </a>
        </div>

        <p class="admin-sidebar__titulo">Tienda</p>
        <div class="admin-sidebar__menu">
            <a href="<?= URL_BASE ?>tienda" class="admin-sidebar__link" id="nav-admin-ver-tienda">◇ &nbsp; Ver Tienda</a>
            <a href="<?= URL_BASE ?>logout" class="admin-sidebar__link" id="nav-admin-logout">← &nbsp; Cerrar Sesión</a>
        </div>
    </aside>

    <div class="admin-contenido">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
            <div>
                <h1 style="font-family:'Playfair Display',serif; font-size:1.6rem; font-weight:400; margin-bottom:0.25rem;">
                    Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>
                </h1>
                <p style="font-size:0.85rem; color:var(--color-gris-texto);">
                    <?= date('l, d \d\e F \d\e Y') ?>
                </p>
            </div>
            <a href="<?= URL_BASE ?>tienda" class="btn btn--contorno btn--sm" id="btn-admin-ver-tienda-header">Ver Tienda →</a>
        </div>

        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-card__numero"><?= (int)$totalProductos ?></div>
                <div class="stat-card__label">Productos</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__numero"><?= (int)$totalUsuarios ?></div>
                <div class="stat-card__label">Usuarios registrados</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__numero">3</div>
                <div class="stat-card__label">Categorías activas</div>
            </div>
        </div>

        <div class="admin-tarjeta">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                <h2 style="font-family:'Playfair Display',serif; font-weight:400; font-size:1.2rem;">Usuarios recientes</h2>
                <a href="<?= URL_BASE ?>admin/usuarios" class="btn btn--contorno btn--sm" id="btn-admin-ver-usuarios">Ver todos</a>
            </div>
            <table class="tabla-admin" role="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Registrado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($listaUsuarios, 0, 5) as $usuario): ?>
                        <tr>
                            <td><?= (int)$usuario['id'] ?></td>
                            <td><?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="badge badge--<?= htmlspecialchars($usuario['rol'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars(ucfirst($usuario['rol']), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($usuario['creado_en'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
