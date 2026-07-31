<?php

// ================================================================================
// AURA E-COMMERCE — MODELO: USUARIO
// Archivo: app/Models/Usuario.php
// Descripción: Gestiona todas las operaciones de base de datos relacionadas
//              con la tabla `usuarios`. Usa PDO con sentencias preparadas.
// ================================================================================

require_once __DIR__ . '/../Config/db.php';

class Usuario
{
    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = ConexionBD::obtenerInstancia();
    }

    public function buscarPorEmail(string $correo): array|false
    {
        $sentencia = $this->conexion->prepare(
            "SELECT id, nombre, email, password, rol FROM usuarios WHERE email = :email LIMIT 1"
        );
        $sentencia->execute([':email' => $correo]);
        return $sentencia->fetch();
    }

    public function buscarPorId(int $identificador): array|false
    {
        $sentencia = $this->conexion->prepare(
            "SELECT id, nombre, email, rol, creado_en FROM usuarios WHERE id = :id LIMIT 1"
        );
        $sentencia->execute([':id' => $identificador]);
        return $sentencia->fetch();
    }

    public function registrarUsuario(string $nombre, string $correo, string $contrasena): bool
    {
        $hashContrasena = password_hash($contrasena, PASSWORD_BCRYPT, ['cost' => 12]);

        $sentencia = $this->conexion->prepare(
            "INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, 'cliente')"
        );

        return $sentencia->execute([
            ':nombre'   => $nombre,
            ':email'    => $correo,
            ':password' => $hashContrasena,
        ]);
    }

    public function emailExiste(string $correo): bool
    {
        $sentencia = $this->conexion->prepare(
            "SELECT COUNT(*) FROM usuarios WHERE email = :email"
        );
        $sentencia->execute([':email' => $correo]);
        return (int) $sentencia->fetchColumn() > 0;
    }

    public function obtenerTodos(): array
    {
        $sentencia = $this->conexion->query(
            "SELECT id, nombre, email, rol, creado_en FROM usuarios ORDER BY creado_en DESC"
        );
        return $sentencia->fetchAll();
    }

    public function actualizarPerfil(int $identificador, string $nombre, string $correo): bool
    {
        $sentencia = $this->conexion->prepare(
            "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id"
        );
        return $sentencia->execute([
            ':nombre' => $nombre,
            ':email'  => $correo,
            ':id'     => $identificador,
        ]);
    }
}
