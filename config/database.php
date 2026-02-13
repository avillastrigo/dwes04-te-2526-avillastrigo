<?php
// Configuracion de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'villastrigo_sanz_alejandro_dwes04'); 
define('DB_USER', 'root'); 
define('DB_PASS', ''); 

class Database {
    private static $instance = null;

    public static function connect() {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, 
                    DB_USER, 
                    DB_PASS
                );
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}