<?php

// ================================================================================
// AURA E-COMMERCE — MODELO: PRODUCTO
// Archivo: app/Models/Producto.php
// Descripción: Gestiona todas las operaciones de base de datos relacionadas
//              con la tabla `productos`. Incluye filtros por categoría y slug.
// ================================================================================

require_once __DIR__ . '/../Config/db.php';

class Producto
{
    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = ConexionBD::obtenerInstancia();
    }

    public function obtenerTodos(int $limite = 100, int $desplazamiento = 0): array
    {
        $sentencia = $this->conexion->prepare(
            "SELECT * FROM productos ORDER BY id DESC LIMIT :limite OFFSET :desplazamiento"
        );
        $sentencia->bindValue(':limite',        $limite,        PDO::PARAM_INT);
        $sentencia->bindValue(':desplazamiento', $desplazamiento, PDO::PARAM_INT);
        $sentencia->execute();
        return $sentencia->fetchAll();
    }

    public function obtenerPorCategoria(string $categoria): array
    {
        $sentencia = $this->conexion->prepare(
            "SELECT * FROM productos WHERE categoria = :categoria ORDER BY id DESC"
        );
        $sentencia->execute([':categoria' => $categoria]);
        return $sentencia->fetchAll();
    }

    public function obtenerPorSlug(string $slug): array|false
    {
        $sentencia = $this->conexion->prepare(
            "SELECT * FROM productos WHERE slug = :slug LIMIT 1"
        );
        $sentencia->execute([':slug' => $slug]);
        return $sentencia->fetch();
    }

    public function obtenerPorId(int $identificador): array|false
    {
        $sentencia = $this->conexion->prepare(
            "SELECT * FROM productos WHERE id = :id LIMIT 1"
        );
        $sentencia->execute([':id' => $identificador]);
        return $sentencia->fetch();
    }

    public function buscarProductos(string $termino): array
    {
        $patron = '%' . $termino . '%';
        $sentencia = $this->conexion->prepare(
            "SELECT * FROM productos 
             WHERE nombre LIKE :termino OR descripcion LIKE :termino2 OR categoria LIKE :termino3
             ORDER BY nombre ASC"
        );
        $sentencia->execute([
            ':termino'  => $patron,
            ':termino2' => $patron,
            ':termino3' => $patron,
        ]);
        return $sentencia->fetchAll();
    }

    public function crearProducto(array $datos): bool
    {
        $sentencia = $this->conexion->prepare(
            "INSERT INTO productos (slug, nombre, descripcion, precio, categoria, stock, imagen)
             VALUES (:slug, :nombre, :descripcion, :precio, :categoria, :stock, :imagen)"
        );
        return $sentencia->execute([
            ':slug'        => $datos['slug'],
            ':nombre'      => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':precio'      => $datos['precio'],
            ':categoria'   => $datos['categoria'],
            ':stock'       => $datos['stock'],
            ':imagen'      => $datos['imagen'],
        ]);
    }

    public function actualizarProducto(int $identificador, array $datos): bool
    {
        $sentencia = $this->conexion->prepare(
            "UPDATE productos SET nombre = :nombre, descripcion = :descripcion,
             precio = :precio, categoria = :categoria, stock = :stock, imagen = :imagen
             WHERE id = :id"
        );
        return $sentencia->execute([
            ':nombre'      => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':precio'      => $datos['precio'],
            ':categoria'   => $datos['categoria'],
            ':stock'       => $datos['stock'],
            ':imagen'      => $datos['imagen'],
            ':id'          => $identificador,
        ]);
    }

    public function eliminarProducto(int $identificador): bool
    {
        $sentencia = $this->conexion->prepare(
            "DELETE FROM productos WHERE id = :id"
        );
        return $sentencia->execute([':id' => $identificador]);
    }

    public function contarTodos(): int
    {
        return (int) $this->conexion->query("SELECT COUNT(*) FROM productos")->fetchColumn();
    }

    public function obtenerCategorias(): array
    {
        $sentencia = $this->conexion->query(
            "SELECT DISTINCT categoria FROM productos ORDER BY categoria ASC"
        );
        return $sentencia->fetchAll(PDO::FETCH_COLUMN);
    }
}
