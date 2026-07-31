<?php
// ================================================================================
// VISTA: REGISTER — REGISTRO DE NUEVO USUARIO
// Archivo: app/Views/front/register.php
// ================================================================================
?>

<div class="pagina-auth">

    <div class="pagina-auth__lateral" style="background: linear-gradient(160deg, #1a1917 0%, #2c2a28 100%);">
        <div>
            <p class="etiqueta-seccion">Únete a AURA</p>
            <h1 class="pagina-auth__lateral-titulo">
                Empieza tu<br>
                <em>guardarropa cápsula.</em>
            </h1>
            <p class="pagina-auth__lateral-texto">
                Crea tu cuenta para acceder a piezas exclusivas, guardar tus favoritos
                y vivir una experiencia de compra diseñada para durar.
            </p>
        </div>
    </div>

    <div class="pagina-auth__formulario">
        <div style="max-width: 420px; width: 100%;">

            <h2 class="pagina-auth__titulo">Crear Cuenta</h2>
            <p class="pagina-auth__subtitulo">Solo tardas un minuto. Sin spam, lo prometemos.</p>

            <?php if (!empty($error)): ?>
                <div class="alerta alerta--error" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="<?= URL_BASE ?>register/procesar" method="POST" id="formulario-registro" novalidate>

                <div class="formulario-grupo">
                    <label class="formulario-label" for="nombre-registro">Nombre completo</label>
                    <input
                        class="formulario-input"
                        type="text"
                        id="nombre-registro"
                        name="nombre"
                        placeholder="Tu nombre"
                        required
                        autocomplete="name"
                        value="<?= htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

                <div class="formulario-grupo">
                    <label class="formulario-label" for="email-registro">Correo electrónico</label>
                    <input
                        class="formulario-input"
                        type="email"
                        id="email-registro"
                        name="email"
                        placeholder="tu@correo.com"
                        required
                        autocomplete="email"
                        value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

                <div class="formulario-grupo">
                    <label class="formulario-label" for="password-registro">Contraseña</label>
                    <input
                        class="formulario-input"
                        type="password"
                        id="password-registro"
                        name="password"
                        placeholder="Mínimo 8 caracteres"
                        required
                        autocomplete="new-password"
                        minlength="8"
                    >
                </div>

                <div class="formulario-grupo">
                    <label class="formulario-label" for="confirmar-password">Confirmar contraseña</label>
                    <input
                        class="formulario-input"
                        type="password"
                        id="confirmar-password"
                        name="confirmar_password"
                        placeholder="Repite tu contraseña"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn--primario btn--full" id="btn-crear-cuenta">
                    Crear mi cuenta
                </button>

            </form>

            <p class="pagina-auth__link">
                ¿Ya tienes una cuenta?
                <a href="<?= URL_BASE ?>login" id="link-ir-login">Inicia sesión aquí</a>
            </p>

        </div>
    </div>

</div>
