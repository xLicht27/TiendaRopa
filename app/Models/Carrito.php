<?php

// ================================================================================
// AURA E-COMMERCE — MODELO: CARRITO
// Archivo: app/Models/Carrito.php
// Descripción: Gestiona el carrito de compras usando sesiones PHP. Permite
//              agregar, quitar, actualizar cantidades y calcular el total.
// ================================================================================

class Carrito
{
    private const CLAVE_SESION = 'aura_carrito';

    public function __construct()
    {
        if (!isset($_SESSION[self::CLAVE_SESION])) {
            $_SESSION[self::CLAVE_SESION] = [];
        }
    }

    public function agregarItem(array $producto, int $cantidad = 1): void
    {
        $idProducto = $producto['id'];

        if (isset($_SESSION[self::CLAVE_SESION][$idProducto])) {
            $_SESSION[self::CLAVE_SESION][$idProducto]['cantidad'] += $cantidad;
        } else {
            $_SESSION[self::CLAVE_SESION][$idProducto] = [
                'id'       => $idProducto,
                'nombre'   => $producto['nombre'],
                'precio'   => $producto['precio'],
                'imagen'   => $producto['imagen'],
                'slug'     => $producto['slug'],
                'cantidad' => $cantidad,
            ];
        }
    }

    public function eliminarItem(int $idProducto): void
    {
        unset($_SESSION[self::CLAVE_SESION][$idProducto]);
    }

    public function actualizarCantidad(int $idProducto, int $nuevaCantidad): void
    {
        if ($nuevaCantidad <= 0) {
            $this->eliminarItem($idProducto);
            return;
        }

        if (isset($_SESSION[self::CLAVE_SESION][$idProducto])) {
            $_SESSION[self::CLAVE_SESION][$idProducto]['cantidad'] = $nuevaCantidad;
        }
    }

    public function obtenerItems(): array
    {
        return $_SESSION[self::CLAVE_SESION] ?? [];
    }

    public function calcularTotal(): float
    {
        $total = 0.0;
        foreach ($this->obtenerItems() as $item) {
            $total += (float) $item['precio'] * (int) $item['cantidad'];
        }
        return $total;
    }

    public function contarItems(): int
    {
        $total = 0;
        foreach ($this->obtenerItems() as $item) {
            $total += (int) $item['cantidad'];
        }
        return $total;
    }

    public function vaciarCarrito(): void
    {
        $_SESSION[self::CLAVE_SESION] = [];
    }

    public function estaVacio(): bool
    {
        return empty($this->obtenerItems());
    }
}
