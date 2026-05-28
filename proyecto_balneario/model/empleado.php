<?php
require_once 'conexion.php';

class empleado {
    private $conex;
    public $id_empleado;
    public $ci;
    public $nombre;
    public $appaterno;
    public $apmaterno;
    public $fecha_nac;
    public $genero;
    public $imagen;
    public $estado_civil;
    public $nacionalidad;
    public $cargo;
    public $telefono;
    public $direccion;
    public $correo;
    public $observaciones;
    
    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }       
    }

    public function Listar() {
        $stmt = $this->conex->prepare("SELECT * FROM empleado WHERE estado = 1");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function ExisteCI($ci) {
        $stmt = $this->conex->prepare("SELECT COUNT(*) FROM empleado WHERE ci = ? AND estado = 1");
        $stmt->execute([$ci]);
        return $stmt->fetchColumn() > 0;
    }

    public function Insertar(empleado $em) {
        try {
            // No incluimos id_empleado porque es AUTO_INCREMENT
            $sql = "INSERT INTO empleado (ci, nombre, appaterno, apmaterno, fecha_nac, genero, imagen, estado_civil, nacionalidad, cargo, telefono, direccion, correo, observaciones, estado) 
                    VALUES (:ci, :nombre, :appaterno, :apmaterno, :fecha_nac, :genero, :imagen, :estado_civil, :nacionalidad, :cargo, :telefono, :direccion, :correo, :observaciones, 1)";
            
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':ci', $em->ci, PDO::PARAM_INT);
            $stmt->bindValue(':nombre', $em->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':appaterno', $em->appaterno, PDO::PARAM_STR);
            $stmt->bindValue(':apmaterno', $em->apmaterno, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_nac', $em->fecha_nac, PDO::PARAM_STR);
            $stmt->bindValue(':genero', $em->genero, PDO::PARAM_STR);
            $stmt->bindValue(':imagen', $em->imagen, PDO::PARAM_STR);
            $stmt->bindValue(':estado_civil', $em->estado_civil, PDO::PARAM_STR);
            $stmt->bindValue(':nacionalidad', $em->nacionalidad, PDO::PARAM_STR);
            $stmt->bindValue(':cargo', $em->cargo, PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $em->telefono, PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $em->direccion, PDO::PARAM_STR);
            $stmt->bindValue(':correo', $em->correo, PDO::PARAM_STR);
            $stmt->bindValue(':observaciones', $em->observaciones, PDO::PARAM_STR);
        
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error Insertar: " . $e->getMessage());
            return false;
        }
    }

    public function Editar(empleado $em) {
        try {
            $sql = "UPDATE empleado SET ci=:ci, nombre=:nombre, appaterno=:appaterno, apmaterno=:apmaterno, fecha_nac=:fecha_nac, genero=:genero, imagen=:imagen, estado_civil=:estado_civil, nacionalidad=:nacionalidad, cargo=:cargo, telefono=:telefono, direccion=:direccion, correo=:correo, observaciones=:observaciones WHERE id_empleado=:id_empleado";
            $stmt = $this->conex->prepare($sql);
            $stmt->bindValue(':id_empleado', $em->id_empleado, PDO::PARAM_INT);
            $stmt->bindValue(':ci', $em->ci, PDO::PARAM_INT);
            $stmt->bindValue(':nombre', $em->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':appaterno', $em->appaterno, PDO::PARAM_STR);
            $stmt->bindValue(':apmaterno', $em->apmaterno, PDO::PARAM_STR);
            $stmt->bindValue(':fecha_nac', $em->fecha_nac, PDO::PARAM_STR);
            $stmt->bindValue(':genero', $em->genero, PDO::PARAM_STR);
            $stmt->bindValue(':imagen', $em->imagen, PDO::PARAM_STR);
            $stmt->bindValue(':estado_civil', $em->estado_civil, PDO::PARAM_STR);
            $stmt->bindValue(':nacionalidad', $em->nacionalidad, PDO::PARAM_STR);
            $stmt->bindValue(':cargo', $em->cargo, PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $em->telefono, PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $em->direccion, PDO::PARAM_STR);
            $stmt->bindValue(':correo', $em->correo, PDO::PARAM_STR);
            $stmt->bindValue(':observaciones', $em->observaciones, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function Eliminar($id) {
        $stmt = $this->conex->prepare("UPDATE empleado SET estado = 0 WHERE id_empleado = ?");
        return $stmt->execute([$id]);
    }
}