<?php
require_once 'conexion.php';

class proveedor {
    private $conex;
    public $id_proveedor;
    public $nombre_proveedor;
    public $contacto;
    public $telefono;
    public $direccion;
    public $nit;
    public $razon_social;
    public $correo;
    
    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }       
    }

    public function Listar() {
        try {
            $stmt = $this->conex->prepare("SELECT * FROM proveedor WHERE estado = 1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) { return []; }
    }

    public function Insertar(proveedor $data) {
        try {
            $sql = "INSERT INTO proveedor (nombre_proveedor, contacto, telefono, direccion, nit, razon_social, correo, estado) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
            $this->conex->prepare($sql)->execute([
                $data->nombre_proveedor, $data->contacto, $data->telefono, 
                $data->direccion, $data->nit, $data->razon_social, $data->correo
            ]);
            return true;
        } catch (Exception $e) { return false; }
    }

    public function Editar(proveedor $data) {
        try {
            $sql = "UPDATE proveedor SET 
                        nombre_proveedor = ?, contacto = ?, telefono = ?, 
                        direccion = ?, nit = ?, razon_social = ?, correo = ?
                    WHERE id_proveedor = ?";
            $this->conex->prepare($sql)->execute([
                $data->nombre_proveedor, $data->contacto, $data->telefono, 
                $data->direccion, $data->nit, $data->razon_social, $data->correo,
                $data->id_proveedor
            ]);
            return true;
        } catch (Exception $e) { return false; }
    }

    public function Eliminar($id) {
        try {
            $stmt = $this->conex->prepare("UPDATE proveedor SET estado = 0 WHERE id_proveedor = ?");
            $stmt->execute([$id]);
            return true;
        } catch (Exception $e) { return false; }
    }
}