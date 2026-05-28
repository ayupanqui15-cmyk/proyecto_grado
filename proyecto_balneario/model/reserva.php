<?php
require_once 'conexion.php';
class reserva 
{
    private $conex;
    public $id_reserva;
    public $id_pago;
    public $id_habitacion;
    public $id_cliente;
    public $fecha_llegada;
    public $fecha_salida;
    public $fecha_reserva;
    

    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e)
        {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }       
    }
    public function Listar()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM reserva WHERE estado = 1");
            $stmt->execute();
            $reserva = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $reserva;  
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }
    }
    public function f_ListarJson()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM reserva");
            $stmt->execute();
            $users = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $users[] = $row;                
            }          
            return $users;  
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }
    }
    public function ListasDesplegable(string $tableName)
    {
        try
        {            
            $stmt = $this->conex->prepare("SELECT * FROM {$tableName} WHERE estado=1");
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $rows;
        }
        catch(PDOException $e)
        {
            error_log("Editar Error: " . $e->getMessage());
            return false;
        }        
    }
    public function Insertar(reserva $res)
    {
        try {
            $sql = "INSERT INTO reserva (id_reserva, id_pago, id_habitacion, id_cliente, fecha_llegada, fecha_salida, fecha_reserva) 
                    VALUES (:id_reserva, :id_pago, :id_habitacion,:id_cliente, :fecha_llegada,:fecha_salida, :fecha_reserva)";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':id_reserva', $res->id_reserva, PDO::PARAM_INT);
            $stmt->bindValue(':id_pago', $res->id_pago, PDO::PARAM_INT);
            $stmt->bindValue(':id_habitacion', $res->id_habitacion, PDO::PARAM_INT);
            $stmt->bindValue(':id_cliente', $res->id_cliente, PDO::PARAM_INT);
            $stmt->bindValue(':fecha_llegada', $res->fecha_llegada, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_salida', $res->fecha_salida, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_reserva', $res->fecha_reserva, PDO::PARAM_STR);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar: " . $e->getMessage());
            return false;
        }
    }    
    public function Editar(reserva $res)
    {
        try {
            $sql = "UPDATE reserva SET id_pago = :id_pago, id_habitacion = :id_habitacion, id_cliente = :id_cliente, 
                    fecha_llegada = :fecha_llegada, fecha_salida = :fecha_salida, fecha_reserva = :fecha_reserva
                    WHERE id_reserva = :id_reserva";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':id_reserva', $res->id_reserva, PDO::PARAM_INT);
            $stmt->bindValue(':id_pago', $res->id_pago, PDO::PARAM_INT);
            $stmt->bindValue(':id_habitacion', $res->id_habitacion, PDO::PARAM_INT);
            $stmt->bindValue(':id_cliente', $res->id_cliente, PDO::PARAM_INT);
            $stmt->bindValue(':fecha_llegada', $res->fecha_llegada, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_salida', $res->fecha_salida, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_reserva', $res->fecha_reserva, PDO::PARAM_STR);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Editar Error: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id_reserva)
    {
        try 
        {
            // En lugar de BORRAR, ACTUALIZAMOS el estado a 0 (inactivo)
            $stm = $this->conex->prepare("UPDATE reserva SET estado = 0 WHERE id_reserva = ?");
            $stm->execute(array($id_reserva));
        } catch (Exception $e) 
        {
            die($e->getMessage());
        }
    }


}