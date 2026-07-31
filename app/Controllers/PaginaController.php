<?php

// ================================================================================
// AURA E-COMMERCE — CONTROLADOR DE PÁGINAS ESTÁTICAS
// Archivo: app/Controllers/PaginaController.php
// Descripción: Gestiona las páginas informativas: Home, Nosotros, Contacto,
//              Términos, Privacidad y error 404. Inyecta los archivos CSS/JS
//              específicos de cada sección para la carga modular.
// ================================================================================

class PaginaController
{
    private function renderizarVista(string $vista, array $datos = []): void
    {
        extract($datos);
        require_once RAIZ_APP . 'Views/layouts/header.php';
        require_once RAIZ_APP . 'Views/front/' . $vista;
        require_once RAIZ_APP . 'Views/layouts/footer.php';
    }

    public function inicio(): void
    {
        $modeloProducto      = new Producto();
        $productosDestacados = $modeloProducto->obtenerTodos(6);
        $tituloPagina        = 'AURA — Ropa Casual y Refinada';
        $archivosCss         = ['home.css'];
        $archivosJs          = [];
        $this->renderizarVista('index.php', compact(
            'tituloPagina', 'productosDestacados', 'archivosCss', 'archivosJs'
        ));
    }

    public function nosotros(): void
    {
        $tituloPagina = 'Nuestra Historia — AURA';
        $archivosCss  = ['auth.css'];
        $archivosJs   = [];
        $this->renderizarVista('about.php', compact('tituloPagina', 'archivosCss', 'archivosJs'));
    }

    public function contacto(): void
    {
        $tituloPagina = 'Contacto — AURA';
        $enviado      = $_SESSION['contacto_enviado'] ?? false;
        unset($_SESSION['contacto_enviado']);
        $archivosCss  = ['auth.css'];
        $archivosJs   = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_SESSION['contacto_enviado'] = true;
            header('Location: ' . URL_BASE . 'contacto');
            exit;
        }

        $this->renderizarVista('contact.php', compact('tituloPagina', 'enviado', 'archivosCss', 'archivosJs'));
    }

    public function terminos(): void
    {
        $tituloPagina = 'Términos y Condiciones — AURA';
        $archivosCss  = ['auth.css'];
        $archivosJs   = [];
        $this->renderizarVista('terms.php', compact('tituloPagina', 'archivosCss', 'archivosJs'));
    }

    public function privacidad(): void
    {
        $tituloPagina = 'Política de Privacidad — AURA';
        $archivosCss  = ['auth.css'];
        $archivosJs   = [];
        $this->renderizarVista('privacy.php', compact('tituloPagina', 'archivosCss', 'archivosJs'));
    }

    public function error404(): void
    {
        http_response_code(404);
        $tituloPagina = 'Página no encontrada — AURA';
        $archivosCss  = ['auth.css'];
        $archivosJs   = [];
        extract(compact('tituloPagina', 'archivosCss', 'archivosJs'));
        require_once RAIZ_APP . 'Views/layouts/header.php';
        require_once RAIZ_APP . 'Views/front/404.php';
        require_once RAIZ_APP . 'Views/layouts/footer.php';
    }
}
