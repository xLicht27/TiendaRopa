<?php
// ================================================================================
// VISTA: LOGIN — INICIO DE SESIÓN
// Archivo: app/Views/front/login.php
// ================================================================================
?>

<div class="pagina-auth">

    <div class="pagina-auth__lateral">
        <div>
            <p class="etiqueta-seccion">Bienvenido/a de vuelta</p>
            <h1 class="pagina-auth__lateral-titulo">
                Tu estilo,<br>
                <em>tu espacio.</em>
            </h1>
            <p class="pagina-auth__lateral-texto">
                Accede a tu cuenta AURA para gestionar tus pedidos, guardar tus
                piezas favoritas y disfrutar de una experiencia personalizada.
            </p>
        </div>
        <div style="margin-top: auto; padding-top: 3rem;">
            <div class="separador separador--izquierda" style="background:rgba(255,255,255,0.2);"></div>
            <p style="font-size:0.8rem; color:rgba(255,255,255,0.4); margin-top:1rem;">
                © <?= date('Y') ?> AURA
            </p>
        </div>
    </div>

    <div class="pagina-auth__formulario">
        <div style="max-width: 420px; width: 100%;">

            <h2 class="pagina-auth__titulo">Iniciar Sesión</h2>
            <p class="pagina-auth__subtitulo">Introduce tus credenciales para continuar.</p>

            <?php if (!empty($error)): ?>
                <div class="alerta alerta--error" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['exito_registro'])): ?>
                <div class="alerta alerta--exito" role="alert">
                    <?= htmlspecialchars($_SESSION['exito_registro'], ENT_QUOTES, 'UTF-8') ?>
                </div>
                <?php unset($_SESSION['exito_registro']); ?>
            <?php endif; ?>

            <form action="<?= URL_BASE ?>login/procesar" method="POST" id="formulario-login" novalidate>

                <div class="formulario-grupo">
                    <label class="formulario-label" for="email-login">Correo electrónico</label>
                    <input
                        class="formulario-input"
                        type="email"
                        id="email-login"
                        name="email"
                        placeholder="tu@correo.com"
                        required
                        autocomplete="email"
                        value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

                <div class="formulario-grupo">
                    <label class="formulario-label" for="password-login">Contraseña</label>
                    <input
                        class="formulario-input"
                        type="password"
                        id="password-login"
                        name="password"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn btn--primario btn--full" id="btn-ingresar">
                    Ingresar
                </button>

            </form>

            <p class="pagina-auth__link">
                ¿No tienes cuenta?
                <a href="<?= URL_BASE ?>register" id="link-registrarse">Crear una cuenta gratuita</a>
            </p>

        </div>
    </div>

</div>
