<?php 
require_once 'model/cliente.php';
class clienteController
{
    private $model;
    public function __construct()
    {
        $this->model=new cliente();
    }    
    public function Index()
    {
        require_once 'view/header.php';
        require_once 'view/dashboard.php';
        require_once 'view/footer.php';
    }
    public function IndexPage()
    {
        require_once 'view/header.php';
        require_once 'view/vcliente.php';
        require_once 'view/footer.php';
    }
    //FLUTTER
    public function ListarJson()
    {
        header('Content-Type: application/json; charset=utf-8');
        $cliente = $this->model->f_ListarJson();
        if ($cliente) {
            echo json_encode([
                "success" => true,
                "cliente" => $cliente
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "No se encontraron cliente"
            ]);
        }
    }
    public function InsEditar()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $cli = new cliente();
            $cli->id_cliente = (int)$_POST['id_cliente'];
            $cli->ci = (int)$_POST['ci'];
            $cli->nombre = trim($_POST['nombre']);
            $cli->appaterno = trim($_POST['appaterno']);
            $cli->apmaterno = trim($_POST['apmaterno']);
            $cli->nit = (int)$_POST['nit'];
            $cli->razonsocial = trim($_POST['razonsocial']);
            $cli->tipo = trim($_POST['tipo']);
            $cli->fecha_nac = $_POST['fecha_nac'];
            $cli->direccion = trim($_POST['direccion']); // Añadido
            $cli->telefono = trim($_POST['telefono']);
            $cli->genero = trim($_POST['genero']);
            $cli->email = trim($_POST['email']);
            
            if($this->model->Editar($cli)) {
                $_SESSION['mensaje'] = "Cliente actualizado con éxito";
            }
        } catch (Exception $e) { $_SESSION['mensaje'] = $e->getMessage(); }
    }
    header('Location: ?c=cliente&a=IndexPage');
}

public function Insertar()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $cli = new cliente();
            $cli->ci = (int)$_POST['ci'];
            $cli->nombre = trim($_POST['nombre']);
            $cli->appaterno = trim($_POST['appaterno']);
            $cli->apmaterno = trim($_POST['apmaterno']);
            $cli->nit = (int)$_POST['nit'];
            $cli->razonsocial = trim($_POST['razonsocial']);
            $cli->tipo = trim($_POST['tipo']);
            $cli->fecha_nac = $_POST['fecha_nac'];
            $cli->direccion = trim($_POST['direccion']);
            $cli->telefono = trim($_POST['telefono']);
            $cli->genero = trim($_POST['genero']);
            $cli->email = trim($_POST['email']);
           
            $this->model->Insertar($cli);
            $_SESSION['mensaje'] = "Cliente registrado con éxito";
        } catch (Exception $e) { $_SESSION['mensaje'] = $e->getMessage(); }
        header('Location: ?c=cliente&a=IndexPage');
    }
}

    public function Eliminar()
    {
        if (isset($_GET['id_cliente'])) {
            try {
                $id_cliente = (int)$_GET['id_cliente'];
                
                // Validar que el ID sea válido
                if ($id_cliente <= 0) {
                    throw new Exception("ID de cliente inválido");
                }
                
                if($this->model->Eliminar($id_cliente)) {
                    $_SESSION['mensaje'] = "Cliente eliminado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    $_SESSION['mensaje'] = "Error al eliminar el cliente";
                    $_SESSION['tipo_mensaje'] = "danger";
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        } else {
            $_SESSION['mensaje'] = "ID de cliente no proporcionado";
            $_SESSION['tipo_mensaje'] = "danger";
        }
        header('Location: ?c=cliente&a=IndexPage');
        exit;
    }
}