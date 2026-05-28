<?php
require_once 'conexion.php';
class ventas 
{
    private $conex;
    public $id_venta;
    public $id_usuario;
    public $id_cliente;
    public $fecha_venta;
    public $forma_pago;
    public $estado;

    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }       
    }

    // LISTAR PARA EL MODELO INTERNO
    public function Listar() {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM ventas WHERE estado = 1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) { return []; }
    }

    public function Editar(ventas $v) {
        try {
            // Nota: Se actualizan los campos directos de la tabla ventas. 
            // Los nombres de cliente/producto vienen de otras tablas en el JOIN de la vista.
            $sql = "UPDATE ventas SET 
                        fecha_venta = :fecha_venta, 
                        forma_pago = :forma_pago,
                        fecha_edicion = NOW()
                    WHERE id_venta = :id_venta AND estado = 1";
            
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':id_venta', $v->id_venta, PDO::PARAM_INT);
            $stmt->bindValue(':fecha_venta', $v->fecha_venta, PDO::PARAM_STR);
            $stmt->bindValue(':forma_pago', $v->forma_pago, PDO::PARAM_STR);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Editar Error: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id_venta) {
        try {
            // ELIMINACIÓN LÓGICA: Cambiamos estado a 0
            $stm = $this->conex->prepare("UPDATE ventas SET estado = 0 WHERE id_venta = ?");
            return $stm->execute(array($id_venta));
        } catch (Exception $e) {
            error_log("Error al eliminar ventas: " . $e->getMessage());
            return false;
        }
    }
}