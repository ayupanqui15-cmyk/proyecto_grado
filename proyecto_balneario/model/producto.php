<?php
require_once 'conexion.php';
class producto 
{
    private $conex;
    public $id_producto;
    public $id_categoria;
    public $nombre_producto;
    public $descripcion;
    public $precio_venta;
    public $precio_compra;
    public $fecha_vencimiento;
    public $marca;
    public $imagen;
    public $stock_actual;
    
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
            $stmt = $this->conex->prepare("SELECT * FROM producto WHERE estado = 1");
            $stmt->execute();
            $producto = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $producto;  
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }
    }
    public function f_ListarJson()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM producto");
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
    public function Insertar(producto $pr)
    {
        try {
            // Verificar si el empleado ya existe
            if ($this->ExisteProducto($pr->id_producto)) {
                return false;
            }

            $sql = "INSERT INTO producto (id_producto, id_categoria, nombre_producto, descripcion, precio_venta, precio_compra, marca,imagen, stock_actual, estado) 
                    VALUES (:id_producto, :id_categoria, :nombre_producto, :descripcion, :precio_venta, :precio_compra,:fecha_vencimiento, :marca, :imagen, :stock_actual, 1)";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':id_producto', $pr->id_producto, PDO::PARAM_INT);
            $stmt->bindValue(':id_categoria', $pr->id_categoria, PDO::PARAM_INT);
            $stmt->bindValue(':nombre_producto', $pr->nombre_producto, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $pr->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':precio_venta', $pr->precio_venta, PDO::PARAM_STR);
            $stmt->bindValue(':precio_compra', $pr->precio_compra, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_vencimiento', $pr->fecha_vencimiento, PDO::PARAM_STR);
            $stmt->bindValue(':marca', $pr->marca, PDO::PARAM_STR);
            $stmt->bindValue(':imagen', $pr->imagen, PDO::PARAM_STR);
            $stmt->bindValue(':stock_actual', $pr->stock_actual, PDO::PARAM_STR);
        
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar: " . $e->getMessage());
            return false;
        }
    }    
    public function Editar(producto $pr)
    {
        try {
            $sql = "UPDATE producto SET id_categoria = :id_categoria, nombre_producto = :nombre_producto, descripcion = :descripcion, precio_venta = :precio_venta, precio_compra = :precio_compra, fecha_vencimiento = :fecha_vencimiento, marca = :marca,imagen = :imagen, 
                    stock_actual = :stock_actual
                    WHERE id_producto = :id_producto AND estado = 1";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':id_producto', $pr->id_producto, PDO::PARAM_INT);
            $stmt->bindValue(':id_categoria', $pr->id_categoria, PDO::PARAM_INT);
            $stmt->bindValue(':nombre_producto', $pr->nombre_producto, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $pr->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':precio_venta', $pr->precio_venta, PDO::PARAM_STR);
            $stmt->bindValue(':precio_compra', $pr->precio_compra, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_vencimiento', $pr->fecha_vencimiento, PDO::PARAM_STR);
            $stmt->bindValue(':marca', $pr->marca, PDO::PARAM_STR);
            $stmt->bindValue(':imagen', $pr->imagen, PDO::PARAM_STR);
            $stmt->bindValue(':stock_actual', $pr->stock_actual, PDO::PARAM_STR);
           
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Editar Error: " . $e->getMessage());
            return false;
        }
    }

    public function ExisteProducto($id_producto)
    {
        try {
            $stmt = $this->conex->prepare("SELECT COUNT(*) FROM producto WHERE id_producto = ? AND estado = 1");
            $stmt->execute([$id_producto]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar producto: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id_producto)
    {
        try 
        {
            // En lugar de BORRAR, ACTUALIZAMOS el estado a 0 (inactivo)
            $stm = $this->conex->prepare("UPDATE producto SET estado = 0 WHERE id_producto = ? AND estado = 1");
            $stm->execute(array($id_producto));
            return $stm->rowCount() > 0;
        } catch (Exception $e) 
        {
            error_log("Error al eliminar producto: " . $e->getMessage());
            return false;
        }
    }


}