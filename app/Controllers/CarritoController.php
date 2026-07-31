<?php

// ================================================================================
// AURA E-COMMERCE — CONTROLADOR DEL CARRITO Y CHECKOUT
// Archivo: app/Controllers/CarritoController.php
// Descripción: Gestiona carrito en sesión y proceso de checkout.
//              Inyecta CSS/JS modulares. Usa constante MONEDA para precios.
// ================================================================================

class CarritoController
{
    private Carrito  $modeloCarrito;
    private Producto $modeloProducto;

    public function __construct()
    {
        $this->modeloCarrito  = new Carrito();
        $this->modeloProducto = new Producto();
    }

    private function renderizarVista(string $vista, array $datos = []): void
    {
        extract($datos);
        require_once RAIZ_APP . 'Views/layouts/header.php';
        require_once RAIZ_APP . 'Views/front/' . $vista;
        require_once RAIZ_APP . 'Views/layouts/footer.php';
    }

    private function redirigir(string $ruta): void
    {
        header('Location: ' . URL_BASE . $ruta);
        exit;
    }

    public function verCarrito(): void
    {
        $itemsCarrito = $this->modeloCarrito->obtenerItems();
        $totalCarrito = $this->modeloCarrito->calcularTotal();
        $tituloPagina = 'Mi Carrito — AURA';
        $archivosCss  = ['producto.css'];
        $archivosJs   = ['carrito.js'];
        $this->renderizarVista('cart.php', compact(
            'tituloPagina', 'itemsCarrito', 'totalCarrito', 'archivosCss', 'archivosJs'
        ));
    }

    public function agregarAlCarrito(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('tienda');
        }

        $idProducto = (int) ($_POST['producto_id'] ?? 0);
        $cantidad   = max(1, (int) ($_POST['cantidad'] ?? 1));
        $producto   = $this->modeloProducto->obtenerPorId($idProducto);

        if ($producto && $producto['stock'] >= $cantidad) {
            $this->modeloCarrito->agregarItem($producto, $cantidad);
            $_SESSION['mensaje_carrito'] = 'Producto añadido al carrito.';
        } else {
            $_SESSION['error_carrito'] = 'Producto no disponible o sin stock suficiente.';
        }

        $rutaRetorno = $_POST['retorno'] ?? 'carrito';
        $this->redirigir($rutaRetorno);
    }

    public function eliminarDelCarrito(): void
    {
        $idProducto = (int) ($_GET['id'] ?? 0);
        $this->modeloCarrito->eliminarItem($idProducto);
        $this->redirigir('carrito');
    }

    public function actualizarCarrito(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir('carrito');
        }

        $cantidades = $_POST['cantidades'] ?? [];

        foreach ($cantidades as $idProducto => $nuevaCantidad) {
            $this->modeloCarrito->actualizarCantidad((int) $idProducto, (int) $nuevaCantidad);
        }

        $this->redirigir('carrito');
    }

    public function checkout(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            $_SESSION['error_login'] = 'Debes iniciar sesión para continuar con la compra.';
            $this->redirigir('login');
        }

        if ($this->modeloCarrito->estaVacio()) {
            $this->redirigir('carrito');
        }

        $itemsCarrito = $this->modeloCarrito->obtenerItems();
        $totalCarrito = $this->modeloCarrito->calcularTotal();
        $tituloPagina = 'Checkout — AURA';
        $archivosCss  = ['producto.css'];
        $archivosJs   = ['carrito.js'];
        $this->renderizarVista('checkout.php', compact(
            'tituloPagina', 'itemsCarrito', 'totalCarrito', 'archivosCss', 'archivosJs'
        ));
    }

    public function procesarCheckout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['usuario_id'])) {
            $this->redirigir('checkout');
        }

        $this->modeloCarrito->vaciarCarrito();
        $_SESSION['pedido_confirmado'] = true;
        $this->redirigir('perfil');
    }
}
