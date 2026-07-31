<?php

// ================================================================================
// AURA E-COMMERCE — CONFIGURACIÓN DE BASE DE DATOS
// Archivo: app/Config/db.php
// Descripción: Establece la conexión PDO con MySQL. Singleton pattern para
//              reutilizar la misma instancia durante todo el ciclo de vida.
// ================================================================================

class ConexionBD
{
    private static ?PDO $instancia = null;

    private function __construct() {}

    private function __clone() {}

    public static function obtenerInstancia(): PDO
    {
        if (self::$instancia === null) {

            $servidor  = 'localhost';
            $baseDatos = 'aura_db';
            $usuario   = 'root';
            $contrasena = '';
            $charset   = 'utf8mb4';

            $dsn = "mysql:host={$servidor};dbname={$baseDatos};charset={$charset}";

            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instancia = new PDO($dsn, $usuario, $contrasena, $opciones);
            } catch (PDOException $excepcion) {
                http_response_code(500);
                die(json_encode([
                    'error' => 'Error crítico de conexión a la base de datos.',
                    'detalle' => $excepcion->getMessage()
                ]));
            }
        }

        return self::$instancia;
    }
}
