<?php 
require_once 'model/proveedor.php';

class proveedorcontroller {
    private $model;

    public function __construct() {
        $this->model = new proveedor();
    }    

    public function IndexPage() {
        require_once 'view/header.php';
        require_once 'view/vproveedor.php';
        require_once 'view/footer.php';
    }

    public function Insertar() {
        $p = new proveedor();
        $p->nombre_proveedor = $_POST['nombre_proveedor'];
        $p->contacto         = $_POST['contacto'];
        $p->telefono         = $_POST['telefono'];
        $p->direccion        = $_POST['direccion'];
        $p->nit              = $_POST['nit'];
        $p->razon_social     = $_POST['razon_social'];
        $p->correo           = $_POST['correo'];

        $this->model->Insertar($p);
        header('Location: ?c=proveedor&a=IndexPage');
    }

    public function InsEditar() {
        $p = new proveedor();
        $p->id_proveedor     = $_POST['id_proveedor'];
        $p->nombre_proveedor = $_POST['nombre_proveedor'];
        $p->contacto         = $_POST['contacto'];
        $p->telefono         = $_POST['telefono'];
        $p->direccion        = $_POST['direccion'];
        $p->nit              = $_POST['nit'];
        $p->razon_social     = $_POST['razon_social'];
        $p->correo           = $_POST['correo'];

        $this->model->Editar($p);
        header('Location: ?c=proveedor&a=IndexPage');
    }

    public function Eliminar() {
        $this->model->Eliminar($_GET['id_proveedor']);
        header('Location: ?c=proveedor&a=IndexPage');
    }
}