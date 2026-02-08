<?php

class Database {
    public static function connect() {
        try {
            $conexion = new PDO(
                "mysql:host=127.0.0.1;dbname=tienda;charset=utf8",
                "phpuser",
                "1234"
            );
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
