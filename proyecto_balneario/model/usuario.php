<?php
require_once 'conexion.php';

class usuario 
{
    private $conex;
    public $id_usuario;
    public $id_empleado;
    public $login;
    public $password;
    public $id_rol; 

    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }       
    }

    public function Listar() {
        try {
            // CORRECCIÓN CLAVE: El INNER JOIN debe apuntar a la tabla "rol", no al campo "id_rol"
            $sql = "SELECT u.*, r.nombre_rol FROM usuario u INNER JOIN rol r ON u.id_rol = r.id_rol WHERE u.estado = 1";
            $stmt = $this->conex->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);  
        } catch (PDOException $e) {
            return [];
        }
    }

    public function ListasDesplegable($tableName) {
        try {            
            // Permite listar de forma genérica cualquier tabla auxiliar parametrizada
            $stmt = $this->conex->prepare("SELECT * FROM {$tableName} WHERE estado = 1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch(PDOException $e) {
            return false;
        }        
    }

    public function Insertar(usuario $usr) {
        try {
            // id_usuario se autogenera en la DB por ser AUTO_INCREMENT, no se fuerza manualmente
            $sql = "INSERT INTO usuario (id_empleado, login, password, id_rol, estado) 
                    VALUES (:id_empleado, :login, :password, :id_rol, 1)";
            $stmt = $this->conex->prepare($sql);
            
            // Asignar NULL si id_empleado no está definido para evitar fallos de llave foránea
            if (!empty($usr->id_empleado) && $usr->id_empleado > 0) {
                $stmt->bindValue(':id_empleado', $usr->id_empleado, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':id_empleado', null, PDO::PARAM_NULL);
            }
            
            $stmt->bindValue(':login', $usr->login, PDO::PARAM_STR);
            $stmt->bindValue(':password', $usr->password, PDO::PARAM_STR);
            $stmt->bindValue(':id_rol', $usr->id_rol, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }    

    public function Editar(usuario $usr) {
        try {
            $sql = "UPDATE usuario 
                    SET id_empleado = :id_empleado, login = :login, password = :password, id_rol = :id_rol 
                    WHERE id_usuario = :id_usuario AND estado = 1";
            $stmt = $this->conex->prepare($sql);
            
            $stmt->bindValue(':id_usuario', $usr->id_usuario, PDO::PARAM_INT);
            
            if (!empty($usr->id_empleado) && $usr->id_empleado > 0) {
                $stmt->bindValue(':id_empleado', $usr->id_empleado, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':id_empleado', null, PDO::PARAM_NULL);
            }
            
            $stmt->bindValue(':login', $usr->login, PDO::PARAM_STR);
            $stmt->bindValue(':password', $usr->password, PDO::PARAM_STR);
            $stmt->bindValue(':id_rol', $usr->id_rol, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function ExisteUsuario($id_usuario) {
        $stmt = $this->conex->prepare("SELECT COUNT(*) FROM usuario WHERE id_usuario = ?");
        $stmt->execute([$id_usuario]);
        return $stmt->fetchColumn() > 0;
    }

    public function Eliminar($id_usuario) {
        try {
            $stm = $this->conex->prepare("UPDATE usuario SET estado = 0 WHERE id_usuario = ?");
            $stm->execute([$id_usuario]);
            return $stm->rowCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
}