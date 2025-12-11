<?php
namespace Config\database;

use PDO;
use PDOException;

class Connection {

    private static $host = "localhost";
    private static $db_name = "db_propiedades"; 
    private static $user_name = "root";     
    private static $password = "12345678";     
    private static $port = "5432";

    public static function connection() {
        try {
            $dsn = "pgsql:host=" . self::$host . ";port=" . self::$port . ";dbname=" . self::$db_name;
            
            $pdo = new PDO($dsn, self::$user_name, self::$password);
            
            // Configuración de errores y modo de fetch
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Opcional: devuelve arrays asociativos
            
            return $pdo;

        } catch (PDOException $e) {
            // Recomendación: Imprimir el error para saber por qué falla si ocurre
            die("Error de conexión: " . $e->getMessage());
        }
    }
}