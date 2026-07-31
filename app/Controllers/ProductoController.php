<?php

// ================================================================================
// AURA E-COMMERCE — CONTROLADOR DE PRODUCTOS
// Archivo: app/Controllers/ProductoController.php
// Descripción: Catálogo, filtros por colección y páginas de producto individuales.
//              Inyecta CSS/JS modulares y usa la constante MONEDA para precios.
// ================================================================================

class ProductoController
{
    private Producto $modeloProducto;

    public function __construct()
    {
        $this->modeloProducto = new Producto();
    }

    private function renderizarVista(string $vista, array $datos = []): void
    {
        extract($datos);
        require_once RAIZ_APP . 'Views/layouts/header.php';
        require_once RAIZ_APP . 'Views/front/' . $vista;
        require_once RAIZ_APP . 'Views/layouts/footer.php';
    }

    public function catalogo(): void
    {
        $termino        = htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8');
        $listaProductos = $termino
            ? $this->modeloProducto->buscarProductos($termino)
            : $this->modeloProducto->obtenerTodos();

        $tituloPagina = 'Tienda — AURA';
        $archivosCss  = ['catalogo.css'];
        $archivosJs   = [];
        $this->renderizarVista('shop.php', compact(
            'tituloPagina', 'listaProductos', 'termino', 'archivosCss', 'archivosJs'
        ));
    }

    public function coleccionBasicos(): void
    {
        $listaProductos  = $this->modeloProducto->obtenerPorCategoria('Básicos');
        $tituloPagina    = 'Colección Básicos — AURA';
        $nombreColeccion = 'Básicos';
        $archivosCss     = ['catalogo.css'];
        $archivosJs      = [];
        $this->renderizarVista('col-cyber.php', compact(
            'tituloPagina', 'listaProductos', 'nombreColeccion', 'archivosCss', 'archivosJs'
        ));
    }

    public function coleccionLino(): void
    {
        $listaProductos  = $this->modeloProducto->obtenerPorCategoria('Lino');
        $tituloPagina    = 'Colección Lino — AURA';
        $nombreColeccion = 'Lino';
        $archivosCss     = ['catalogo.css'];
        $archivosJs      = [];
        $this->renderizarVista('col-oversize.php', compact(
            'tituloPagina', 'listaProductos', 'nombreColeccion', 'archivosCss', 'archivosJs'
        ));
    }

    public function coleccionAccesorios(): void
    {
        $listaProductos  = $this->modeloProducto->obtenerPorCategoria('Accesorios');
        $tituloPagina    = 'Accesorios — AURA';
        $nombreColeccion = 'Accesorios';
        $archivosCss     = ['catalogo.css'];
        $archivosJs      = [];
        $this->renderizarVista('col-accessories.php', compact(
            'tituloPagina', 'listaProductos', 'nombreColeccion', 'archivosCss', 'archivosJs'
        ));
    }

    public function productoHoodie(): void
    {
        $producto     = $this->modeloProducto->obtenerPorSlug('camisa-lino-blanco');
        $tituloPagina = ($producto['nombre'] ?? 'Producto') . ' — AURA';
        $archivosCss  = ['producto.css'];
        $archivosJs   = ['carrito.js'];
        $this->renderizarVista('prod-hoodie-v1.php', compact(
            'tituloPagina', 'producto', 'archivosCss', 'archivosJs'
        ));
    }

    public function productoCargo(): void
    {
        $producto     = $this->modeloProducto->obtenerPorSlug('pantalon-chino-beige');
        $tituloPagina = ($producto['nombre'] ?? 'Producto') . ' — AURA';
        $archivosCss  = ['producto.css'];
        $archivosJs   = ['carrito.js'];
        $this->renderizarVista('prod-cargo-pant.php', compact(
            'tituloPagina', 'producto', 'archivosCss', 'archivosJs'
        ));
    }

    public function productoJacket(): void
    {
        $producto     = $this->modeloProducto->obtenerPorSlug('hoodie-terry-crema');
        $tituloPagina = ($producto['nombre'] ?? 'Producto') . ' — AURA';
        $archivosCss  = ['producto.css'];
        $archivosJs   = ['carrito.js'];
        $this->renderizarVista('prod-cyber-jacket.php', compact(
            'tituloPagina', 'producto', 'archivosCss', 'archivosJs'
        ));
    }

    public function productoTee(): void
    {
        $producto     = $this->modeloProducto->obtenerPorSlug('camiseta-basica-gris');
        $tituloPagina = ($producto['nombre'] ?? 'Producto') . ' — AURA';
        $archivosCss  = ['producto.css'];
        $archivosJs   = ['carrito.js'];
        $this->renderizarVista('prod-acid-tee.php', compact(
            'tituloPagina', 'producto', 'archivosCss', 'archivosJs'
        ));
    }

    public function productoMask(): void
    {
        $producto     = $this->modeloProducto->obtenerPorSlug('bolso-tote-lona');
        $tituloPagina = ($producto['nombre'] ?? 'Producto') . ' — AURA';
        $archivosCss  = ['producto.css'];
        $archivosJs   = ['carrito.js'];
        $this->renderizarVista('prod-mask-tech.php', compact(
            'tituloPagina', 'producto', 'archivosCss', 'archivosJs'
        ));
    }
}
