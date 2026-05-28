<?php
require_once 'conexion.php';
class cliente 
{
    private $conex;
    public $id_cliente;
    public $ci;
    public $nombre;
    public $appaterno;
    public $apmaterno;
    public $nit;
    public $razonsocial;
    public $tipo;
    public $fecha_nac;
    public $direccion;
    public $telefono;
    public $genero;
    public $email;
    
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
            $stmt = $this->conex->prepare("SELECT * FROM cliente WHERE estado = 1");
            $stmt->execute();
            $cliente = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $cliente;  
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => $e->getMessage()]));
        }
    }
    public function f_ListarJson()
    {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM cliente");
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
    public function Insertar(cliente $cli)
{
    try {
        // Quitamos id_cliente de la consulta porque es AUTO_INCREMENT
        $sql = "INSERT INTO cliente (ci, nombre, appaterno, apmaterno, nit, razonsocial, tipo, fecha_nac, direccion, telefono, genero, email, estado) 
                VALUES (:ci, :nombre, :appaterno, :apmaterno, :nit, :razonsocial, :tipo, :fecha_nac, :direccion, :telefono, :genero, :email, 1)";
        $stmt = $this->conex->prepare($sql);
        $stmt->bindValue(':ci', $cli->ci, PDO::PARAM_INT);
        $stmt->bindValue(':nombre', $cli->nombre, PDO::PARAM_STR);
        $stmt->bindValue(':appaterno', $cli->appaterno, PDO::PARAM_STR);
        $stmt->bindValue(':apmaterno', $cli->apmaterno, PDO::PARAM_STR);
        $stmt->bindValue(':nit', $cli->nit, PDO::PARAM_INT);
        $stmt->bindValue(':razonsocial', $cli->razonsocial, PDO::PARAM_STR);
        $stmt->bindValue(':tipo', $cli->tipo, PDO::PARAM_STR);
        $stmt->bindValue(':fecha_nac', $cli->fecha_nac, PDO::PARAM_STR);
        $stmt->bindValue(':direccion', $cli->direccion, PDO::PARAM_STR);
        $stmt->bindValue(':telefono', $cli->telefono, PDO::PARAM_STR);
        $stmt->bindValue(':genero', $cli->genero, PDO::PARAM_STR);
        $stmt->bindValue(':email', $cli->email, PDO::PARAM_STR);
        return $stmt->execute();
    } catch (PDOException $e) { return false; }
}

public function Editar(cliente $cli)
{
    try {
        $sql = "UPDATE cliente SET ci = :ci, nombre = :nombre, appaterno = :appaterno, apmaterno = :apmaterno, nit = :nit, razonsocial = :razonsocial, tipo = :tipo, 
                fecha_nac = :fecha_nac, direccion = :direccion, telefono = :telefono, genero = :genero, email = :email
                WHERE id_cliente = :id_cliente AND estado = 1";
        $stmt = $this->conex->prepare($sql);
        $stmt->bindValue(':id_cliente', $cli->id_cliente, PDO::PARAM_INT);
        $stmt->bindValue(':ci', $cli->ci, PDO::PARAM_INT);
        $stmt->bindValue(':nombre', $cli->nombre, PDO::PARAM_STR);
        $stmt->bindValue(':appaterno', $cli->appaterno, PDO::PARAM_STR);
        $stmt->bindValue(':apmaterno', $cli->apmaterno, PDO::PARAM_STR);
        $stmt->bindValue(':nit', $cli->nit, PDO::PARAM_INT);
        $stmt->bindValue(':razonsocial', $cli->razonsocial, PDO::PARAM_STR);
        $stmt->bindValue(':tipo', $cli->tipo, PDO::PARAM_STR);
        $stmt->bindValue(':fecha_nac', $cli->fecha_nac, PDO::PARAM_STR);
        $stmt->bindValue(':direccion', $cli->direccion, PDO::PARAM_STR);
        $stmt->bindValue(':telefono', $cli->telefono, PDO::PARAM_STR);
        $stmt->bindValue(':genero', $cli->genero, PDO::PARAM_STR);
        $stmt->bindValue(':email', $cli->email, PDO::PARAM_STR);
        return $stmt->execute();
    } catch (PDOException $e) { return false; }
}

    public function ExisteCliente($id_cliente)
    {
        try {
            $stmt = $this->conex->prepare("SELECT COUNT(*) FROM cliente WHERE id_cliente = ? AND estado = 1");
            $stmt->execute([$id_cliente]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar cliente: " . $e->getMessage());
            return false;
        }
    }

    public function Eliminar($id_cliente)
    {
        try 
        {
            // En lugar de BORRAR, ACTUALIZAMOS el estado a 0 (inactivo)
            $stm = $this->conex->prepare("UPDATE cliente SET estado = 0 WHERE id_cliente = ? AND estado = 1");
            $stm->execute(array($id_cliente));
            return $stm->rowCount() > 0;
        } catch (Exception $e) 
        {
            error_log("Error al eliminar cliente: " . $e->getMessage());
            return false;
        }
    }


}