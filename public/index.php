<?php

// ================================================================================
// AURA E-COMMERCE — CONTROLADOR FRONTAL / ROUTER CENTRAL
// Archivo: public/index.php
// Descripción: Punto único de entrada del sistema. Recibe todas las solicitudes
//              HTTP, define la tabla de rutas y despacha al controlador correcto.
// ================================================================================

define('RAIZ_APP',    dirname(__DIR__) . '/app/');
define('RAIZ_PUBLIC', __DIR__ . '/');
define('URL_BASE',    '/aura_tienda/public/');
define('MONEDA',      'S/.');

session_start();

require_once RAIZ_APP . 'Config/db.php';
require_once RAIZ_APP . 'Models/Usuario.php';
require_once RAIZ_APP . 'Models/Producto.php';
require_once RAIZ_APP . 'Models/Carrito.php';
require_once RAIZ_APP . 'Controllers/AuthController.php';
require_once RAIZ_APP . 'Controllers/ProductoController.php';
require_once RAIZ_APP . 'Controllers/CarritoController.php';
require_once RAIZ_APP . 'Controllers/PaginaController.php';
require_once RAIZ_APP . 'Controllers/AdminController.php';


// ================================================================================
// TABLA DE RUTAS
// Mapeo: 'segmento_url' => ['Controlador', 'metodo']
// ================================================================================

$tablaRutas = [
    ''                       => ['PaginaController',   'inicio'],
    'inicio'                 => ['PaginaController',   'inicio'],
    'nosotros'               => ['PaginaController',   'nosotros'],
    'contacto'               => ['PaginaController',   'contacto'],
    'terminos'               => ['PaginaController',   'terminos'],
    'privacidad'             => ['PaginaController',   'privacidad'],

    'login'                  => ['AuthController',     'mostrarLogin'],
    'login/procesar'         => ['AuthController',     'procesarLogin'],
    'register'               => ['AuthController',     'mostrarRegistro'],
    'register/procesar'      => ['AuthController',     'procesarRegistro'],
    'logout'                 => ['AuthController',     'cerrarSesion'],
    'perfil'                 => ['AuthController',     'perfil'],

    'tienda'                 => ['ProductoController', 'catalogo'],
    'coleccion/basicos'      => ['ProductoController', 'coleccionBasicos'],
    'coleccion/lino'         => ['ProductoController', 'coleccionLino'],
    'coleccion/accesorios'   => ['ProductoController', 'coleccionAccesorios'],

    'carrito'                => ['CarritoController',  'verCarrito'],
    'carrito/agregar'        => ['CarritoController',  'agregarAlCarrito'],
    'carrito/eliminar'       => ['CarritoController',  'eliminarDelCarrito'],
    'carrito/actualizar'     => ['CarritoController',  'actualizarCarrito'],
    'checkout'               => ['CarritoController',  'checkout'],
    'checkout/procesar'      => ['CarritoController',  'procesarCheckout'],

    'producto/camisa-lino-blanco'   => ['ProductoController', 'productoHoodie'],
    'producto/pantalon-chino-beige' => ['ProductoController', 'productoCargo'],
    'producto/hoodie-terry-crema'   => ['ProductoController', 'productoJacket'],
    'producto/camiseta-basica-gris' => ['ProductoController', 'productoTee'],
    'producto/bolso-tote-lona'      => ['ProductoController', 'productoMask'],

    'admin'                       => ['AdminController', 'panelPrincipal'],
    'admin/productos'             => ['AdminController', 'listaProductos'],
    'admin/productos/nuevo'       => ['AdminController', 'formularioNuevoProducto'],
    'admin/productos/crear'       => ['AdminController', 'crearProducto'],
    'admin/productos/editar'      => ['AdminController', 'formularioEditarProducto'],
    'admin/productos/actualizar'  => ['AdminController', 'actualizarProducto'],
    'admin/productos/eliminar'    => ['AdminController', 'eliminarProducto'],
    'admin/usuarios'              => ['AdminController', 'listaUsuarios'],
];


// ================================================================================
// RESOLUCIÓN DE RUTA
// ================================================================================

$urlSolicitada = trim($_GET['url'] ?? '', '/');

if (array_key_exists($urlSolicitada, $tablaRutas)) {
    [$nombreControlador, $nombreMetodo] = $tablaRutas[$urlSolicitada];
} else {
    $nombreControlador = 'PaginaController';
    $nombreMetodo      = 'error404';
}

$controlador = new $nombreControlador();
$controlador->$nombreMetodo();
