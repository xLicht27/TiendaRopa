<?php

// ================================================================================
// AURA E-COMMERCE — CONTROLADOR DE AUTENTICACIÓN
// Archivo: app/Controllers/AuthController.php
// Descripción: Registro, login, logout y perfil de usuario. Aplica
//              session_regenerate_id y password_hash. Inyecta CSS/JS modulares.
// ================================================================================

class AuthController
{
    private Usuario $modeloUsuario;

    public function __construct()
    {
        $this->modeloUsuario = new Usuario();
    }

    private function renderizarVista(string $vista, array $datos = []): void
    {
        extract($datos);
        require_once RAIZ_APP . 'Views/layouts/header.php';
        require_once RAIZ_APP . 'Views/front/' . $vista;
        require_once RAIZ_APP . 'Views/layouts/footer.php';
    }

    private function estaAutenticado(): bool
    {
        return isset($_SESSION['usuario_id']);
    }

    private function redirigir(string $ruta): void
    {
        header('Location: ' . URL_BASE . $ruta);
        exit;
    }

    public function mostrarLogin(): void
    {
        if ($this->estaAutenticado()) {
            $this->redirigir('perfil');
        }

        $tituloPagina = 'Iniciar Sesión — AURA';
        $error        = $_SESSION['error_login'] ?? null;
        unset($_SESSION['error_login']);
        $archivosCss = ['auth.css'];
        $archivosJs  = [];
        $this->renderizarVista('login.php', compact('tituloPagina', 'error', 'archivosCss', 'archivosJs'));
    }

    public function procesarLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('login');
        }

        $correo     = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $contrasena = $_POST['password'] ?? '';
        $usuario    = $this->modeloUsuario->buscarPorEmail($correo);

        if ($usuario && password_verify($contrasena, $usuario['password'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id']     = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol']    = $usuario['rol'];

            $this->redirigir($usuario['rol'] === 'admin' ? 'admin' : 'perfil');
        } else {
            $_SESSION['error_login'] = 'Correo o contraseña incorrectos.';
            $this->redirigir('login');
        }
    }

    public function mostrarRegistro(): void
    {
        if ($this->estaAutenticado()) {
            $this->redirigir('perfil');
        }

        $tituloPagina = 'Crear Cuenta — AURA';
        $error        = $_SESSION['error_registro'] ?? null;
        unset($_SESSION['error_registro']);
        $archivosCss = ['auth.css'];
        $archivosJs  = [];
        $this->renderizarVista('register.php', compact('tituloPagina', 'error', 'archivosCss', 'archivosJs'));
    }

    public function procesarRegistro(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('register');
        }

        $nombre     = htmlspecialchars(trim($_POST['nombre'] ?? ''), ENT_QUOTES, 'UTF-8');
        $correo     = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $contrasena = $_POST['password'] ?? '';
        $confirmar  = $_POST['confirmar_password'] ?? '';

        if (empty($nombre) || empty($correo) || empty($contrasena)) {
            $_SESSION['error_registro'] = 'Todos los campos son obligatorios.';
            $this->redirigir('register');
            return;
        }

        if ($contrasena !== $confirmar) {
            $_SESSION['error_registro'] = 'Las contraseñas no coinciden.';
            $this->redirigir('register');
            return;
        }

        if (strlen($contrasena) < 8) {
            $_SESSION['error_registro'] = 'La contraseña debe tener al menos 8 caracteres.';
            $this->redirigir('register');
            return;
        }

        if ($this->modeloUsuario->emailExiste($correo)) {
            $_SESSION['error_registro'] = 'Ese correo ya está registrado.';
            $this->redirigir('register');
            return;
        }

        if ($this->modeloUsuario->registrarUsuario($nombre, $correo, $contrasena)) {
            $_SESSION['exito_registro'] = 'Cuenta creada exitosamente. ¡Bienvenido/a a AURA!';
            $this->redirigir('login');
        } else {
            $_SESSION['error_registro'] = 'Error al crear la cuenta. Inténtalo de nuevo.';
            $this->redirigir('register');
        }
    }

    public function cerrarSesion(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . URL_BASE . 'login');
        exit;
    }

    public function perfil(): void
    {
        if (!$this->estaAutenticado()) {
            $this->redirigir('login');
        }

        $usuario      = $this->modeloUsuario->buscarPorId($_SESSION['usuario_id']);
        $tituloPagina = 'Mi Perfil — AURA';
        $archivosCss  = ['auth.css'];
        $archivosJs   = [];
        $this->renderizarVista('profile.php', compact('tituloPagina', 'usuario', 'archivosCss', 'archivosJs'));
    }
}
