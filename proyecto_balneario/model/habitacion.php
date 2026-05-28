<?php
require_once 'conexion.php';
class habitacion 
{
    private $conex;
    public $id_habitacion;
    public $tipo_habitacion;
    public $numero_habitacion;
    public $descripcion;
    public $capacidad;
    public $imagen;
    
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
            $stmt = $this->conex->prepare("SELECT * FROM habitacion WHERE estado = 1");
            $stmt->execute();
            $habitacion = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $habitacion;  
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }
    }
    public function f_ListarJson()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM habitacion");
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
    public function Insertar(habitacion $hab)
    {
        try {
            // Verificar si el empleado ya existe
            if ($this->ExisteHabitacion($hab->id_habitacion)) {
                return false;
            }

            $sql = "INSERT INTO habitacion (id_habitacion, tipo_habitacion, numero_habitacion, descripcion, capacidad,imagen,estado) 
                    VALUES (:id_habitacion, :tipo_habitacion, :numero_habitacion, :descripcion, :capacidad, :imagen, 1)";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':id_habitacion', $hab->id_habitacion, PDO::PARAM_INT);
            $stmt->bindValue(':tipo_habitacion', $hab->tipo_habitacion, PDO::PARAM_STR);
            $stmt->bindValue(':numero_habitacion', $hab->numero_habitacion, PDO::PARAM_INT);
            $stmt->bindValue(':descripcion', $hab->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':capacidad', $hab->capacidad, PDO::PARAM_INT);
            $stmt->bindValue(':imagen', $hab->imagen, PDO::PARAM_STR);
        
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar: " . $e->getMessage());
            return false;
        }
    }    
    public function Editar(habitacion $hab)
{
    try {
        $sql = "UPDATE habitacion SET 
                    tipo_habitacion = :tipo_habitacion, 
                    numero_habitacion = :numero_habitacion, 
                    descripcion = :descripcion, 
                    capacidad = :capacidad,
                    imagen = :imagen,
                    fecha_edicion = NOW()
                WHERE id_habitacion = :id_habitacion AND estado = 1";
        $stmt = $this->conex->prepare($sql);
        $stmt->bindValue(':id_habitacion', $hab->id_habitacion, PDO::PARAM_INT);
        $stmt->bindValue(':tipo_habitacion', $hab->tipo_habitacion, PDO::PARAM_STR);
        $stmt->bindValue(':numero_habitacion', $hab->numero_habitacion, PDO::PARAM_INT);
        $stmt->bindValue(':descripcion', $hab->descripcion, PDO::PARAM_STR);
        $stmt->bindValue(':capacidad', $hab->capacidad, PDO::PARAM_INT);
        $stmt->bindValue(':imagen', $hab->imagen, PDO::PARAM_STR);
       
        return $stmt->execute();
    } catch (PDOException $e) { return false; }
}

    public function ExisteHabitacion($id_habitacion)
    {
        try {
            $stmt = $this->conex->prepare("SELECT COUNT(*) FROM habitacion WHERE id_habitacion = ? AND estado = 1");
            $stmt->execute([$id_habitacion]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar habitacion: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id_habitacion)
    {
        try 
        {
            // En lugar de BORRAR, ACTUALIZAMOS el estado a 0 (inactivo)
            $stm = $this->conex->prepare("UPDATE habitacion SET estado = 0 WHERE id_habitacion = ? AND estado = 1");
            $stm->execute(array($id_habitacion));
            return $stm->rowCount() > 0;
        } catch (Exception $e) 
        {
            error_log("Error al eliminar id_habitacion: " . $e->getMessage());
            return false;
        }
    }


}