<?php
require_once 'conexion.php';
class categoria 
{
    private $conex;
    public $id_categoria;
    public $nombre;
    public $categoria;
   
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
            $stmt = $this->conex->prepare("SELECT * FROM categoria WHERE estado = 1");
            $stmt->execute();
            $categoria = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $categoria;  
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }
    }
    public function f_ListarJson()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM categoria");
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
    public function Insertar(categoria $cat)
    {
        try {
            // Verificar si el categoria ya existe
            if ($this->ExisteCategoria($cat->id_categoria)) {
                return false;
            }

            $sql = "INSERT INTO categoria (id_categoria, nombre, categoria, estado) 
                    VALUES (:id_categoria, :nombre, :categoria, 1)";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':id_categoria', $cat->id_categoria, PDO::PARAM_INT);
            $stmt->bindValue(':nombre', $cat->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':categoria', $cat->categoria, PDO::PARAM_STR);
            

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar: " . $e->getMessage());
            return false;
        }
    }    
    public function Editar(categoria $cat)
    {
        try {
            $sql = "UPDATE categoria SET nombre = :nombre, categoria = :categoria
                    WHERE id_categoria = :id_categoria AND estado = 1";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':id_categoria', $cat->id_categoria, PDO::PARAM_INT);
            $stmt->bindValue(':nombre', $cat->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':categoria', $cat->categoria, PDO::PARAM_STR);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Editar Error: " . $e->getMessage());
            return false;
        }
    }

    public function ExisteCategoria($id_categoria)
    {
        try {
            $stmt = $this->conex->prepare("SELECT COUNT(*) FROM categoria WHERE id_categoria = ? AND estado = 1");
            $stmt->execute([$id_categoria]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar categoria: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id_categoria)
    {
        try 
        {
            // En lugar de BORRAR, ACTUALIZAMOS el estado a 0 (inactivo)
            $stm = $this->conex->prepare("UPDATE categoria SET estado = 0 WHERE id_categoria = ? AND estado = 1");
            $stm->execute(array($id_categoria));
            return $stm->rowCount() > 0;
        } catch (Exception $e) 
        {
            error_log("Error al eliminar categoria: " . $e->getMessage());
            return false;
        }
    }
}