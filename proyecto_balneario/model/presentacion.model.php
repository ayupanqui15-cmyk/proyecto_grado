<?php
class PresentacionModel {
    private $db;

    public function __construct() {
        try {
            $this->db = new PDO("mysql:host=localhost;dbname=proyecto_grado;charset=utf8", "root", "");
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    public function listarReservaciones() {
        try {
            // CORRECCIÓN: Cambiado 'habitaciones' por 'habitacion' (singular) según tu phpMyAdmin
            $sql = "SELECT r.*, h.tipo as tipo_hab 
                    FROM reservaciones r 
                    LEFT JOIN habitacion h ON r.habitacion_id = h.id 
                    ORDER BY r.fecha_entrada DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return []; // Retorna array vacío si hay error para que la vista no falle
        }
    }

    public function crearReservacion($datos) {
        try {
            $sql = "INSERT INTO reservaciones (cliente_nombre, cliente_email, cliente_telefono, habitacion_id, fecha_entrada, fecha_salida) 
                    VALUES (:nombre, :email, :telefono, :habitacion, :entrada, :salida)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($datos);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>