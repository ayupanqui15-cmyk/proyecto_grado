<?php
require_once 'conexion.php';
class hospedaje 
{
    private $conex;
    public $login;
    public $nombre_cliente;
    public $telefono;
    public $direccion;
    public $tipo_habitacion;
    public $numero_habitacion;
    public $cantidad_personas;
    public $monto_total;
    public $metodo_pago;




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
            $stmt = $this->conex->prepare("SELECT * FROM hospedaje WHERE estado = 1");
            $stmt->execute();
            $hospedaje = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $hospedaje;  
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }
    }
    public function f_ListarJson()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM hospedaje");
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
    public function Insertar(hospedaje $h)
    {
        try {
            // Verificar si el ventas ya existe
            if ($this->ExisteHospedaje($h->login)) {
                return false;
            }

            $sql = "INSERT INTO hospedaje (login, nombre_cliente, telefono, direccion,tipo_habitacion,numero_habitacion,cantidad_personas,monto_total,estado) 
                    VALUES (:login, :nombre_cliente,:telefono, :direccion,:tipo_habitacion,:numero_habitacion,:cantidad_personas,:monto_total, 1)";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':login', $h->login, PDO::PARAM_INT);
            $stmt->bindValue(':nombre_cliente', $h->nombre_cliente, PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $h->telefono, PDO::PARAM_INT);
            $stmt->bindValue(':direccion', $h->direccion, PDO::PARAM_STR);
            $stmt->bindValue(':tipo_habitacion', $h->tipo_habitacion, PDO::PARAM_STR);
            $stmt->bindValue(':numero_habitacion', $h->numero_habitacion, PDO::PARAM_INT);
            $stmt->bindValue(':cantidad_personas', $h->cantidad_personas, PDO::PARAM_INT);
            $stmt->bindValue(':monto_total', $h->monto_total, PDO::PARAM_INT);
            

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar: " . $e->getMessage());
            return false;
        }
    }    
    public function Editar(hospedaje $h)
    {
        try {
            $sql = "UPDATE hospedaje SET nombre_cliente = :nombre_cliente, telefono = :telefono, direccion = :direccion,tipo_habitacion = :tipo_habitacion,numero_habitacion = :numero_habitacion,
            cantidad_personas = :cantidad_personas,monto_total = :monto_total
                    WHERE login = :login AND estado = 1";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':login', $h->login, PDO::PARAM_INT);
            $stmt->bindValue(':nombre_cliente', $h->nombre_cliente, PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $h->telefono, PDO::PARAM_INT);
            $stmt->bindValue(':direccion', $h->direccion, PDO::PARAM_STR);
            $stmt->bindValue(':tipo_habitacion', $h->tipo_habitacion, PDO::PARAM_STR);
            $stmt->bindValue(':numero_habitacion', $h->numero_habitacion, PDO::PARAM_INT);
            $stmt->bindValue(':cantidad_personas', $h->cantidad_personas, PDO::PARAM_INT);
            $stmt->bindValue(':monto_total', $h->monto_total, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Editar Error: " . $e->getMessage());
            return false;
        }
    }

    public function ExisteHospedaje($login)
    {
        try {
            $stmt = $this->conex->prepare("SELECT COUNT(*) FROM hospedaje WHERE login = ? AND estado = 1");
            $stmt->execute([$login]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar hospedaje: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($login)
    {
        try 
        {
            // En lugar de BORRAR, ACTUALIZAMOS el estado a 0 (inactivo)
            $stm = $this->conex->prepare("UPDATE hospedaje SET estado = 0 WHERE login = ? AND estado = 1");
            $stm->execute(array($login));
            return $stm->rowCount() > 0;
        } catch (Exception $e) 
        {
            error_log("Error al eliminar hospedaje: " . $e->getMessage());
            return false;
        }
    }
}