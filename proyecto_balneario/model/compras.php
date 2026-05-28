<?php
require_once 'conexion.php';
class compras 
{
    private $conex;
    public $login;
    public $fecha_compra;
    public $forma_pago;
    public $nombre_proveedor;
    public $nombre_producto;
    public $estado;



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
            $stmt = $this->conex->prepare("SELECT * FROM compras WHERE estado = 1");
            $stmt->execute();
            $compras = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $compras;  
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }
    }
    public function f_ListarJson()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM compras");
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
    public function Insertar(compras $c)
    {
        try {
            // Verificar si el compras ya existe
            if ($this->ExisteCompras($c->login)) {
                return false;
            }

            $sql = "INSERT INTO compras (login, fecha_compra, forma_pago, nombre_proveedor,nombre_producto,estado) 
                    VALUES (:login, :fecha_compra,:forma_pago, :nombre_proveedor,:nombre_producto, 1)";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':login', $c->login, PDO::PARAM_INT);
            $stmt->bindValue(':fecha_compra', $c->fecha_compra, PDO::PARAM_INT);
            $stmt->bindValue(':forma_pago', $c->forma_pago, PDO::PARAM_STR);
            $stmt->bindValue(':nombre_proveedor', $c->nombre_proveedor, PDO::PARAM_STR);
            $stmt->bindValue(':nombre_producto', $c->nombre_producto, PDO::PARAM_STR);
            

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar: " . $e->getMessage());
            return false;
        }
    }    
    public function Editar(compras $c)
    {
        try {
            $sql = "UPDATE compras SET fecha_compra = :fecha_compra, forma_pago = :forma_pago, nombre_proveedor = :nombre_proveedor,nombre_producto = :nombre_producto
                    WHERE login = :login AND estado = 1";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':login', $c->login, PDO::PARAM_INT);
            $stmt->bindValue(':fecha_compra', $c->fecha_compra, PDO::PARAM_INT);
            $stmt->bindValue(':forma_pago', $c->forma_pago, PDO::PARAM_STR);
            $stmt->bindValue(':nombre_proveedor', $c->nombre_proveedor, PDO::PARAM_STR);
            $stmt->bindValue(':nombre_producto', $c->nombre_producto, PDO::PARAM_STR);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Editar Error: " . $e->getMessage());
            return false;
        }
    }

    public function ExisteCompras($login)
    {
        try {
            $stmt = $this->conex->prepare("SELECT COUNT(*) FROM compras WHERE login = ? AND estado = 1");
            $stmt->execute([$login]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar usuario: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($login)
    {
        try 
        {
            // En lugar de BORRAR, ACTUALIZAMOS el estado a 0 (inactivo)
            $stm = $this->conex->prepare("UPDATE compras SET estado = 0 WHERE login = ? AND estado = 1");
            $stm->execute(array($login));
            return $stm->rowCount() > 0;
        } catch (Exception $e) 
        {
            error_log("Error al eliminar compras: " . $e->getMessage());
            return false;
        }
    }
}