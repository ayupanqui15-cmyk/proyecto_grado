<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, DELETE, PUT");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

class Database {
      public static function Conectar() {
        $host = 'localhost';
        $db   = 'proyecto_grado';
        $user = 'root';
        $pass = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new PDO($dsn, $user, $pass, $options);
        } catch (\PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
class conexion {
    public static function Conectar()
    {
        try {
            $conex = new PDO("mysql:host=localhost;dbname=proyecto_grado", "root", "");
            $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  // Asegura que se lancen excepciones si hay errores
            return $conex;
        } catch (PDOException $e) {
            echo json_encode(["success" => false, "message" => "Error de conexión a la base de datos: " . $e->getMessage()]);
            exit; 
        }
    }
}
