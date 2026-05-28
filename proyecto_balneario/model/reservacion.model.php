<?php
require_once 'model/conexion.php'; 

class reservacionModel {
    private $db;

    public function __construct() {
        $this->db = Conexion::conectar(); 
    }

    // NUEVA FUNCIÓN: Para cargar las habitaciones en el select del formulario
    public function listarHabitaciones() {
        $sql = "SELECT id_habitacion, tipo_habitacion FROM habitacion";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listar() {
        $sql = "SELECT r.*, h.numero_habitacion, h.tipo_habitacion 
                FROM reservaciones r 
                INNER JOIN habitacion h ON r.habitacion_numero = h.id_habitacion 
                ORDER BY r.fecha_entrada DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertar($data) {
        $sql = "INSERT INTO reservaciones (cliente_nombre, cliente_email, cliente_telefono, habitacion_numero, fecha_entrada, fecha_salida) 
                VALUES (:nombre, :email, :telefono, :habitacion, :fecha_entrada, :fecha_salida)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':telefono', $data['telefono']);
        $stmt->bindParam(':habitacion', $data['habitacion']);
        $stmt->bindParam(':fecha_entrada', $data['fecha_entrada']);
        $stmt->bindParam(':fecha_salida', $data['fecha_salida']);

        return $stmt->execute();
    }
}
?>