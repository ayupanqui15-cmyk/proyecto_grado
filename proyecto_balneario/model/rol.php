<?php
require_once "conexion.php";
class rol
{
    private $conex;
    public $id;
    public $nombre;
    public $estado;
    public function __construct()
    {
        try{
            $this->conex = conexion::Conectar();
        }catch (PDOException $e){
            echo  json_encode(["success"=> false, "message" => "Error de conexion en la base de datos" . $e->getMessage()]);

        }       
    }
     public function Listar()
    {
        try{
            $stmt=$this->conex->prepare("SELECT * FROM vista_rol");
            $stmt->execute();
            $roles=$stmt->fetchAll(PDO::FETCH_OBJ);
            return $roles;
        }catch (PDOException $e) {
            echo json_encode(["success" => false, "message" => "Error al listar los roles: " . $e->getMessage()]);
        }
    }

}