<?php 
require_once 'model/habitacion.php';
class habitacioncontroller
{
    private $model;
    public function __construct()
    {
        $this->model=new habitacion();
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
        require_once 'view/vhabitacion.php';
        require_once 'view/footer.php';
    }
    //FLUTTER
    public function ListarJson()
    {
        header('Content-Type: application/json; charset=utf-8');
        $habitacion = $this->model->f_ListarJson();
        if ($habitacion) {
            echo json_encode([
                "success" => true,
                "habitacion" => $habitacion
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "No se encontraron habitacion"
            ]);
        }
    }
    public function InsEditar()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            // Validaciones básicas
            if (empty($_POST['id_habitacion'])) throw new Exception("ID no recibido");

            $hab = new habitacion();
            $hab->id_habitacion = (int)$_POST['id_habitacion'];
            $hab->tipo_habitacion = trim($_POST['tipo_habitacion']);
            $hab->numero_habitacion = (int)$_POST['numero_habitacion'];
            $hab->descripcion = trim($_POST['descripcion']);
            $hab->capacidad = (int)$_POST['capacidad'];

            // Lógica segura de imagen
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $nombreFile = time() . "_" . basename($_FILES['imagen']['name']);
                $ruta = "view/img/" . $nombreFile;
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
                    $hab->imagen = $ruta;
                } else {
                    $hab->imagen = $_POST['imagen_actual'];
                }
            } else {
                $hab->imagen = $_POST['imagen_actual'];
            }
            
            if($this->model->Editar($hab)) {
                $_SESSION['mensaje'] = "Habitación actualizada con éxito";
            }
        } catch (Exception $e) {
            $_SESSION['mensaje'] = "Error: " . $e->getMessage();
        }
    }
    header('Location: ?c=habitacion&a=IndexPage');
}

public function Insertar()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if ($this->model->ExisteHabitacion($_POST['id_habitacion'])) {
                throw new Exception("El ID de habitación ya existe.");
            }

            $hab = new habitacion();
            $hab->id_habitacion = (int)$_POST['id_habitacion'];
            $hab->tipo_habitacion = trim($_POST['tipo_habitacion']);
            $hab->numero_habitacion = (int)$_POST['numero_habitacion'];
            $hab->descripcion = trim($_POST['descripcion']);
            $hab->capacidad = (int)$_POST['capacidad'];

            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $nombreFile = time() . "_" . basename($_FILES['imagen']['name']);
                $ruta = "view/img/" . $nombreFile;
                move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
                $hab->imagen = $ruta;
            } else {
                $hab->imagen = "view/img/default.jpg";
            }
           
            $this->model->Insertar($hab);
            $_SESSION['mensaje'] = "Habitación registrada correctamente";
        } catch (Exception $e) {
            $_SESSION['mensaje'] = "Error: " . $e->getMessage();
        }
    }
    header('Location: ?c=habitacion&a=IndexPage');
}

    public function Eliminar()
    {
        if (isset($_GET['id_habitacion'])) {
            try {
                $id_producto = (int)$_GET['id_habitacion'];
                
                // Validar que el ID sea válido
                if ($id_producto <= 0) {
                    throw new Exception("ID de habitacion inválido");
                }
                
                if($this->model->Eliminar($id_producto)) {
                    $_SESSION['mensaje'] = "Habitacion eliminado exitosamente";
                    $_SESSION['tipo_mensaje'] = "success";
                } else {
                    $_SESSION['mensaje'] = "Error al eliminar el habitacion";
                    $_SESSION['tipo_mensaje'] = "danger";
                }
            } catch (Exception $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
                $_SESSION['tipo_mensaje'] = "danger";
            }
        } else {
            $_SESSION['mensaje'] = "ID de habitacion no proporcionado";
            $_SESSION['tipo_mensaje'] = "danger";
        }
        header('Location: ?c=habitacion&a=IndexPage');
        exit;
    }
}